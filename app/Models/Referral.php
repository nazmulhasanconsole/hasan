<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'referrer_id',
        'referred_id',
        'status',
        'total_earned',
        'level',
        'activated_at',
        'side',
    ];

    protected $casts = [
        'total_earned' => 'decimal:8',
        'activated_at' => 'datetime',
    ];

    /**
     * Get the user who made the referral.
     */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    /**
     * Get the user who was referred.
     */
    public function referredUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_id');
    }
}
