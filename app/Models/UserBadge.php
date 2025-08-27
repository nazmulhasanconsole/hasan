<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBadge extends Model
{
    protected $table = 'user_badges';

    protected $fillable = [
        'user_id',
        'badge_type',
        'badge_name',
        'description',
        'icon',
        'points_reward',
        'bonus_percentage',
    ];

    protected $casts = [
        'points_reward' => 'integer',
        'bonus_percentage' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
