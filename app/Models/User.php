<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'phone',
        'country',
        'city',
        'address',
        'profile_image',
        'password',
        'main_wallet',
        'profit_wallet',
        'referral_wallet',
        'left_volume',
        'right_volume',
        'referral_code',
        'left_referral_code',
        'right_referral_code',
        'referred_by',
        'kyc_status',
        'two_factor_enabled',
        'two_factor_secret',
        'status',
        'is_admin',
        'is_staff',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'main_wallet' => 'decimal:8',
            'profit_wallet' => 'decimal:8',
            'referral_wallet' => 'decimal:8',
            'left_volume' => 'decimal:8',
            'right_volume' => 'decimal:8',
        ];
    }

    /**
     * Get the user who referred this user.
     */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * Get the users referred by this user (via users table).
     */
    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    /**
     * Get the referral records where this user is the referrer.
     */
    public function referralRecords(): HasMany
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    /**
     * Get the referral record where this user was referred.
     */
    public function referralRecord(): HasOne
    {
        return $this->hasOne(Referral::class, 'referred_id');
    }

    /**
     * Get the user's investments.
     */
    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    /**
     * Get the user's transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the user's referral bonus transactions.
     */
    public function referralBonuses(): HasMany
    {
        return $this->hasMany(Transaction::class)->where('type', 'referral');
    }

    /**
     * Get the user's deposits.
     */
    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    /**
     * Get the user's withdrawals.
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Get the user's KYC request.
     */
    public function kycRequest(): HasOne
    {
        return $this->hasOne(KycRequest::class);
    }

    /**
     * Get the user's KYC requests (alias for compatibility).
     */
    public function kycRequests(): HasMany
    {
        return $this->hasMany(KycRequest::class);
    }

    /**
     * Get the user's support tickets.
     */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /**
     * Get the user's notifications.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get the user's wallet transfers.
     */
    public function walletTransfers(): HasMany
    {
        return $this->hasMany(WalletTransfer::class);
    }

    /**
     * Get the user's profits.
     */
    public function profits(): HasMany
    {
        return $this->hasMany(UserProfit::class);
    }

    /**
     * Get the user's staff role.
     */
    public function staffRole(): HasOne
    {
        return $this->hasOne(Staff::class);
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    /**
     * Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->is_staff;
    }

    /**
     * Check if user has completed KYC.
     */
    public function hasCompletedKyc(): bool
    {
        return $this->kyc_status === 'approved';
    }

    /**
     * Check if user is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Get total balance across all wallets.
     */
    public function getTotalBalanceAttribute(): float
    {
        return $this->main_wallet + $this->profit_wallet + $this->referral_wallet;
    }

    /**
     * Generate unique referral code.
     */
    public static function generateReferralCode(): string
    {
        do {
            $code = strtoupper(substr(md5(uniqid()), 0, 8));
        } while (static::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Add balance to main wallet.
     */
    public function addToMainWallet(float $amount): void
    {
        $this->increment('main_wallet', $amount);
    }

    /**
     * Add balance to profit wallet.
     */
    public function addToProfitWallet(float $amount): void
    {
        $this->increment('profit_wallet', $amount);
    }

    /**
     * Add balance to referral wallet.
     */
    public function addToReferralWallet(float $amount): void
    {
        $this->increment('referral_wallet', $amount);
    }

    /**
     * Deduct balance from main wallet.
     */
    public function deductFromMainWallet(float $amount): bool
    {
        if ($this->main_wallet >= $amount) {
            $this->decrement('main_wallet', $amount);
            return true;
        }
        return false;
    }

    /**
     * Deduct balance from profit wallet.
     */
    public function deductFromProfitWallet(float $amount): bool
    {
        if ($this->profit_wallet >= $amount) {
            $this->decrement('profit_wallet', $amount);
            return true;
        }
        return false;
    }

    /**
     * Deduct balance from referral wallet.
     */
    public function deductFromReferralWallet(float $amount): bool
    {
        if ($this->referral_wallet >= $amount) {
            $this->decrement('referral_wallet', $amount);
            return true;
        }
        return false;
    }
}
