<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankingApprovalRequest extends Model
{
    protected $fillable = [
        'user_id',
        'target_level',
        'target_name',
        'snapshot',
        'status',
        'admin_note',
        'approved_at',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


