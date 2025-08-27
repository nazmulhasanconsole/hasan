<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\User;
use App\Models\UserRanking;
use Illuminate\Console\Command;

class PayRankingSalaries extends Command
{
    protected $signature = 'rankings:pay-salaries {--user=}';

    protected $description = 'Credit monthly ranking salaries to users\' main wallet when due';

    public function handle(): int
    {
        $query = User::query()->whereNotNull('ranking_level');
        if ($this->option('user')) {
            $query->where('id', $this->option('user'));
        }

        $countCredited = 0;
        $query->orderBy('id')->chunkById(500, function ($users) use (&$countCredited) {
            foreach ($users as $user) {
                $level = (int) $user->ranking_level;
                if ($level <= 0) { continue; }

                $rank = UserRanking::where('status', 'active')
                    ->where('level', $level)
                    ->first();
                if (!$rank) { continue; }

                if (($rank->bonus_mode ?? null) !== 'fixed_salary') { continue; }

                $monthly = (float) ($rank->bonus_amount ?? 0);
                $monthsTotal = (int) ($rank->salary_months ?? 0);
                if ($monthly <= 0 || $monthsTotal <= 0) { continue; }

                // Count how many salary months already paid for this level
                $paidTx = Transaction::where('user_id', $user->id)
                    ->where('type', 'ranking_bonus')
                    ->where(function ($q) use ($level) {
                        $q->where('description', 'like', '%Ranking salary%');
                    })
                    ->get();

                $monthsPaid = 0;
                $paidThisMonth = false;
                foreach ($paidTx as $tx) {
                    $meta = [];
                    if (!empty($tx->metadata)) {
                        $decoded = json_decode($tx->metadata, true);
                        if (is_array($decoded)) { $meta = $decoded; }
                    }
                    // If metadata contains a different level, skip from counting
                    if (isset($meta['ranking_level']) && (int)$meta['ranking_level'] !== $level) {
                        continue;
                    }
                    if (($meta['mode'] ?? '') === 'fixed_salary') {
                        $monthsPaid++;
                        if (optional($tx->created_at)->isCurrentMonth()) {
                            $paidThisMonth = true;
                        }
                    }
                }

                if ($monthsPaid >= $monthsTotal) { continue; }
                if ($paidThisMonth) { continue; }

                // Credit one month
                $user->increment('main_wallet', $monthly);
                Transaction::create([
                    'trx_id' => 'TRX' . strtoupper(dechex(time())) . rand(100, 999),
                    'user_id' => $user->id,
                    'type' => 'ranking_bonus',
                    'amount' => $monthly,
                    'net_amount' => $monthly,
                    'description' => 'Ranking salary (auto monthly payout)',
                    'status' => 'completed',
                    'reference' => 'SAL' . time() . rand(1000, 9999),
                    'metadata' => json_encode([
                        'mode' => 'fixed_salary',
                        'ranking_level' => $level,
                        'months_total' => $monthsTotal,
                        'month_paid' => $monthsPaid + 1,
                        'auto' => true,
                    ])
                ]);
                $countCredited++;
            }
        });

        $this->info('Credited monthly salaries: ' . $countCredited);
        return self::SUCCESS;
    }
}


