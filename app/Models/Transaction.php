<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'trx_id',
        'user_id',
        'type',
        'amount',
        'fee',
        'net_amount',
        'currency',
        'description',
        'status',
        'reference_type',
        'reference_id',
        'wallet_type',
        'balance_before',
        'balance_after',
        'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array'
    ];

    /**
     * Get the user that owns the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the reference model (investment, deposit, withdrawal, etc.)
     */
    public function reference()
    {
        return $this->morphTo();
    }

    /**
     * Scope for transactions by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for transactions by status
     */
    public function scopeOfStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for transactions by wallet type
     */
    public function scopeOfWalletType($query, $walletType)
    {
        return $query->where('wallet_type', $walletType);
    }

    /**
     * Generate a unique transaction ID
     */
    public static function generateTrxId(): string
    {
        return 'TXN-' . time() . '-' . rand(1000, 9999);
    }

    /**
     * Calculate net amount (amount - fee)
     */
    public function calculateNetAmount(): float
    {
        return $this->amount - $this->fee;
    }

    /**
     * Boot method to automatically calculate net_amount
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (!isset($transaction->net_amount)) {
                $transaction->net_amount = $transaction->amount - ($transaction->fee ?? 0);
            }
        });

        static::updating(function ($transaction) {
            if ($transaction->isDirty(['amount', 'fee'])) {
                $transaction->net_amount = $transaction->amount - ($transaction->fee ?? 0);
            }
        });
    }
}
