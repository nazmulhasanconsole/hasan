<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateSqliteToMysql extends Command
{
    protected $signature = 'db:sqlite-to-mysql {--backup= : Backup path for SQLite file} {--drop-sqlite : Delete SQLite file after success}';
    protected $description = 'Copy data from SQLite (old) to current MySQL connection, preserving IDs where possible.';

    public function handle(): int
    {
        $sqlitePath = database_path('database.sqlite');
        if (!file_exists($sqlitePath)) {
            $this->error('SQLite file not found at '.$sqlitePath);
            return self::FAILURE;
        }

        // Backup
        $backup = $this->option('backup');
        if ($backup) {
            @copy($sqlitePath, $backup);
            $this->info('SQLite backup saved to: '.$backup);
        } else {
            $defaultBackup = database_path('backup_sqlite_'.date('Ymd_His').'.sqlite');
            @copy($sqlitePath, $defaultBackup);
            $this->info('SQLite backup saved to: '.$defaultBackup);
        }

        // Open a dedicated SQLite connection using a temp config so we can read from it
        config(['database.connections._import_sqlite' => [
            'driver' => 'sqlite',
            'database' => $sqlitePath,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);

        $sqlite = DB::connection('_import_sqlite');
        $mysql = DB::connection(); // default (now mysql)

        // Pull table list from SQLite, then transfer only those that exist in MySQL
        $sqliteTables = $sqlite->select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        $mysqlConnName = $mysql->getName();

        foreach ($sqliteTables as $t) {
            $table = $t->name;
            if ($table === 'migrations') {
                continue; // skip migrations table
            }
            if (!Schema::connection($mysqlConnName)->hasTable($table)) {
                $this->line("Skip table {$table} (not found in MySQL)");
                continue;
            }

            $this->info("Transferring {$table}...");

            // Determine common columns between SQLite and MySQL
            $mysqlCols = Schema::connection($mysqlConnName)->getColumnListing($table);
            $sqliteCols = Schema::connection('_import_sqlite')->getColumnListing($table);
            $commonCols = array_values(array_intersect($mysqlCols, $sqliteCols));
            if (empty($commonCols)) {
                $this->line("Skip table {$table} (no common columns)");
                continue;
            }

            // Fetch rows from sqlite in chunks
            $offset = 0;
            $batch = 1000;
            while (true) {
                $rows = $sqlite->table($table)->offset($offset)->limit($batch)->get();
                if ($rows->isEmpty()) {
                    break;
                }

                // Insert/Upsert into MySQL
                $payload = [];
                foreach ($rows as $row) {
                    $rowArr = (array) $row;
                    // keep only common columns (match keys)
                    $mapped = [];
                    foreach ($commonCols as $col) {
                        if (array_key_exists($col, $rowArr)) {
                            $mapped[$col] = $rowArr[$col];
                        }
                    }
                    if (!empty($mapped)) {
                        $payload[] = $mapped;
                    }
                }

                if (!empty($payload)) {
                    // Prefer upsert if a simple primary key exists; otherwise insert
                    $primary = $this->getPrimaryKey($mysqlConnName, $table);
                    try {
                        if ($primary && in_array($primary, $commonCols, true)) {
                            $mysql->table($table)->upsert($payload, [$primary]);
                        } else {
                            $mysql->table($table)->insert($payload);
                        }
                    } catch (\Throwable $e) {
                        $this->warn("Upsert failed for {$table}, trying insert: ".$e->getMessage());
                        try {
                            $mysql->table($table)->insert($payload);
                        } catch (\Throwable $e2) {
                            $this->error("Insert failed for {$table}: ".$e2->getMessage());
                            return self::FAILURE;
                        }
                    }
                }

                $offset += $batch;
            }
        }

        if ($this->option('drop-sqlite')) {
            @unlink($sqlitePath);
            $this->info('Removed SQLite file: '.$sqlitePath);
        }

        $this->info('Data transfer complete.');
        return self::SUCCESS;
    }

    private function getPrimaryKey(string $mysqlConnName, string $table): ?string
    {
        foreach (['id','uuid'] as $col) {
            try {
                if (Schema::connection($mysqlConnName)->hasColumn($table, $col)) {
                    return $col;
                }
            } catch (\Throwable $e) {
                // ignore and continue
            }
        }
        return null;
    }
}


