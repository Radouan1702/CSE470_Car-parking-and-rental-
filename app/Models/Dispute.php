<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'provider_id',
        'parking_request_id',
        'title',
        'description',
        'category',
        'status',
        'amount_claimed',
        'admin_notes',
        'resolved_by_admin_id',
        'resolution_type',
        'resolution_amount',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who raised the dispute.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the provider involved in the dispute.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get the admin who resolved the dispute.
     */
    public function resolvedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by_admin_id');
    }

    /**
     * Check if dispute is open.
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Check if dispute is resolved.
     */
    public function isResolved(): bool
    {
        return $this->status === 'resolved';
    }

    /**
     * Resolve dispute with refund.
     */
    public function resolveWithRefund(float $amount, ?int $adminId = null, ?string $notes = null): void
    {
        $this->update([
            'status' => 'resolved',
            'resolution_type' => 'refund',
            'resolution_amount' => $amount,
            'admin_notes' => $notes,
            'resolved_by_admin_id' => $adminId,
            'resolved_at' => now(),
        ]);
    }

    /**
     * Resolve dispute with compensation.
     */
    public function resolveWithCompensation(float $amount, ?int $adminId = null, ?string $notes = null): void
    {
        $this->update([
            'status' => 'resolved',
            'resolution_type' => 'compensation',
            'resolution_amount' => $amount,
            'admin_notes' => $notes,
            'resolved_by_admin_id' => $adminId,
            'resolved_at' => now(),
        ]);
    }

    /**
     * Resolve with no action.
     */
    public function resolveWithNoAction(?int $adminId = null, ?string $notes = null): void
    {
        $this->update([
            'status' => 'resolved',
            'resolution_type' => 'no_action',
            'admin_notes' => $notes,
            'resolved_by_admin_id' => $adminId,
            'resolved_at' => now(),
        ]);
    }

    /**
     * Mark as under review.
     */
    public function markUnderReview(): void
    {
        $this->update(['status' => 'under_review']);
    }
}
