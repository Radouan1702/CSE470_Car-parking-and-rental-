<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParkingListing extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'provider_id',
        'title',
        'description',
        'full_address',
        'photo_path',
        'status',
        'approval_status',
        'approval_notes',
        'complaint_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the provider that owns the parking listing.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get the pricing rules for the parking listing.
     */
    public function pricing(): HasMany
    {
        return $this->hasMany(ParkingPricing::class, 'parking_id');
    }

    /**
     * Get the availability slots for the parking listing.
     */
    public function availability(): HasMany
    {
        return $this->hasMany(ParkingAvailability::class, 'parking_id');
    }

    /**
     * Get the requests for the parking listing.
     */
    public function requests(): HasMany
    {
        return $this->hasMany(ParkingRequest::class, 'parking_id');
    }

    /**
     * Get disputes related to this listing.
     */
    public function disputes(): HasMany
    {
        return $this->hasMany(Dispute::class, 'parking_request_id');
    }

    /**
     * Check if the parking is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if approved.
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Approve the listing.
     */
    public function approve(?string $notes = null): void
    {
        $this->update([
            'approval_status' => 'approved',
            'approval_notes' => $notes,
        ]);
    }

    /**
     * Reject the listing.
     */
    public function reject(string $notes): void
    {
        $this->update([
            'approval_status' => 'rejected',
            'approval_notes' => $notes,
        ]);
    }

    /**
     * Increment complaint count.
     */
    public function incrementComplaintCount(): void
    {
        $this->increment('complaint_count');
    }

    /**
     * Get price for a specific car type.
     */
    public function getPriceForCarType(string $carType): ?float
    {
        $pricing = $this->pricing()->where('car_type', $carType)->first();
        return $pricing ? $pricing->hourly_rate : null;
    }

    /**
     * Check if parking is available for given date and time range.
     */
    public function isAvailableAt(\DateTime $startTime, \DateTime $endTime): bool
    {
        $date = $startTime->format('Y-m-d');
        $start = $startTime->format('H:i:s');
        $end = $endTime->format('H:i:s');

        return $this->availability()
            ->where('date', $date)
            ->where('start_time', '<=', $start)
            ->where('end_time', '>=', $end)
            ->where('is_available', true)
            ->exists();
    }
}
