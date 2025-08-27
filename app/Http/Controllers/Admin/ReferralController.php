<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferralController extends Controller
{
    public function index()
    {
        $query = Referral::with(['referrer', 'referredUser']);

        if (request('referrer_id')) {
            $query->where('referrer_id', request('referrer_id'));
        }

        if (request('referred_id')) {
            $query->where('referred_id', request('referred_id'));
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

        $referrals = $query->orderByDesc('created_at')->paginate(20);

        $filters = request()->only(['referrer_id', 'referred_id', 'status', 'date_from', 'date_to']);
        $users = User::where('is_admin', false)->get();

        return view('admin.referrals.index', compact('referrals', 'users', 'filters'));
    }

    public function overview()
    {
        $query = User::where('is_admin', false);

        if (request('user_id')) {
            $query->where('id', request('user_id'));
        }

        if (request('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        $referrals = $query
            ->withCount(['referrals', 'referralBonuses'])
            ->withSum('referralBonuses', 'amount')
            ->orderBy('referrals_count', 'desc')
            ->paginate(20);

        $filters = request()->only(['user_id', 'date_from', 'date_to']);
        $users = User::where('is_admin', false)->get();

        return view('admin.referrals.overview', compact('referrals', 'users', 'filters'));
    }

    public function show(Referral $referral)
    {
        $referral->load(['referrer', 'referredUser']);

        return view('admin.referrals.show', compact('referral'));
    }

    public function create()
    {
        $users = User::where('is_admin', false)->get();
        return view('admin.referrals.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'referrer_id' => 'required|exists:users,id|different:referred_id',
            'referred_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,active,inactive',
            'level' => 'nullable|integer|min:1|max:10',
            'total_earned' => 'nullable|numeric|min:0',
            'activated_at' => 'nullable|date',
        ]);

        // Ensure referred user not already linked to a referrer
        $alreadyLinked = Referral::where('referred_id', $validated['referred_id'])->exists();
        if ($alreadyLinked) {
            return back()->withErrors(['referred_id' => 'This user already has a referrer.'])->withInput();
        }

        $referral = Referral::create($validated);

        return redirect()->route('admin.referrals.index')->with('success', 'Referral created successfully.');
    }

    public function edit(Referral $referral)
    {
        $users = User::where('is_admin', false)->get();
        return view('admin.referrals.edit', compact('referral', 'users'));
    }

    public function update(Request $request, Referral $referral)
    {
        $validated = $request->validate([
            'referrer_id' => 'required|exists:users,id|different:referred_id',
            'referred_id' => 'required|exists:users,id',
            'status' => 'required|in:pending,active,inactive',
            'level' => 'nullable|integer|min:1|max:10',
            'total_earned' => 'nullable|numeric|min:0',
            'activated_at' => 'nullable|date',
        ]);

        // If changing referred user, ensure not already linked to another referrer
        $alreadyLinked = Referral::where('referred_id', $validated['referred_id'])
            ->where('id', '!=', $referral->id)
            ->exists();
        if ($alreadyLinked) {
            return back()->withErrors(['referred_id' => 'This user already has a referrer.'])->withInput();
        }

        $referral->update($validated);

        return redirect()->route('admin.referrals.index')->with('success', 'Referral updated successfully.');
    }

    public function destroy(Referral $referral)
    {
        $referral->delete();
        return redirect()->route('admin.referrals.index')->with('success', 'Referral deleted successfully.');
    }

    public function tree()
    {
        // Build a global tree of referrals (non-admin users)
        $referralTree = $this->buildGlobalReferralTree();

        return view('admin.referrals.tree', compact('referralTree'));
    }

    public function bonuses()
    {
        $query = Transaction::where('type', 'referral')
            ->with(['user']);

        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        if (request('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        $bonuses = $query->orderBy('created_at', 'desc')->paginate(50);
        $filters = request()->only(['user_id', 'date_from', 'date_to']);
        $users = User::where('is_admin', false)->get();

        return view('admin.referrals.bonuses', compact('bonuses', 'users', 'filters'));
    }

    public function settings()
    {
        $keys = [
            'referral.signup_bonus',
            'referral.investment_bonus_percentage',
            'referral.deposit_bonus_percentage',
            'referral.max_levels',
            'referral.level_1_percentage',
            'referral.level_2_percentage',
            'referral.level_3_percentage',
            'referral.level_4_percentage',
            'referral.level_5_percentage',
        ];
        $existing = SiteSetting::whereIn('key', $keys)->pluck('value', 'key');
        return view('admin.referrals.settings', [
            'settings' => $existing,
        ]);
    }

    public function createBonus(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'referrer_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:signup,investment,deposit,other',
            'description' => 'nullable|string|max:255',
        ]);

        // Check if user is actually referred by referrer
        $user = User::findOrFail($validated['user_id']);
        if ($user->referred_by !== $validated['referrer_id']) {
            return redirect()->back()
                ->withErrors(['referrer_id' => 'This user is not referred by the selected referrer.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {
            // Create referral bonus transaction
            Transaction::create([
                'user_id' => $validated['referrer_id'], // The referrer gets the bonus
                'type' => 'referral',
                'amount' => $validated['amount'],
                'description' => $validated['description'] ?? 'Referral bonus for user #' . $validated['user_id'],
                'status' => 'completed',
                'reference' => 'REF' . time() . rand(1000, 9999),
                'metadata' => json_encode([
                    'referred_user_id' => $validated['user_id'],
                    'bonus_type' => $validated['type']
                ])
            ]);

            // Add to referrer's referral wallet
            $referrer = User::find($validated['referrer_id']);
            $referrer->increment('referral_wallet', $validated['amount']);
        });

        return redirect()->back()
            ->with('success', 'Referral bonus created successfully.');
    }

    public function updateReferralSettings(Request $request)
    {
        $validated = $request->validate([
            'signup_bonus' => 'required|numeric|min:0',
            'investment_bonus_percentage' => 'required|numeric|min:0|max:100',
            'deposit_bonus_percentage' => 'required|numeric|min:0|max:100',
            'max_referral_levels' => 'nullable|integer|min:1|max:10',
            // support dynamic levels array e.g., levels[1]..levels[n]
            'levels' => 'nullable|array',
            'levels.*' => 'nullable|numeric|min:0|max:100',
            // backward compat fixed fields
            'level_1_percentage' => 'nullable|numeric|min:0|max:100',
            'level_2_percentage' => 'nullable|numeric|min:0|max:100',
            'level_3_percentage' => 'nullable|numeric|min:0|max:100',
            'level_4_percentage' => 'nullable|numeric|min:0|max:100',
            'level_5_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        // Persist to site settings table with referral.* keys
        $map = [
            'signup_bonus' => 'referral.signup_bonus',
            'investment_bonus_percentage' => 'referral.investment_bonus_percentage',
            'deposit_bonus_percentage' => 'referral.deposit_bonus_percentage',
            'max_referral_levels' => 'referral.max_levels',
        ];

        foreach ($map as $field => $key) {
            $value = $validated[$field] ?? null;
            // store null as 0 for numeric settings
            if ($value === null) { $value = 0; }
            SiteSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => (string) $value,
                    'type' => 'number',
                    'description' => 'Referral setting '
                ]
            );
        }

        // Persist dynamic level percentages
        $levels = $validated['levels'] ?? [];
        // merge backward compat fields if provided
        for ($i = 1; $i <= 10; $i++) {
            $legacy = $validated['level_'.$i.'_percentage'] ?? null;
            if ($legacy !== null) {
                $levels[$i] = $legacy;
            }
        }
        // Determine max levels
        $maxLevels = (int)($validated['max_referral_levels'] ?? max(array_keys($levels ?: [1 => 0])));
        if ($maxLevels < 1) { $maxLevels = 1; }
        if ($maxLevels > 10) { $maxLevels = 10; }
        SiteSetting::updateOrCreate(['key' => 'referral.max_levels'], [
            'value' => (string) $maxLevels,
            'type' => 'number',
            'description' => 'Referral setting '
        ]);

        for ($i = 1; $i <= $maxLevels; $i++) {
            $val = isset($levels[$i]) ? (float)$levels[$i] : 0;
            SiteSetting::updateOrCreate(
                ['key' => 'referral.level_'.$i.'_percentage'],
                [
                    'value' => (string) $val,
                    'type' => 'number',
                    'description' => 'Referral level '.$i.' percentage'
                ]
            );
        }

        return redirect()->back()
            ->with('success', 'Referral settings updated successfully.');
    }

    public function exportReferrals(Request $request)
    {
        $referrals = User::where('role', 'user')
            ->whereNotNull('referred_by')
            ->with(['referrer'])
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('id', $userId);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'referrals_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($referrals) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'User',
                'Referrer',
                'Join Date',
                'Total Referrals',
                'Total Bonus Earned'
            ]);

            foreach ($referrals as $referral) {
                fputcsv($file, [
                    $referral->name,
                    $referral->referrer->name,
                    $referral->created_at->format('Y-m-d H:i:s'),
                    $referral->referrals()->count(),
                    $referral->referralBonuses()->sum('amount')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportBonuses(Request $request)
    {
        $bonuses = ReferralBonus::with(['user', 'referrer'])
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->referrer_id, function ($query, $referrerId) {
                return $query->where('referrer_id', $referrerId);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'referral_bonuses_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($bonuses) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Transaction ID',
                'User',
                'Referrer',
                'Amount',
                'Type',
                'Description',
                'Status',
                'Date'
            ]);

            foreach ($bonuses as $bonus) {
                fputcsv($file, [
                    $bonus->trx_id,
                    $bonus->user->name,
                    $bonus->referrer->name,
                    $bonus->amount,
                    $bonus->type,
                    $bonus->description,
                    $bonus->status,
                    $bonus->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function buildReferralTree($user, $maxLevels = 5)
    {
        $tree = [];
        $this->buildReferralLevel($user, $tree, 1, $maxLevels);
        return $tree;
    }

    private function buildReferralLevel($user, &$tree, $level, $maxLevels)
    {
        if ($level > $maxLevels) {
            return;
        }

        $referrals = $user->referrals()->with(['referralBonuses'])->get();
        
        foreach ($referrals as $referral) {
            $referralData = [
                'user' => $referral,
                'level' => $level,
                'total_bonus' => $referral->referralBonuses()->sum('amount'),
                'referrals_count' => $referral->referrals()->count(),
                'children' => []
            ];

            if ($level < $maxLevels) {
                $this->buildReferralLevel($referral, $referralData['children'], $level + 1, $maxLevels);
            }

            $tree[] = $referralData;
        }
    }

    private function buildGlobalReferralTree()
    {
        $rootUsers = User::where('is_admin', false)
            ->whereNull('referred_by')
            ->with(['referrals'])
            ->get();

        $tree = [];
        foreach ($rootUsers as $rootUser) {
            $children = [];
            $this->buildReferralLevel($rootUser, $children, 1, 5);
            $tree[] = [
                'user' => $rootUser,
                'level' => 0,
                'children' => $children
            ];
        }

        return $tree;
    }

    private function getReferralStatistics($user)
    {
        $referrals = $user->referrals()->with(['referralBonuses'])->get();
        
        $totalReferrals = $referrals->count();
        $totalBonusEarned = $user->referralBonuses()->sum('amount');
        $activeReferrals = $referrals->where('status', 'active')->count();
        
        $levelStats = [];
        for ($i = 1; $i <= 5; $i++) {
            $levelReferrals = $this->getReferralsAtLevel($user, $i);
            $levelStats[$i] = [
                'count' => $levelReferrals->count(),
                'bonus' => $levelReferrals->sum('referral_bonus')
            ];
        }

        return [
            'total_referrals' => $totalReferrals,
            'total_bonus_earned' => $totalBonusEarned,
            'active_referrals' => $activeReferrals,
            'level_stats' => $levelStats
        ];
    }

    private function getReferralsAtLevel($user, $level)
    {
        if ($level === 1) {
            return $user->referrals;
        }

        $referrals = collect();
        $currentLevelUsers = $user->referrals;

        for ($i = 2; $i <= $level; $i++) {
            $nextLevelUsers = collect();
            foreach ($currentLevelUsers as $currentUser) {
                $nextLevelUsers = $nextLevelUsers->merge($currentUser->referrals);
            }
            $currentLevelUsers = $nextLevelUsers;
        }

        return $currentLevelUsers;
    }
}
