<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserRanking;

class RankingService
{
    /**
     * Apply ranking evaluation and payout to a single user.
     */
    public function applyForUser(User $user)
    {
        // Binary volumes from user record
        $leftVolume = (float) ($user->left_volume ?? 0);
        $rightVolume = (float) ($user->right_volume ?? 0);
        $matchedVolume = min($leftVolume, $rightVolume);

        // Find highest matching ranking (based on left/right only)
        $eligible = UserRanking::where('status', 'active')
            ->orderBy('level', 'desc')
            ->get()
            ->first(function ($rank) use ($leftVolume, $rightVolume) {
                $leftReq = (float) ($rank->left_volume_required ?? 0);
                $rightReq = (float) ($rank->right_volume_required ?? 0);
                return ($leftReq <= 0 || $leftVolume >= $leftReq)
                    && ($rightReq <= 0 || $rightVolume >= $rightReq);
            });

        $previousLevel = (int) ($user->ranking_level ?? 0);

        // Update user's ranking level (upgrade/downgrade or clear)
        if ($eligible) {
            $newLevel = (int) $eligible->level;
            // Set achieved_at when upgrading to higher level
            if ($newLevel > $previousLevel) {
                $user->ranking_achieved_at = now();
            }
            $user->ranking_level = $newLevel;
            $user->save();
        } else {
            $user->ranking_level = null;
            $user->save();
        }

        // Read global toggles (default enabled)
        $toggles = SiteSetting::whereIn('key', [
            'ranking_enable_fixed_amount',
            'ranking_enable_fixed_salary',
            'ranking_enable_profit_share',
        ])->pluck('value', 'key');
        $isEnabled = function (string $key) use ($toggles): bool {
            if (!isset($toggles[$key])) return true;
            $val = $toggles[$key];
            return in_array(strtolower((string)$val), ['1','true','yes','on'], true);
        };

        // Only pay when upgrading to a strictly higher level than before
        if ($eligible && (int)$eligible->level > $previousLevel) {
            // Single immediate payout according to eligible mode
            if ($eligible->bonus_mode === 'fixed_amount' && $isEnabled('ranking_enable_fixed_amount')) {
                // Credit fixed amount to MAIN wallet one-time on activation
                $amount = (float)($eligible->fixed_amount ?? $eligible->bonus_amount);
                if ($eligible->bonus_type === 'percentage') {
                    $amount = $matchedVolume * ((float)$eligible->bonus_amount / 100);
                }
                if ($amount > 0) {
                    $this->creditToMain($user, $amount, 'Ranking bonus (fixed): ' . ($eligible->name ?? ('Level ' . $eligible->level)), [
                        'ranking_level' => $eligible->level, 'mode' => 'fixed_amount', 'matched_volume' => $matchedVolume
                    ]);
                }
            } elseif ($eligible->bonus_mode === 'profit_share' && $isEnabled('ranking_enable_profit_share')) {
                $pct = (float)$eligible->bonus_amount;
                $amount = $matchedVolume * ($pct / 100);
                if ($amount > 0) {
                    $this->credit($user, $amount, 'Ranking bonus (profit share): ' . ($eligible->name ?? ('Level ' . $eligible->level)), [
                        'ranking_level' => $eligible->level, 'mode' => 'profit_share', 'percent' => $pct, 'matched_volume' => $matchedVolume
                    ]);
                }
            } elseif ($eligible->bonus_mode === 'fixed_salary' && $isEnabled('ranking_enable_fixed_salary')) {
                $monthly = (float)$eligible->bonus_amount;
                $months = (int)($eligible->salary_months ?? 0);
                if ($monthly > 0 && $months > 0) {
                    $this->credit($user, $monthly, 'Ranking salary (month 1/' . $months . '): ' . ($eligible->name ?? ('Level ' . $eligible->level)), [
                        'ranking_level' => $eligible->level, 'mode' => 'fixed_salary', 'months_total' => $months, 'month_paid' => 1
                    ]);
                }
            }

            // After awarding, subtract the required volumes to carry forward the strong side balance
            $leftReq = (float) ($eligible->left_volume_required ?? 0);
            $rightReq = (float) ($eligible->right_volume_required ?? 0);
            if ($leftReq > 0 || $rightReq > 0) {
                $newLeft = max(0, ((float)($user->left_volume ?? 0)) - $leftReq);
                $newRight = max(0, ((float)($user->right_volume ?? 0)) - $rightReq);
                // Use direct update to avoid triggering casts anomalies
                $user->left_volume = $newLeft;
                $user->right_volume = $newRight;
                $user->save();
            }
        }

        return $eligible;
    }

    private function credit(User $user, float $amount, string $description, array $meta = []): void
    {
        $user->increment('referral_wallet', $amount);
        Transaction::create([
            'trx_id' => 'TRX' . strtoupper(dechex(time())) . rand(100, 999),
            'user_id' => $user->id,
            'type' => 'ranking_bonus',
            'amount' => $amount,
            'net_amount' => $amount,
            'description' => $description,
            'status' => 'completed',
            'reference' => 'RANK' . time() . rand(1000, 9999),
            'metadata' => json_encode($meta)
        ]);
    }

    private function creditToMain(User $user, float $amount, string $description, array $meta = []): void
    {
        $user->increment('main_wallet', $amount);
        Transaction::create([
            'trx_id' => 'TRX' . strtoupper(dechex(time())) . rand(100, 999),
            'user_id' => $user->id,
            'type' => 'ranking_bonus',
            'amount' => $amount,
            'net_amount' => $amount,
            'description' => $description . ' (to main wallet)',
            'status' => 'completed',
            'reference' => 'RANK' . time() . rand(1000, 9999),
            'metadata' => json_encode($meta + ['wallet' => 'main'])
        ]);
    }
}


