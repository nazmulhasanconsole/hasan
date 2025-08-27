<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralRanking extends Model
{
    protected $fillable = [
        'name',
        'level',
        'required_active_referrals',
        'required_volume',
        'bonus_type', // fixed, percentage
        'bonus_value',
        'status', // active, inactive
    ];

    protected $casts = [
        'required_volume' => 'decimal:8',
        'bonus_value' => 'decimal:2',
    ];
}


