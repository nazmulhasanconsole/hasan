<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Investment extends Model
{
    use HasFactory;

    protected $fillable = [
        'trx_id',
        'user_id',
        'schema_id',
        'amount',
        'profit_earned',
        'total_profit',
        'status',
        'started_at',
        'next_profit_at',
        'completed_at',
        'capital_returned',
        'profit_count',
        'closed_weekdays',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'profit_earned' => 'decimal:8',
        'total_profit' => 'decimal:8',
        'started_at' => 'datetime',
        'next_profit_at' => 'datetime',
        'completed_at' => 'datetime',
        'capital_returned' => 'boolean',
        'profit_count' => 'integer',
        'closed_weekdays' => 'array',
    ];

    /**
     * Get the user who made this investment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the schema for this investment.
     */
    public function schema(): BelongsTo
    {
        return $this->belongsTo(Schema::class);
    }

    /**
     * Get the profits for this investment.
     */
    public function profits(): HasMany
    {
        return $this->hasMany(UserProfit::class);
    }

    /**
     * Get the transactions for this investment.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'reference_id')
            ->where('reference_type', 'Investment');
    }

    /**
     * Get total transactions amount.
     */
    public function getTotalTransactionsAmountAttribute(): float
    {
        return $this->transactions()->sum('amount');
    }

    /**
     * Get total transactions count.
     */
    public function getTotalTransactionsCountAttribute(): int
    {
        return $this->transactions()->count();
    }

    /**
     * Get total profits count.
     */
    public function getTotalProfitsCountAttribute(): int
    {
        return $this->profits()->count();
    }

    /**
     * Get total profits amount.
     */
    public function getTotalProfitsAmountAttribute(): float
    {
        return $this->profits()->sum('amount');
    }

    /**
     * Calculate total return percentage.
     */
    public function getTotalReturnPercentageAttribute(): float
    {
        if ($this->amount <= 0) return 0;
        return (($this->total_profit + $this->amount) / $this->amount - 1) * 100;
    }

    /**
     * Calculate remaining time until completion.
     */
    public function getRemainingTimeAttribute(): ?string
    {
        if (!$this->started_at || !$this->schema) return null;
        
        $duration = $this->schema->duration_days ?? 0;
        if ($duration <= 0) return null;
        
        $endDate = $this->started_at->addDays($duration);
        $remaining = now()->diff($endDate);
        
        if ($remaining->invert) return 'Completed';
        
        return $remaining->days . ' days, ' . $remaining->h . ' hours';
    }

    /**
     * Check if investment is overdue.
     */
    public function isOverdue(): bool
    {
        if (!$this->started_at || !$this->schema) return false;
        
        $duration = $this->schema->duration_days ?? 0;
        if ($duration <= 0) return false;
        
        $endDate = $this->started_at->addDays($duration);
        return now()->isAfter($endDate);
    }

    /**
     * Get investment progress percentage.
     */
    public function getProgressPercentageAttribute(): float
    {
        if (!$this->started_at || !$this->schema) return 0;
        
        $duration = $this->schema->duration_days ?? 0;
        if ($duration <= 0) return 0;
        
        $elapsed = now()->diffInDays($this->started_at);
        $progress = min(100, ($elapsed / $duration) * 100);
        
        return round($progress, 2);
    }

    /**
     * Check if investment is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if investment is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if investment is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Check if investment is paused.
     */
    public function isPaused(): bool
    {
        return $this->status === 'paused';
    }

    /**
     * Check if it's time for next profit.
     */
    public function isTimeForProfit(): bool
    {
        return $this->next_profit_at && $this->next_profit_at->isPast();
    }

    /**
     * Check if capital has been returned.
     */
    public function hasCapitalReturned(): bool
    {
        return $this->capital_returned;
    }

    /**
     * Calculate next profit time.
     */
    public function calculateNextProfitTime(): Carbon
    {
        if (!$this->next_profit_at) {
            return $this->schema->getNextProfitTime();
        }

        $now = now();
        
        switch ($this->schema->return_interval) {
            case 'hourly':
                return $this->next_profit_at->addHour();
            case 'daily':
                return $this->next_profit_at->addDay();
            case 'weekly':
                return $this->next_profit_at->addWeek();
            case 'monthly':
                return $this->next_profit_at->addMonth();
            default:
                return $this->next_profit_at->addHour();
        }
    }

    /**
     * Calculate profit for this interval.
     */
    public function calculateIntervalProfit(): float
    {
        return $this->schema->calculateProfit($this->amount);
    }

    /**
     * Add profit to investment.
     */
    public function addProfit(float $amount): void
    {
        $this->increment('profit_earned', $amount);
        $this->increment('total_profit', $amount);
        $this->increment('profit_count');
        $this->next_profit_at = $this->calculateNextProfitTime();
        $this->save();
    }

    /**
     * Complete investment.
     */
    public function complete(): void
    {
        $this->status = 'completed';
        $this->completed_at = now();
        $this->save();
    }

    /**
     * Cancel investment.
     */
    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->save();
    }

    /**
     * Pause investment.
     */
    public function pause(): void
    {
        $this->status = 'paused';
        $this->save();
    }

    /**
     * Resume investment.
     */
    public function resume(): void
    {
        $this->status = 'active';
        $this->save();
    }

    /**
     * Return capital to user.
     */
    public function returnCapital(): void
    {
        if (!$this->capital_returned && $this->schema->capital_back) {
            $this->user->addToMainWallet($this->amount);
            $this->capital_returned = true;
            $this->save();
        }
    }

    /**
     * Generate unique transaction ID.
     */
    public static function generateTrxId(): string
    {
        do {
            $trxId = 'INV' . strtoupper(substr(md5(uniqid()), 0, 12));
        } while (static::where('trx_id', $trxId)->exists());

        return $trxId;
    }

    /**
     * Get active investments.
     */
    public static function getActive(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('status', 'active')->with(['user', 'schema'])->get();
    }

    /**
     * Get pending profit investments.
     */
    public static function getPendingProfit(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('status', 'active')
            ->where('next_profit_at', '<=', now())
            ->with(['user', 'schema'])
            ->get();
    }
}
