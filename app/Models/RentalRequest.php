<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class RentalRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'user_id',
        'start_datetime',
        'end_datetime',
        'estimated_distance',
        'distance_unit',
        'estimated_fare',
        'total_fare',
        'actual_distance',
        'status',
        'payment_method_id',
        'payment_status',
        'user_notes',
        'provider_notes',
        'completed_at',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'completed_at' => 'datetime',
        'estimated_distance' => 'decimal:2',
        'estimated_fare' => 'decimal:2',
        'total_fare' => 'decimal:2',
        'actual_distance' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the vehicle for this rental request.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(VehicleListing::class, 'vehicle_id');
    }

    /**
     * Get the user who made the request.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the payment method.
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the payment transaction.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class, 'id', 'rental_request_id');
    }

    /**
     * Check if request is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request is accepted.
     */
    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    /**
     * Check if request is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Accept the request.
     */
    public function accept(): void
    {
        $this->update(['status' => 'accepted']);
    }

    /**
     * Reject the request.
     */
    public function reject(): void
    {
        $this->update(['status' => 'rejected']);
    }

    /**
     * Complete the request.
     */
    public function complete(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    /**
     * Calculate rental duration in hours.
     */
    public function getDurationInHours(): float
    {
        return $this->start_datetime->diffInHours($this->end_datetime);
    }

    /**
     * Calculate final fare.
     */
    public function calculateFinalFare(): float
    {
        if (!$this->vehicle || !$this->vehicle->pricing) {
            return 0;
        }

        $hours = $this->getDurationInHours();
        $distance = $this->actual_distance ?? $this->estimated_distance;

        return $this->vehicle->pricing->calculateFare($hours, $distance, $this->distance_unit);
    }
}
