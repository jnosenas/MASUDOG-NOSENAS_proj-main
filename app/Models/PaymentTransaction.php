<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

    class PaymentTransaction extends Model
    {
        protected $table = 'payment_transactions';

        protected $fillable = [
            'user_id',
            'subscription_id',
            'transaction_reference',
            'payment_method',
        'amount',
        'currency',
        'status',
        'approval_status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'payment_details',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the approval status display name
     */
    public function getApprovalStatusDisplayAttribute(): string
    {
        return match($this->approval_status) {
            'pending' => 'Pending Approval',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => 'Unknown'
        };
    }

    /**
     * Check if transaction is pending approval
     */
    public function isPending(): bool
    {
        return $this->approval_status === 'pending';
    }

    /**
     * Check if transaction is approved
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Check if transaction is rejected
     */
    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    /**
     * Get the user who made this transaction
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subscription this transaction belongs to
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(UserSubscription::class, 'subscription_id');
    }

    /**
     * Get the admin who approved/rejected this transaction
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope to get only pending transactions
     */
    public function scopePending($query)
    {
        return $query->where('approval_status', 'pending');
    }

    /**
     * Scope to get only approved transactions
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    /**
     * Scope to get only rejected transactions
     */
    public function scopeRejected($query)
    {
        return $query->where('approval_status', 'rejected');
    }

    /**
     * Approve this transaction
     */
    public function approve(User $approver): bool
    {
        return $this->update([
            'approval_status' => 'approved',
            'status' => 'completed',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    /**
     * Reject this transaction
     */
    public function reject(User $approver, string $reason): bool
    {
        return $this->update([
            'approval_status' => 'rejected',
            'status' => 'failed',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }
}
