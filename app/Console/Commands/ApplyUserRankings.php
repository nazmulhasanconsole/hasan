<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\RankingService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ApplyUserRankings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Options:
     * --user=ID     Apply to a single user id
     * --dry-run     Simulate without persisting changes
     */
    protected $signature = 'rankings:apply {--user=} {--dry-run}';

    /**
     * The console command description.
     */
    protected $description = 'Evaluate and apply ranking bonuses for users';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $service = app(RankingService::class);
        $userId = $this->option('user');
        $isDryRun = (bool)$this->option('dry-run');

        $appliedCount = 0;
        $checkedCount = 0;

        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error('User not found: ' . $userId);
                return self::FAILURE;
            }
            $this->info('Applying rankings for user ID ' . $user->id . ' (' . ($user->email ?? 'no-email') . ')');
            $this->runForUser($service, $user, $isDryRun, $appliedCount, $checkedCount);
        } else {
            $this->info('Applying rankings for all users...');
            User::query()
                ->orderBy('id')
                ->chunkById(500, function ($users) use ($service, $isDryRun, &$appliedCount, &$checkedCount) {
                    foreach ($users as $user) {
                        $this->runForUser($service, $user, $isDryRun, $appliedCount, $checkedCount, true);
                    }
                });
        }

        $this->line('Checked users: ' . $checkedCount);
        $this->line('Applied rankings: ' . $appliedCount . ($isDryRun ? ' (dry-run, rolled back)' : ''));

        return self::SUCCESS;
    }

    private function runForUser(RankingService $service, User $user, bool $isDryRun, int &$appliedCount, int &$checkedCount, bool $quiet = false): void
    {
        $checkedCount++;

        DB::beginTransaction();
        try {
            // Skip profit credit on schema closed weekdays handled in separate cron; ranking unaffected
            $result = $service->applyForUser($user);
            if ($result) {
                $appliedCount++;
                if (!$quiet) {
                    $this->info(' - Applied/updated ranking for user ' . $user->id . ' → ' . ($result->name ?? ('Level ' . $result->level)));
                }
            } else {
                if (!$quiet) {
                    $this->line(' - No eligible ranking for user ' . $user->id);
                }
            }

            if ($isDryRun) {
                DB::rollBack();
            } else {
                DB::commit();
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            if (!$quiet) {
                $this->error(' - Error for user ' . $user->id . ': ' . $e->getMessage());
            }
        }
    }
}


