<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payout extends Model
{
    use HasFactory;

    protected $fillable = [
        'payout_id', 'provider_id', 'user_id', 'amount', 'currency',
        'status', 'status_reason', 'payout_method',
        'bank_name', 'account_number', 'account_holder',
        'routing_number', 'period_start', 'period_end',
        'gateway', 'gateway_payout_id',
        'requested_at', 'approved_at', 'processed_at', 'completed_at',
        'notes', 'metadata'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
        'period_start' => 'datetime',
        'period_end' => 'datetime',
    ];

    // Relationships
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Methods
    public function approve(string $reason = null): void
    {
        $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'status_reason' => $reason
        ]);
    }

    public function process(): void
    {
        $this->update([
            'status' => 'processing',
            'processed_at' => now()
        ]);
    }

    public function complete(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }

    public function fail(string $reason): void
    {
        $this->update([
            'status' => 'failed',
            'status_reason' => $reason
        ]);
    }

    public function cancel(string $reason): void
    {
        $this->update([
            'status' => 'cancelled',
            'status_reason' => $reason
        ]);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'info',
            'processing' => 'primary',
            'completed' => 'success',
            'failed' => 'danger',
            'cancelled' => 'secondary',
            default => 'secondary'
        };
    }
}
