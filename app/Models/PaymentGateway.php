<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentGateway extends Model
{
    protected $fillable = [
        'name',
        'code',
        'type',
        'supported_currencies',
        'min_amount',
        'max_amount',
        'fee_percentage',
        'fee_fixed',
        'config',
        'status',
        'description',
        'logo',
        'is_active'
    ];

    protected $casts = [
        'supported_currencies' => 'array',
        'min_amount' => 'decimal:8',
        'max_amount' => 'decimal:8',
        'fee_percentage' => 'decimal:2',
        'fee_fixed' => 'decimal:8',
        'config' => 'array',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
        'status' => 'active',
    ];

    // Relationships
    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class, 'payment_method', 'code');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class, 'payment_method', 'code');
    }

    // Accessors
    public function getIsActiveAttribute($value): bool
    {
        return (bool) $value;
    }

    public function getStatusAttribute($value): string
    {
        return $value ?? 'active';
    }

    public function getFeeTypeAttribute(): string
    {
        if ($this->fee_percentage > 0 && $this->fee_fixed > 0) {
            return 'both';
        } elseif ($this->fee_percentage > 0) {
            return 'percentage';
        } elseif ($this->fee_fixed > 0) {
            return 'fixed';
        }
        return 'none';
    }

    public function getFeeAttribute(): float
    {
        if ($this->fee_type === 'percentage') {
            return $this->fee_percentage;
        } elseif ($this->fee_type === 'fixed') {
            return $this->fee_fixed;
        }
        return 0;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
