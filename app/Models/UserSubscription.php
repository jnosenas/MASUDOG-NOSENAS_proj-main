<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserSubscription extends Model
{
    protected $table = 'user_subscriptions';

    protected $fillable = [
        'user_id',
        'plan_id',
        'start_date',
        'end_date',
        'status',
        'payment_proof',
        'payment_status',
        'payment_approval_status',
        'payment_method',
        'transaction_reference',
        'admin_notes',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * Get the subscription status display name
     */
    public function getStatusDisplayAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending',
            'active' => 'Active',
            'cancelled' => 'Cancelled',
            'expired' => 'Expired',
            default => 'Unknown'
        };
    }

    /**
     * Get the payment status display name
     */
    public function getPaymentStatusDisplayAttribute(): string
    {
        return match($this->payment_status) {
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => 'Unknown'
        };
    }

    /**
     * Check if subscription is pending approval
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if subscription is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active' &&
               $this->payment_status === 'approved' &&
               ($this->end_date === null || $this->end_date->isFuture());
    }

    /**
     * Check if subscription is expired
     */
    public function isExpired(): bool
    {
        return $this->end_date !== null && $this->end_date->isPast();
    }

    /**
     * Check if payment is pending approval
     */
    public function paymentIsPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    /**
     * Check if payment is approved
     */
    public function paymentIsApproved(): bool
    {
        return $this->payment_status === 'approved';
    }

    /**
     * Check if payment is rejected
     */
    public function paymentIsRejected(): bool
    {
        return $this->payment_status === 'rejected';
    }

    /**
     * Get the user who owns this subscription
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subscription plan
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    /**
     * Get all payments for this subscription
     */
    public function payments(): HasMany
    {
        return $this->hasMany(PaymentTransaction::class, 'subscription_id');
    }

    /**
     * Get the latest payment transaction
     */
    public function latestPayment(): HasMany
    {
        return $this->payments()->latest();
    }

    /**
     * Get the admin who approved/rejected this subscription
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope to get only pending subscriptions
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get only active subscriptions
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where('payment_status', 'approved')
                    ->where(function ($q) {
                        $q->whereNull('end_date')
                          ->orWhere('end_date', '>', now());
                    });
    }

    /**
     * Scope to get only expired subscriptions
     */
    public function scopeExpired($query)
    {
        return $query->where('end_date', '<', now());
    }

    /**
     * Scope to get subscriptions with pending payments
     */
    public function scopeWithPendingPayments($query)
    {
        return $query->where('payment_status', 'pending');
    }

    /**
     * Approve this subscription
     */
    public function approve(User $approver): bool
    {
        return $this->update([
            'status' => 'active',
            'payment_status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'admin_notes' => null,
        ]);
    }

    /**
     * Reject this subscription
     */
    public function reject(User $approver, string $reason): bool
    {
        return $this->update([
            'status' => 'cancelled',
            'payment_status' => 'rejected',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'admin_notes' => $reason,
        ]);
    }

    /**
     * Get subscription progress percentage (for progress bars)
     */
    public function getProgressPercentageAttribute(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }

        $totalDuration = $this->start_date->diffInDays($this->end_date);
        $daysUsed = $this->start_date->diffInDays(now());
        
        return min(100, max(0, ($daysUsed / $totalDuration) * 100));
    }

    /**
     * Get remaining days in subscription
     */
    public function getDaysRemainingAttribute(): int
    {
        if (!$this->end_date) {
            return 0;
        }

        return max(0, now()->diffInDays($this->end_date));
    }
}
