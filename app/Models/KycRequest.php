<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KycRequest extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'status',
        'full_name',
        'date_of_birth',
        'nationality',
        'id_type',
        'id_number',
        'id_front_image',
        'id_back_image',
        'selfie_image',
        'proof_of_address',
        'admin_notes',
        'rejection_reason',
        'submitted_at',
        'reviewed_at',
        'reviewed_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user that owns the KYC request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the admin who reviewed the KYC request.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Scope a query to only include pending requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected requests.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Check if the KYC request is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if the KYC request is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if the KYC request is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Mark the KYC request as approved.
     */
    public function approve(string $adminNotes = null, int $reviewedBy = null): void
    {
        $this->update([
            'status' => 'approved',
            'admin_notes' => $adminNotes,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewedBy,
        ]);
    }

    /**
     * Mark the KYC request as rejected.
     */
    public function reject(string $rejectionReason, string $adminNotes = null, int $reviewedBy = null): void
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $rejectionReason,
            'admin_notes' => $adminNotes,
            'reviewed_at' => now(),
            'reviewed_by' => $reviewedBy,
        ]);
    }
}
