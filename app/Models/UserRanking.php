<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRanking extends Model
{
    protected $table = 'user_rankings';

    protected $fillable = [
        'name',
        'badge',
        'level',
        'min_profit_required',
        'left_volume_required',
        'right_volume_required',
        'bonus_amount',
        'bonus_type',
        'bonus_mode',
        'salary_months',
        // New explicit fields for clarity
        'salary_amount',
        'salary_duration_months',
        'fixed_amount',
        'profit_share_percentage',
        'description',
        'status',
    ];

    protected $casts = [
        'bonus_amount' => 'decimal:8',
        'salary_amount' => 'decimal:8',
        'fixed_amount' => 'decimal:8',
        'profit_share_percentage' => 'decimal:8',
        'min_profit_required' => 'decimal:8',
        'left_volume_required' => 'decimal:8',
        'right_volume_required' => 'decimal:8',
        'level' => 'integer',
        'salary_months' => 'integer',
        'salary_duration_months' => 'integer',
    ];
}
