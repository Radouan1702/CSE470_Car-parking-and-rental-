<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id', 'user_id', 'provider_id', 'booking_id',
        'type', 'amount', 'platform_fee', 'provider_amount', 'tax',
        'currency', 'payment_method_id', 'payment_gateway',
        'gateway_transaction_id', 'status', 'failure_reason',
        'description', 'metadata', 'completed_at', 'refunded_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'provider_amount' => 'decimal:2',
        'tax' => 'decimal:2',
        'metadata' => 'array',
        'completed_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // Methods
    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now()
        ]);
    }

    public function markAsFailed(string $reason): void
    {
        $this->update([
            'status' => 'failed',
            'failure_reason' => $reason
        ]);
    }

    public function processRefund(float $amount = null): void
    {
        $amount = $amount ?? $this->amount;

        $this->update([
            'status' => 'refunded',
            'refunded_at' => now()
        ]);

        // Create refund transaction
        Transaction::create([
            'transaction_id' => 'REFUND-' . $this->transaction_id,
            'user_id' => $this->user_id,
            'provider_id' => $this->provider_id,
            'booking_id' => $this->booking_id,
            'type' => 'refund',
            'amount' => $amount,
            'provider_amount' => 0,
            'status' => 'completed',
            'completed_at' => now(),
            'description' => "Refund for transaction {$this->transaction_id}"
        ]);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isFailed(): bool
    {
        return $this->status === 'failed';
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'processing' => 'info',
            'completed' => 'success',
            'failed' => 'danger',
            'refunded' => 'secondary',
            'cancelled' => 'dark',
            default => 'secondary'
        };
    }
}
