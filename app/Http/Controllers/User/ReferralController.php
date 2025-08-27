<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Referral;
use App\Models\SiteSetting;
// use App\Models\ReferralTarget; // Not present; using static config instead
use App\Models\User;

class ReferralController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Ensure we have the latest persisted values from DB
        $user->refresh();
        
        // Ensure user has unique main/left/right referral codes
        $didUpdateCodes = false;
        if (empty($user->referral_code)) { $user->referral_code = $this->generateUniqueCode(); $didUpdateCodes = true; }
        if (empty($user->left_referral_code)) { $user->left_referral_code = $this->generateUniqueSideCode('L'); $didUpdateCodes = true; }
        if (empty($user->right_referral_code)) { $user->right_referral_code = $this->generateUniqueSideCode('R'); $didUpdateCodes = true; }
        if ($didUpdateCodes) { $user->save(); }

        // Get user's referral code
        $referralCode = $user->referral_code;
        
        // Get direct referrals (level 1)
        $directReferrals = $user->referralRecords()
            ->with('referredUser')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Get referral statistics
        $totalReferrals = $user->referralRecords()->count();
        $activeReferrals = $user->referralRecords()
            ->whereHas('referredUser', function($query) {
                $query->where('status', 'active');
            })->count();

        // Get binary volumes from users table
        $leftVolume = (float) ($user->left_volume ?? 0);
        $rightVolume = (float) ($user->right_volume ?? 0);
        // Referral earnings = left + right (per request)
        $totalReferralEarnings = $leftVolume + $rightVolume;
        
        // Build referral targets dynamically from SiteSettings; fallback to sensible defaults
        $maxLevels = (int) (SiteSetting::where('key', 'referral.max_levels')->value('value') ?? 5);
        if ($maxLevels < 1) { $maxLevels = 1; }
        if ($maxLevels > 10) { $maxLevels = 10; }

        // Default thresholds if admin did not configure
        $defaultRequired = [1=>3,2=>8,3=>15,4=>25,5=>50,6=>80,7=>120,8=>170,9=>230,10=>300];
        $referralTargets = collect();
        for ($i = 1; $i <= $maxLevels; $i++) {
            $bonus = (float) (SiteSetting::where('key', 'referral.level_'.$i.'_percentage')->value('value') ?? 0);
            $required = (int) (SiteSetting::where('key', 'referral.level_'.$i.'_required_active')->value('value') ?? ($defaultRequired[$i] ?? ($i * 10)));
            $referralTargets->push((object) [
                'level' => $i,
                'required_active' => $required,
                'bonus' => $bonus,
                'status' => 'active'
            ]);
        }
        
        // Calculate user's current referral level
        $currentLevel = $this->calculateReferralLevelDynamic($user, $referralTargets);
        
        // Get next level requirements
        $nextLevel = $this->getNextLevelRequirements($currentLevel, $referralTargets);

        return view('user.referrals.index', compact(
            'referralCode',
            'directReferrals',
            'totalReferrals',
            'activeReferrals',
            'totalReferralEarnings',
            'referralTargets',
            'currentLevel',
            'nextLevel',
            'leftVolume',
            'rightVolume'
        ));
    }

    public function tree()
    {
        $user = Auth::user();
        
        // Get multi-level referral tree
        $referralTree = $this->buildReferralTree($user);
        
        return view('user.referrals.tree', compact('referralTree'));
    }

    public function earnings()
    {
        $user = Auth::user();
        
        // Get referral earnings history
        $earnings = $user->transactions()
            ->where('type', 'referral_bonus')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalEarnings = $user->transactions()
            ->where('type', 'referral_bonus')
            ->sum('amount');

        $monthlyEarnings = $user->transactions()
            ->where('type', 'referral_bonus')
            ->whereMonth('created_at', now()->month)
            ->sum('amount');

        return view('user.referrals.earnings', compact(
            'earnings',
            'totalEarnings',
            'monthlyEarnings'
        ));
    }

    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'total_referrals' => $user->referralRecords()->count(),
            'active_referrals' => $user->referralRecords()
                ->whereHas('referredUser', function($query) {
                    $query->where('status', 'active');
                })->count(),
            'total_earnings' => $user->referral_wallet,
            'monthly_earnings' => $user->transactions()
                ->where('type', 'referral_bonus')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'referral_level' => $this->calculateReferralLevel($user),
        ];

        return response()->json($stats);
    }

    public function generateReferralLink()
    {
        $user = Auth::user();
        
        if (!$user->referral_code) {
            $user->update(['referral_code' => $this->generateUniqueReferralCode()]);
        }
        if (!$user->left_referral_code) {
            $user->update(['left_referral_code' => $this->generateUniqueReferralCode()]);
        }
        if (!$user->right_referral_code) {
            $user->update(['right_referral_code' => $this->generateUniqueReferralCode()]);
        }

        $referralLink = route('register', ['ref' => $user->referral_code]);
        $leftLink = route('register', ['ref' => $user->left_referral_code, 'side' => 'left']);
        $rightLink = route('register', ['ref' => $user->right_referral_code, 'side' => 'right']);

        return response()->json([
            'referral_code' => $user->referral_code,
            'referral_link' => $referralLink,
            'left_referral_code' => $user->left_referral_code,
            'right_referral_code' => $user->right_referral_code,
            'left_referral_link' => $leftLink,
            'right_referral_link' => $rightLink,
        ]);
    }

    private function calculateReferralLevelDynamic($user, $targets)
    {
        $activeReferrals = $user->referralRecords()
            ->whereHas('referredUser', function($query) {
                $query->where('status', 'active');
            })->count();

        $level = 0;
        foreach ($targets as $t) {
            if ($activeReferrals >= (int)$t->required_active) {
                $level = (int)$t->level;
            }
        }
        return $level;
    }

    // Compute signed difference: matched_volume = left - right, strong side by sign
    public static function computeBinaryMatch(float $leftVolume, float $rightVolume): array
    {
        $diff = $leftVolume - $rightVolume; // can be negative
        $strongSide = $diff > 0 ? 'left' : ($diff < 0 ? 'right' : 'equal');
        return [
            'matched_volume' => $diff,
            'strong_side' => $strongSide,
            'left_remaining' => $leftVolume,
            'right_remaining' => $rightVolume,
        ];
    }

    private function getNextLevelRequirements($currentLevel, $referralTargets)
    {
        $nextLevel = $currentLevel + 1;
        
        foreach ($referralTargets as $target) {
            if ($target->level == $nextLevel) {
                return $target;
            }
        }
        
        return null;
    }

    private function buildReferralTree($user, $level = 0, $maxLevel = 3)
    {
        if ($level >= $maxLevel) {
            return null;
        }

        $referrals = $user->referralRecords()
            ->with('referredUser')
            ->get();

        $tree = [];
        foreach ($referrals as $referral) {
            $referredUser = $referral->referredUser;
            $tree[] = [
                'user' => $referredUser,
                'level' => $level + 1,
                'joined_at' => $referral->created_at,
                'status' => $referredUser->status,
                'children' => $this->buildReferralTree($referredUser, $level + 1, $maxLevel)
            ];
        }

        return $tree;
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(substr(md5(uniqid()), 0, 8));
        } while (
            User::where('referral_code', $code)->exists()
            || User::where('left_referral_code', $code)->exists()
            || User::where('right_referral_code', $code)->exists()
        );
        return $code;
    }

    private function generateUniqueSideCode(string $prefix = ''): string
    {
        do {
            $core = strtoupper(substr(md5(uniqid()), 0, 6));
            $code = ($prefix ? $prefix : '') . $core;
        } while (
            User::where('referral_code', $code)->exists()
            || User::where('left_referral_code', $code)->exists()
            || User::where('right_referral_code', $code)->exists()
        );
        return $code;
    }
}
