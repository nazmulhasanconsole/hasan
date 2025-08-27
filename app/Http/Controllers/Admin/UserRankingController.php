<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRanking;
use App\Models\UserBadge;
use App\Models\RankingApprovalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UserRankingController extends Controller
{
    public function index()
    {
        $query = UserRanking::query();

        if (request('level')) {
            $query->where('level', request('level'));
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        $rankings = $query
            ->orderBy('level', 'desc')
            ->orderBy('bonus_amount', 'desc')
            ->paginate(20);

        $filters = request()->only(['level', 'status', 'date_from', 'date_to']);
        $levels = range(1, 10);

        return view('admin.rankings.index', compact('rankings', 'levels', 'filters'));
    }

    public function approvals()
    {
        $requests = RankingApprovalRequest::with('user')
            ->orderByDesc('created_at')
            ->paginate(20);
        return view('admin.rankings.approvals', compact('requests'));
    }

    public function approveRequest(RankingApprovalRequest $requestModel)
    {
        $user = $requestModel->user;
        $targetLevel = $requestModel->target_level;
        $target = UserRanking::where('level', $targetLevel)->first();
        if (!$target) {
            return back()->with('error', 'Target level not found.');
        }
        // Apply selected level via RankingService credit logic by temporarily setting volumes to meet target
        $user->ranking_level = $targetLevel - 1; // force upgrade path
        $user->save();
        app(\App\Services\RankingService::class)->applyForUser($user);
        $requestModel->update(['status' => 'approved', 'approved_at' => now()]);
        return back()->with('success', 'Ranking approved and applied.');
    }

    public function rejectRequest(RankingApprovalRequest $requestModel)
    {
        $requestModel->update(['status' => 'rejected']);
        return back()->with('success', 'Request rejected.');
    }

    public function cancelRequest(RankingApprovalRequest $requestModel)
    {
        $requestModel->update(['status' => 'cancelled']);
        return back()->with('success', 'Request cancelled.');
    }

    public function create()
    {
        $levels = range(1, 10);
        $bonusModes = ['fixed_amount', 'fixed_salary', 'profit_share'];
        $bonusTypes = ['fixed', 'percentage'];
        $statuses = ['active', 'inactive'];

        return view('admin.rankings.create', compact('levels', 'bonusModes', 'bonusTypes', 'statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'level' => 'required|integer|min:1|max:10',
            'left_volume_required' => 'nullable|numeric|min:0',
            'right_volume_required' => 'nullable|numeric|min:0',
            // Dynamic bonus fields (optional, depending on toggles)
            'ranking_enable_fixed_salary' => 'nullable|boolean',
            'salary_amount' => 'nullable|numeric|min:0',
            'salary_duration_months' => 'nullable|integer|min:1',
            'ranking_enable_fixed_amount' => 'nullable|boolean',
            'fixed_amount' => 'nullable|numeric|min:0',
            'ranking_enable_profit_share' => 'nullable|boolean',
            'profit_share_percentage' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        // Prepare payload aligned to DB columns
        $payload = [
            'name' => $validated['name'],
            'level' => $validated['level'],
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
            'min_profit_required' => 0, // excluded by business rule
            'left_volume_required' => (float)($validated['left_volume_required'] ?? 0),
            'right_volume_required' => (float)($validated['right_volume_required'] ?? 0),
        ];

        // Determine bonus values from inputs; do not wipe other fields inadvertently
        $salaryAmount = (float) ($validated['salary_amount'] ?? 0);
        $salaryMonths = (int) ($validated['salary_duration_months'] ?? 0);
        $fixedAmount = (float) ($validated['fixed_amount'] ?? 0);
        $profitPct = (float) ($validated['profit_share_percentage'] ?? 0);

        $hasSalary = ($request->boolean('ranking_enable_fixed_salary') || $salaryAmount > 0 || $salaryMonths > 0) && $salaryAmount > 0 && $salaryMonths > 0;
        $hasFixed = ($request->boolean('ranking_enable_fixed_amount') || $fixedAmount > 0) && $fixedAmount > 0;
        $hasProfit = ($request->boolean('ranking_enable_profit_share') || $profitPct > 0) && $profitPct > 0;

        if ($hasSalary) {
            $payload['salary_amount'] = $salaryAmount;
            $payload['salary_duration_months'] = $salaryMonths;
        }
        if ($hasFixed) {
            $payload['fixed_amount'] = $fixedAmount;
        }
        if ($hasProfit) {
            $payload['profit_share_percentage'] = $profitPct;
        }

        // Choose a primary bonus mode for summary fields; precedence: salary > fixed > profit
        if ($hasSalary) {
            $payload['bonus_mode'] = 'fixed_salary';
            $payload['bonus_type'] = 'fixed';
            $payload['bonus_amount'] = $salaryAmount;
            $payload['salary_months'] = $salaryMonths;
        } elseif ($hasFixed) {
            $payload['bonus_mode'] = 'fixed_amount';
            $payload['bonus_type'] = 'fixed';
            $payload['bonus_amount'] = $fixedAmount;
            $payload['salary_months'] = 0;
        } elseif ($hasProfit) {
            $payload['bonus_mode'] = 'profit_share';
            $payload['bonus_type'] = 'percentage';
            $payload['bonus_amount'] = $profitPct;
            $payload['salary_months'] = 0;
        } else {
            // Default
            $payload['bonus_mode'] = 'fixed_amount';
            $payload['bonus_type'] = 'fixed';
            $payload['bonus_amount'] = 0;
            $payload['salary_months'] = 0;
        }

        // Handle badge image upload
        if ($request->hasFile('badge_image')) {
            $path = $request->file('badge_image')->store('rankings', 'public');
            $payload['badge'] = $path;
        }

        UserRanking::create($payload);

        return redirect()->route('admin.rankings.index')
            ->with('success', 'User ranking created successfully.');
    }

    public function show(UserRanking $ranking)
    {
        return view('admin.rankings.show', compact('ranking'));
    }

    public function edit(UserRanking $ranking)
    {
        $levels = range(1, 10);
        $bonusModes = ['fixed_amount', 'fixed_salary', 'profit_share'];
        $bonusTypes = ['fixed', 'percentage'];
        $statuses = ['active', 'inactive'];

        return view('admin.rankings.edit', compact('ranking', 'levels', 'bonusModes', 'bonusTypes', 'statuses'));
    }

    public function update(Request $request, UserRanking $ranking)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'badge_image' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
            'level' => 'required|integer|min:1|max:10',
            'left_volume_required' => 'nullable|numeric|min:0',
            'right_volume_required' => 'nullable|numeric|min:0',
            'ranking_enable_fixed_salary' => 'nullable|boolean',
            'salary_amount' => 'nullable|numeric|min:0',
            'salary_duration_months' => 'nullable|integer|min:1',
            'ranking_enable_fixed_amount' => 'nullable|boolean',
            'fixed_amount' => 'nullable|numeric|min:0',
            'ranking_enable_profit_share' => 'nullable|boolean',
            'profit_share_percentage' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $payload = [
            'name' => $validated['name'],
            'level' => $validated['level'],
            'status' => $validated['status'],
            'description' => $validated['description'] ?? null,
            'min_profit_required' => 0,
            'left_volume_required' => (float)($validated['left_volume_required'] ?? $ranking->left_volume_required ?? 0),
            'right_volume_required' => (float)($validated['right_volume_required'] ?? $ranking->right_volume_required ?? 0),
        ];

        // UPDATE: do not erase other fields; respect values provided; precedence for summary
        $salaryAmount = (float) ($validated['salary_amount'] ?? $ranking->salary_amount ?? 0);
        $salaryMonths = (int) ($validated['salary_duration_months'] ?? $ranking->salary_duration_months ?? 0);
        $fixedAmount = (float) ($validated['fixed_amount'] ?? $ranking->fixed_amount ?? 0);
        $profitPct = (float) ($validated['profit_share_percentage'] ?? $ranking->profit_share_percentage ?? 0);

        $hasSalary = ($request->boolean('ranking_enable_fixed_salary') || ($validated['salary_amount'] ?? null) !== null || ($validated['salary_duration_months'] ?? null) !== null) && $salaryAmount > 0 && $salaryMonths > 0;
        $hasFixed = ($request->boolean('ranking_enable_fixed_amount') || ($validated['fixed_amount'] ?? null) !== null) && $fixedAmount > 0;
        $hasProfit = ($request->boolean('ranking_enable_profit_share') || ($validated['profit_share_percentage'] ?? null) !== null) && $profitPct > 0;

        if ($hasSalary) {
            $payload['bonus_mode'] = 'fixed_salary';
            $payload['bonus_type'] = 'fixed';
            $payload['bonus_amount'] = $salaryAmount;
            $payload['salary_months'] = $salaryMonths;
            $payload['salary_amount'] = $salaryAmount;
            $payload['salary_duration_months'] = $salaryMonths;
        } elseif ($hasFixed) {
            $payload['bonus_mode'] = 'fixed_amount';
            $payload['bonus_type'] = 'fixed';
            $payload['bonus_amount'] = $fixedAmount;
            $payload['salary_months'] = 0;
            $payload['fixed_amount'] = $fixedAmount;
        } elseif ($hasProfit) {
            $payload['bonus_mode'] = 'profit_share';
            $payload['bonus_type'] = 'percentage';
            $payload['bonus_amount'] = $profitPct;
            $payload['salary_months'] = 0;
            $payload['profit_share_percentage'] = $profitPct;
        }

        if ($request->hasFile('badge_image')) {
            $path = $request->file('badge_image')->store('rankings', 'public');
            $payload['badge'] = $path;
        }

        $ranking->update($payload);

        return redirect()->route('admin.rankings.show', $ranking)
            ->with('success', 'User ranking updated successfully.');
    }

    public function destroy(UserRanking $ranking)
    {
        $ranking->delete();

        return redirect()->route('admin.rankings.index')
            ->with('success', 'User ranking deleted successfully.');
    }

    public function toggleStatus(UserRanking $ranking)
    {
        $ranking->update([
            'status' => $ranking->status === 'active' ? 'inactive' : 'active'
        ]);

        $status = $ranking->status === 'active' ? 'activated' : 'deactivated';
        return redirect()->route('admin.rankings.index')
            ->with('success', "Ranking {$status} successfully.");
    }

    public function leaderboard()
    {
        $leaderboard = UserRanking::orderBy('level', 'desc')
            ->orderBy('bonus_amount', 'desc')
            ->take(100)
            ->get();

        return view('admin.rankings.leaderboard', compact('leaderboard'));
    }

    public function badges()
    {
        $badges = UserBadge::with(['user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $filters = request()->only(['badge_type', 'user_id', 'date_from', 'date_to']);

        if (request('badge_type')) {
            $badges->where('badge_type', request('badge_type'));
        }

        if (request('user_id')) {
            $badges->where('user_id', request('user_id'));
        }

        if (request('date_from')) {
            $badges->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $badges->whereDate('created_at', '<=', request('date_to'));
        }

        $users = User::where('is_admin', false)->get();
        $badgeTypes = ['investment', 'referral', 'activity', 'achievement', 'special'];

        return view('admin.rankings.badges', compact('badges', 'users', 'badgeTypes', 'filters'));
    }

    public function createBadge(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'badge_type' => 'required|string',
            'badge_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'icon' => 'nullable|string|max:255',
            'points_reward' => 'nullable|integer|min:0',
            'bonus_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        UserBadge::create($validated);

        return redirect()->back()
            ->with('success', 'Badge created successfully.');
    }

    public function recalculateRankings()
    {
        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {
            $this->calculateUserRanking($user);
        }

        return redirect()->back()
            ->with('success', 'All user rankings recalculated successfully.');
    }

    public function calculateUserRanking(User $user)
    {
        // Compute binary referral volumes dynamically from user balances (left/right)
        $leftVolume = (float) ($user->left_volume ?? 0);
        $rightVolume = (float) ($user->right_volume ?? 0);
        $matchedVolume = min($leftVolume, $rightVolume);

        // Find highest matching ranking requirement using ONLY left/right volume thresholds
        $eligible = UserRanking::where('status', 'active')
            ->orderBy('level', 'desc')
            ->get()
            ->first(function ($rank) use ($leftVolume, $rightVolume) {
                $leftReq = (float) ($rank->left_volume_required ?? 0);
                $rightReq = (float) ($rank->right_volume_required ?? 0);
                return ($leftReq <= 0 || $leftVolume >= $leftReq)
                    && ($rightReq <= 0 || $rightVolume >= $rightReq);
            });

        if (!$eligible) {
            return UserRanking::firstOrCreate(['user_id' => $user->id], [
                'level' => 1,
                'name' => 'Bronze Member',
                'status' => 'active',
            ]);
        }

        // Award bonus if newly unlocked based on mode
        $ranking = UserRanking::updateOrCreate(
            ['user_id' => $user->id],
            [
                'level' => $eligible->level,
                'name' => $eligible->name,
                'badge' => $eligible->badge,
                'min_profit_required' => $eligible->min_profit_required,
                'left_volume_required' => $eligible->left_volume_required,
                'right_volume_required' => $eligible->right_volume_required,
                'bonus_mode' => $eligible->bonus_mode,
                'bonus_type' => $eligible->bonus_type,
                'bonus_amount' => $eligible->bonus_amount,
                'salary_months' => $eligible->salary_months,
                'status' => 'active',
            ]
        );

        // Read feature toggles from settings (defaults to enabled if not set)
        $toggles = \App\Models\SiteSetting::whereIn('key', [
            'ranking_enable_fixed_amount',
            'ranking_enable_fixed_salary',
            'ranking_enable_profit_share',
        ])->pluck('value', 'key');
        $isEnabled = function (string $key) use ($toggles): bool {
            if (!isset($toggles[$key])) return true;
            $val = $toggles[$key];
            return in_array(strtolower((string)$val), ['1','true','yes','on'], true);
        };

        // Immediate grant logic per mode
        if ($eligible->bonus_mode === 'fixed_amount' && $isEnabled('ranking_enable_fixed_amount')) {
            $amount = (float)$eligible->bonus_amount;
            if ($eligible->bonus_type === 'percentage') {
                // Percentage of matched binary volume
                $amount = $matchedVolume * ((float)$eligible->bonus_amount / 100);
            }
            if ($amount > 0) {
                $user->increment('referral_wallet', $amount);
                \App\Models\Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'ranking_bonus',
                    'amount' => $amount,
                    'description' => 'Ranking bonus (fixed): ' . ($eligible->name ?? ('Level ' . $eligible->level)),
                    'status' => 'completed',
                    'reference' => 'RANK' . time() . rand(1000, 9999),
                    'metadata' => json_encode(['ranking_id' => $ranking->id, 'mode' => 'fixed_amount', 'matched_volume' => $matchedVolume])
                ]);
            }
        } elseif ($eligible->bonus_mode === 'profit_share' && $isEnabled('ranking_enable_profit_share')) {
            // Company profit share as % of matched volume
            $pct = (float)$eligible->bonus_amount;
            $amount = $matchedVolume * ($pct / 100);
            if ($amount > 0) {
                $user->increment('referral_wallet', $amount);
                \App\Models\Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'ranking_bonus',
                    'amount' => $amount,
                    'description' => 'Ranking bonus (profit share): ' . ($eligible->name ?? ('Level ' . $eligible->level)),
                    'status' => 'completed',
                    'reference' => 'RANK' . time() . rand(1000, 9999),
                    'metadata' => json_encode(['ranking_id' => $ranking->id, 'mode' => 'profit_share', 'percent' => $pct, 'matched_volume' => $matchedVolume])
                ]);
            }
        } elseif ($eligible->bonus_mode === 'fixed_salary' && $isEnabled('ranking_enable_fixed_salary')) {
            // Salary basis: pay first month immediately, schedule remaining via external cron
            $monthly = (float)$eligible->bonus_amount;
            $months = (int)($eligible->salary_months ?? 0);
            if ($monthly > 0 && $months > 0) {
                $user->increment('referral_wallet', $monthly);
                \App\Models\Transaction::create([
                    'user_id' => $user->id,
                    'type' => 'ranking_bonus',
                    'amount' => $monthly,
                    'description' => 'Ranking salary (month 1/' . $months . '): ' . ($eligible->name ?? ('Level ' . $eligible->level)),
                    'status' => 'completed',
                    'reference' => 'RANK' . time() . rand(1000, 9999),
                    'metadata' => json_encode(['ranking_id' => $ranking->id, 'mode' => 'fixed_salary', 'months_total' => $months, 'month_paid' => 1])
                ]);
            }
        }

        // For subsequent salary months or complex schedules, an external scheduler can run based on ranking config
        return $ranking;
    }

    private function calculateLevel($points)
    {
        if ($points >= 10000) return 10;
        if ($points >= 8000) return 9;
        if ($points >= 6000) return 8;
        if ($points >= 4000) return 7;
        if ($points >= 2500) return 6;
        if ($points >= 1500) return 5;
        if ($points >= 800) return 4;
        if ($points >= 400) return 3;
        if ($points >= 150) return 2;
        return 1;
    }

    private function getLevelTitle($level)
    {
        $titles = [
            1 => 'Bronze Member',
            2 => 'Silver Member',
            3 => 'Gold Member',
            4 => 'Platinum Member',
            5 => 'Diamond Member',
            6 => 'Emerald Member',
            7 => 'Ruby Member',
            8 => 'Sapphire Member',
            9 => 'Master Member',
            10 => 'Grand Master'
        ];
        
        return $titles[$level] ?? 'Unknown Level';
    }

    private function getLevelDescription($level)
    {
        $descriptions = [
            1 => 'New member with basic privileges',
            2 => 'Active member with enhanced features',
            3 => 'Valued member with premium benefits',
            4 => 'Elite member with exclusive access',
            5 => 'Distinguished member with VIP treatment',
            6 => 'Honored member with special rewards',
            7 => 'Revered member with unique benefits',
            8 => 'Legendary member with exceptional privileges',
            9 => 'Master member with ultimate benefits',
            10 => 'Grand Master with legendary status'
        ];
        
        return $descriptions[$level] ?? 'No description available';
    }

    private function getLevelBonus($level)
    {
        $bonuses = [
            1 => 0,
            2 => 2,
            3 => 5,
            4 => 8,
            5 => 12,
            6 => 16,
            7 => 20,
            8 => 25,
            9 => 30,
            10 => 40
        ];
        
        return $bonuses[$level] ?? 0;
    }

    public function exportRankings(Request $request)
    {
        $rankings = UserRanking::with(['user'])
            ->when($request->level, function ($query, $level) {
                return $query->where('level', $level);
            })
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('level', 'desc')
            ->orderBy('points', 'desc')
            ->get();

        $filename = 'user_rankings_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rankings) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'User',
                'Level',
                'Title',
                'Points',
                'Bonus Percentage',
                'Created Date'
            ]);

            foreach ($rankings as $ranking) {
                fputcsv($file, [
                    $ranking->user->name,
                    $ranking->level,
                    $ranking->title,
                    $ranking->points,
                    $ranking->bonus_percentage,
                    $ranking->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportBadges(Request $request)
    {
        $badges = UserBadge::with(['user'])
            ->when($request->badge_type, function ($query, $type) {
                return $query->where('badge_type', $type);
            })
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'user_badges_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($badges) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'User',
                'Badge Type',
                'Badge Name',
                'Description',
                'Points Reward',
                'Bonus Percentage',
                'Awarded Date'
            ]);

            foreach ($badges as $badge) {
                fputcsv($file, [
                    $badge->user->name,
                    $badge->badge_type,
                    $badge->badge_name,
                    $badge->description,
                    $badge->points_reward,
                    $badge->bonus_percentage,
                    $badge->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
