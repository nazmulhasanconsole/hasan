<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommissionScheme extends Model
{
    protected $fillable = [
        'type', // deposit, investment
        'name',
        'level',
        'mode', // fixed, percentage
        'value',
        'status', // active, inactive
    ];

    protected $casts = [
        'value' => 'decimal:2',
    ];
}


