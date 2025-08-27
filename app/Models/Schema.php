<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Schema extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'min_amount',
        'max_amount',
        'daily_profit_rate',
        'duration_days',
        'capital_return',
        'profit_withdrawal',
        'return_type',
        'return_amount',
        'return_interval',
        'total_return_percentage',
        'capital_back',
        'status',
        'featured',
        'schedule',
        'image',
        'duration_hours',
        'terms_conditions',
        'risk_level',
        'category',
        'closed_weekdays',
    ];

    protected $casts = [
        'min_amount' => 'decimal:8',
        'max_amount' => 'decimal:8',
        'daily_profit_rate' => 'decimal:4',
        'duration_days' => 'integer',
        'capital_return' => 'boolean',
        'profit_withdrawal' => 'boolean',
        'return_amount' => 'decimal:8',
        'total_return_percentage' => 'integer',
        'capital_back' => 'boolean',
        'featured' => 'boolean',
        'schedule' => 'array',
        'duration_hours' => 'integer',
        'risk_level' => 'string',
        'category' => 'string',
        'closed_weekdays' => 'array',
    ];

    /**
     * Get the investments for this schema.
     */
    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    /**
     * Get the active investments for this schema.
     */
    public function activeInvestments(): HasMany
    {
        return $this->hasMany(Investment::class)->where('status', 'active');
    }

    /**
     * Get the completed investments for this schema.
     */
    public function completedInvestments(): HasMany
    {
        return $this->hasMany(Investment::class)->where('status', 'completed');
    }

    /**
     * Get the pending investments for this schema.
     */
    public function pendingInvestments(): HasMany
    {
        return $this->hasMany(Investment::class)->where('status', 'pending');
    }

    /**
     * Get the cancelled investments for this schema.
     */
    public function cancelledInvestments(): HasMany
    {
        return $this->hasMany(Investment::class)->where('status', 'cancelled');
    }

    /**
     * Get total active investments count.
     */
    public function getActiveInvestmentsCountAttribute(): int
    {
        return $this->investments()->where('status', 'active')->count();
    }

    /**
     * Get total completed investments count.
     */
    public function getCompletedInvestmentsCountAttribute(): int
    {
        return $this->investments()->where('status', 'completed')->count();
    }

    /**
     * Get total investments amount.
     */
    public function getTotalInvestmentsAmountAttribute(): float
    {
        return $this->investments()->sum('amount');
    }

    /**
     * Get active investments amount.
     */
    public function getActiveInvestmentsAmountAttribute(): float
    {
        return $this->investments()->where('status', 'active')->sum('amount');
    }

    /**
     * Get completion rate percentage.
     */
    public function getCompletionRateAttribute(): float
    {
        $total = $this->investments()->count();
        if ($total === 0) return 0;
        
        $completed = $this->investments()->where('status', 'completed')->count();
        return round(($completed / $total) * 100, 2);
    }

    /**
     * Check if schema is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if schema is featured.
     */
    public function isFeatured(): bool
    {
        return $this->featured;
    }

    /**
     * Check if schema is in maintenance.
     */
    public function isMaintenance(): bool
    {
        return $this->status === 'maintenance';
    }

    /**
     * Get active schemas.
     */
    public static function getActive(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('status', 'active')->orderBy('sort_order')->get();
    }

    /**
     * Get featured schemas.
     */
    public static function getFeatured(): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('status', 'active')
            ->where('featured', true)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Validate investment amount.
     */
    public function validateAmount(float $amount): bool
    {
        return $amount >= $this->min_amount && $amount <= $this->max_amount;
    }

    /**
     * Calculate profit for given amount.
     */
    public function calculateProfit(float $amount): float
    {
        if ($this->return_type === 'percentage') {
            return ($amount * $this->return_amount) / 100;
        }
        return $this->return_amount;
    }

    /**
     * Get next profit time based on interval.
     */
    public function getNextProfitTime(): \Carbon\Carbon
    {
        $now = now();
        
        switch ($this->return_interval) {
            case 'hourly':
                return $now->addHour();
            case 'daily':
                return $now->addDay();
            case 'weekly':
                return $now->addWeek();
            case 'monthly':
                return $now->addMonth();
            default:
                return $now->addHour();
        }
    }

    /**
     * Get total return amount for given investment.
     */
    public function getTotalReturnAmount(float $amount): float
    {
        return ($amount * $this->total_return_percentage) / 100;
    }
}
