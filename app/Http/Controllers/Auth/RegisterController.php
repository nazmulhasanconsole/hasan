<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Referral;
use App\Models\SiteSetting;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Middleware is applied in routes, not in controller constructor
    }

    /**
     * Show the application registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm(Request $request)
    {
        // Pass referral hints to the view (optional, view may ignore if not used)
        return view('auth.register', [
            'ref' => $request->query('ref'),
            'side' => $request->query('side')
        ]);
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // Accept generic code and side; we'll resolve to referral_code or left/right codes in create()
            'referral_code' => ['nullable', 'string'],
            'ref' => ['nullable', 'string'],
            'side' => ['nullable', 'in:left,right'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'city' => $data['city'] ?? null,
            'address' => $data['address'] ?? null,
            'password' => Hash::make($data['password']),
            'referral_code' => $this->generateReferralCode(),
            // Generate left/right referral codes for binary links
            'left_referral_code' => $this->generateSideReferralCode('L'),
            'right_referral_code' => $this->generateSideReferralCode('R'),
        ]);

        // Handle referral if provided (supports ?ref= and side, including left/right codes)
        $refCode = $data['referral_code'] ?? $data['ref'] ?? request('ref');
        $sideHint = $data['side'] ?? request('side');
        if (!empty($refCode)) {
            $referrer = User::where('referral_code', $refCode)
                ->orWhere('left_referral_code', $refCode)
                ->orWhere('right_referral_code', $refCode)
                ->first();
            if ($referrer) {
                // Determine side
                $side = $sideHint;
                if (!$side) {
                    if ($referrer->left_referral_code === $refCode) {
                        $side = 'left';
                    } elseif ($referrer->right_referral_code === $refCode) {
                        $side = 'right';
                    } else {
                        // Auto-place on weaker side
                        $side = ((float) $referrer->left_volume <= (float) $referrer->right_volume) ? 'left' : 'right';
                    }
                }

                DB::transaction(function () use ($user, $referrer, $side) {
                    // Link on user and create referral record
                    $user->update(['referred_by' => $referrer->id]);
                    $refRecord = Referral::create([
                        'referrer_id' => $referrer->id,
                        'referred_id' => $user->id,
                        'status' => 'active',
                        'level' => 1,
                        'side' => $side,
                        'activated_at' => now(),
                        'total_earned' => 0,
                    ]);

                    // Signup bonus payout from settings
                    $signupBonus = (float) (SiteSetting::where('key', 'referral.signup_bonus')->value('value') ?? 0);
                    if ($signupBonus > 0) {
                        Transaction::create([
                            'trx_id' => 'TRX' . strtoupper(dechex(time())) . rand(100, 999),
                            'user_id' => $referrer->id,
                            'type' => 'referral_bonus',
                            'amount' => $signupBonus,
                            'net_amount' => $signupBonus,
                            'description' => 'Signup referral bonus for user #' . $user->id,
                            'status' => 'completed',
                            'reference' => 'REF' . time() . rand(1000, 9999),
                            'metadata' => json_encode([
                                'referred_user_id' => $user->id,
                                'bonus_type' => 'signup',
                                'referral_id' => $refRecord->id,
                                'side' => $side,
                            ])
                        ]);
                        $referrer->increment('referral_wallet', $signupBonus);
                        // Track on referral record
                        $refRecord->increment('total_earned', $signupBonus);
                    }
                });
            }
        }

        return $user;
    }

    /**
     * Generate a unique referral code for the user.
     *
     * @return string
     */
    protected function generateReferralCode()
    {
        do {
            $code = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Generate a unique side-specific referral code.
     */
    protected function generateSideReferralCode(string $prefix = ''): string
    {
        do {
            $core = strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 6));
            $code = ($prefix ? $prefix : '') . $core;
        } while (
            User::where('referral_code', $code)->exists()
            || User::where('left_referral_code', $code)->exists()
            || User::where('right_referral_code', $code)->exists()
        );

        return $code;
    }
}
