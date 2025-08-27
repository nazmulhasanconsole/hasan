<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserRanking;
use App\Models\User;
use App\Services\RankingService;
use App\Models\RankingApprovalRequest;
use Carbon\Carbon;

class RankingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get all available ranking levels
        $rankingLevels = UserRanking::where('status', 'active')
            ->orderBy('level', 'asc')
            ->get();

        // Manual activation: do not auto-apply. We evaluate eligibility in-view.

        // Refresh user to get updated volumes/level
        $user->refresh();

        // Determine eligibility for progress display, but keep CURRENT as the user's active level
        $left = (float) ($user->left_volume ?? 0);
        $right = (float) ($user->right_volume ?? 0);
        [$eligibleRanking, $nextRanking] = $this->computeEligibleAndNext($rankingLevels, $left, $right);

        // Active/current ranking comes from user's saved ranking_level (manual activation)
        $currentRanking = $this->getUserCurrentRanking($user);

        // Compute matched volume and strong side balance for display
        // Reuse already computed volumes
        $matchedVolume = min($left, $right);
        $strongSide = $left > $right ? 'left' : ($right > $left ? 'right' : 'balanced');
        $strongSideBalance = abs($left - $right);

        // Get user's ranking statistics
        $rankingStats = $this->getUserRankingStats($user);
        
        // Get top users by profit
        $topUsers = User::where('status', 'active')
            ->orderBy('profit_wallet', 'desc')
            ->limit(10)
            ->get(['id', 'name', 'username', 'profit_wallet']);

        // Get user's ranking history
        $rankingHistory = $user->transactions()
            ->where('type', 'ranking_bonus')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Salary progress (for fixed salary mode)
        $salaryProgress = null;
        if ($currentRanking && ($currentRanking->bonus_mode ?? null) === 'fixed_salary') {
            $monthsTotal = (int)($currentRanking->salary_duration_months ?? $currentRanking->salary_months ?? 0);
            $monthlyAmount = (float)($currentRanking->salary_amount ?? $currentRanking->bonus_amount ?? 0);

            // Only count salary transactions for the current level using metadata
            $salaryTx = $user->transactions()
                ->where('type', 'ranking_bonus')
                ->where(function ($q) {
                    $q->where('metadata', 'like', '%"mode":"fixed_salary"%');
                })
                ->when($user->ranking_level, function ($q, $lvl) {
                    return $q->where('metadata', 'like', '%"ranking_level":'.$lvl.'%');
                })
                ->orderByDesc('created_at')
                ->get();

            $monthsPaid = $salaryTx->count();

            // 1 month = 30 days from user ranking_achieved_at
            $startAt = $user->ranking_achieved_at ? Carbon::parse($user->ranking_achieved_at) : Carbon::now();
            $nextPayoutAt = null;
            if ($monthsPaid < $monthsTotal && $monthlyAmount > 0) {
                $nextPayoutAt = $startAt->copy()->addDays(30 * ($monthsPaid + 1));
            }

            $salaryProgress = [
                'months_paid' => $monthsPaid,
                'months_total' => $monthsTotal,
                'monthly_amount' => $monthlyAmount,
                'next_payout_at' => $nextPayoutAt ? $nextPayoutAt->toIso8601String() : null,
            ];
        }

        return view('user.rankings.index', compact(
            'rankingLevels',
            'currentRanking',
            'nextRanking',
            'rankingStats',
            'topUsers',
            'rankingHistory',
            'matchedVolume',
            'strongSide',
            'strongSideBalance',
            'salaryProgress'
        ));
    }

    public function activate(Request $request)
    {
        // Change behavior: Send approval request to admin instead of auto-applying
        $user = Auth::user();
        $levels = UserRanking::where('status', 'active')->orderBy('level', 'asc')->get();
        $left = (float) ($user->left_volume ?? 0);
        $right = (float) ($user->right_volume ?? 0);
        [$eligible, $next] = $this->computeEligibleAndNext($levels, $left, $right);
        $target = $eligible ?: $next;

        if (!$target) {
            return redirect()->route('user.rankings.index')->with('error', 'No ranking found to request.');
        }

        RankingApprovalRequest::firstOrCreate([
            'user_id' => $user->id,
            'target_level' => (int)$target->level,
            'status' => 'pending',
        ], [
            'target_name' => $target->name,
            'snapshot' => [
                'left' => $left,
                'right' => $right,
                'left_required' => (float)($target->left_volume_required ?? 0),
                'right_required' => (float)($target->right_volume_required ?? 0),
            ],
        ]);

        return redirect()->route('user.rankings.index')->with('success', 'Request sent to admin for approval.');
    }

    public function requestApproval(Request $request)
    {
        $user = Auth::user();
        $user->refresh();

        // Determine next eligible level (based on volumes)
        $levels = UserRanking::where('status', 'active')->orderBy('level', 'asc')->get();
        $left = (float) ($user->left_volume ?? 0);
        $right = (float) ($user->right_volume ?? 0);
        [$eligible, $next] = $this->computeEligibleAndNext($levels, $left, $right);
        $target = $eligible ?: $next; // request for highest eligible; if none, for first next

        if (!$target) {
            return redirect()->back()->with('error', 'No ranking level found to request.');
        }

        RankingApprovalRequest::create([
            'user_id' => $user->id,
            'target_level' => (int)$target->level,
            'target_name' => $target->name,
            'snapshot' => [
                'left' => $left,
                'right' => $right,
                'left_required' => (float)($target->left_volume_required ?? 0),
                'right_required' => (float)($target->right_volume_required ?? 0),
            ],
            'status' => 'pending',
        ]);

        return redirect()->route('user.rankings.index')->with('success', 'Approval request sent to admin.');
    }

    public function leaderboard()
    {
        $user = Auth::user();
        
        // Get top users by profit (global leaderboard)
        $topUsers = User::where('status', 'active')
            ->orderBy('profit_wallet', 'desc')
            ->paginate(20);

        // Get user's position in leaderboard
        $userPosition = User::where('status', 'active')
            ->where('profit_wallet', '>', $user->profit_wallet)
            ->count() + 1;

        return view('user.rankings.leaderboard', compact('topUsers', 'userPosition'));
    }

    public function achievements()
    {
        $user = Auth::user();
        
        // Get all ranking levels
        $allRankings = UserRanking::where('status', 'active')
            ->orderBy('level', 'asc')
            ->get();

        // Get user's achieved rankings
        $achievedRankings = [];
        $unachievedRankings = [];

        foreach ($allRankings as $ranking) {
            if ($user->profit_wallet >= $ranking->required_profit) {
                $achievedRankings[] = $ranking;
            } else {
                $unachievedRankings[] = $ranking;
            }
        }

        // Get user's total ranking bonuses earned
        $totalRankingBonuses = $user->transactions()
            ->where('type', 'ranking_bonus')
            ->sum('amount');

        return view('user.rankings.achievements', compact(
            'achievedRankings',
            'unachievedRankings',
            'totalRankingBonuses'
        ));
    }

    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'current_level' => $user->ranking_level ?? 0,
            'current_profit' => $user->profit_wallet,
            'total_ranking_bonuses' => $user->transactions()
                ->where('type', 'ranking_bonus')
                ->sum('amount'),
            'monthly_ranking_bonuses' => $user->transactions()
                ->where('type', 'ranking_bonus')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'next_level_progress' => $this->calculateNextLevelProgress($user),
        ];

        return response()->json($stats);
    }

    private function getUserCurrentRanking($user)
    {
        if (!$user->ranking_level) {
            return null;
        }

        return UserRanking::where('level', $user->ranking_level)
            ->where('status', 'active')
            ->first();
    }

    private function getNextRankingLevel($currentRanking, $rankingLevels)
    {
        if (!$currentRanking) {
            return $rankingLevels->first();
        }

        $nextLevel = $currentRanking->level + 1;
        
        foreach ($rankingLevels as $ranking) {
            if ($ranking->level == $nextLevel) {
                return $ranking;
            }
        }

        return null;
    }

    /**
     * Compute the highest eligible ranking for given L/R volumes and the immediate next level.
     * Eligibility rule: level is eligible when left >= left_required AND right >= right_required.
     */
    private function computeEligibleAndNext($rankingLevels, float $left, float $right): array
    {
        $eligible = null;
        $next = null;
        foreach ($rankingLevels as $level) {
            $leftReq = (float) ($level->left_volume_required ?? 0);
            $rightReq = (float) ($level->right_volume_required ?? 0);
            $isEligible = ($leftReq <= 0 || $left >= $leftReq) && ($rightReq <= 0 || $right >= $rightReq);
            if ($isEligible) {
                $eligible = $level; // keep advancing; list is asc by level
                continue;
            }
            // first non-eligible after last eligible is the next target
            $next = $level;
            break;
        }

        // If none eligible yet, current is null and next is the first level
        if (!$eligible && !$next) {
            $next = $rankingLevels->first();
        }

        return [$eligible, $next];
    }

    private function getUserRankingStats($user)
    {
        $currentLevel = (int) ($user->ranking_level ?? 0);

        // Get next level: first active level greater than current (handles gaps)
        $nextRanking = UserRanking::where('status', 'active')
            ->where('level', '>', $currentLevel)
            ->orderBy('level', 'asc')
            ->first();

        if (!$nextRanking) {
            return [
                'current_level' => $currentLevel,
                'next_level' => null,
                'progress_percentage' => 100,
                'profit_needed' => 0,
            ];
        }

        $left = (float) ($user->left_volume ?? 0);
        $right = (float) ($user->right_volume ?? 0);
        $leftReq = (float) ($nextRanking->left_volume_required ?? 0);
        $rightReq = (float) ($nextRanking->right_volume_required ?? 0);

        $leftPct = $leftReq > 0 ? min(100, ($left / $leftReq) * 100) : 0;
        $rightPct = $rightReq > 0 ? min(100, ($right / $rightReq) * 100) : 0;
        $progressPercentage = min($leftPct, $rightPct);

        return [
            'current_level' => $currentLevel,
            'next_level' => $nextRanking,
            'progress_percentage' => $progressPercentage,
            'profit_needed' => 0, // kept for compatibility; progress now based on volumes
        ];
    }

    private function calculateNextLevelProgress($user)
    {
        $currentLevel = (int) ($user->ranking_level ?? 0);

        $nextRanking = UserRanking::where('status', 'active')
            ->where('level', '>', $currentLevel)
            ->orderBy('level', 'asc')
            ->first();

        if (!$nextRanking) {
            return [
                'has_next_level' => false,
                'progress' => 100,
                'remaining' => 0,
            ];
        }

        $left = (float) ($user->left_volume ?? 0);
        $right = (float) ($user->right_volume ?? 0);
        $leftReq = (float) ($nextRanking->left_volume_required ?? 0);
        $rightReq = (float) ($nextRanking->right_volume_required ?? 0);

        $leftPct = $leftReq > 0 ? min(100, ($left / $leftReq) * 100) : 0;
        $rightPct = $rightReq > 0 ? min(100, ($right / $rightReq) * 100) : 0;
        $progress = min($leftPct, $rightPct);
        $remaining = [
            'left' => max(0, $leftReq - $left),
            'right' => max(0, $rightReq - $right),
        ];

        return [
            'has_next_level' => true,
            'next_level' => $nextRanking->level,
            'required_left' => $leftReq,
            'required_right' => $rightReq,
            'bonus_amount' => $nextRanking->bonus_amount,
            'progress' => $progress,
            'remaining' => $remaining,
        ];
    }
}
