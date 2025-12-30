<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VehicleListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'title',
        'description',
        'vehicle_type',
        'brand',
        'model',
        'year',
        'color',
        'license_plate',
        'capacity',
        'features',
        'pickup_location',
        'pickup_latitude',
        'pickup_longitude',
        'photos',
        'status',
    ];

    protected $casts = [
        'photos' => 'array',
        'year' => 'integer',
        'capacity' => 'integer',
        'pickup_latitude' => 'decimal:8',
        'pickup_longitude' => 'decimal:8',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the provider that owns the vehicle.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get the pricing for the vehicle.
     */
    public function pricing(): HasOne
    {
        return $this->hasOne(VehiclePricing::class, 'vehicle_id');
    }

    /**
     * Get the availability slots for the vehicle.
     */
    public function availability(): HasMany
    {
        return $this->hasMany(VehicleAvailability::class, 'vehicle_id');
    }

    /**
     * Get the rental requests for the vehicle.
     */
    public function rentalRequests(): HasMany
    {
        return $this->hasMany(RentalRequest::class, 'vehicle_id');
    }

    /**
     * Get the ratings for the vehicle.
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class, 'ratable_id')->where('ratable_type', self::class);
    }

    /**
     * Check if the vehicle is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if the vehicle is available.
     */
    public function isAvailable(): bool
    {
        return $this->status === 'active' && $this->status !== 'rented';
    }

    /**
     * Calculate estimated fare.
     */
    public function calculateEstimatedFare(float $hours, float $distance): float
    {
        if (!$this->pricing) {
            return 0;
        }

        $fare = $this->pricing->base_fee;
        $fare += $this->pricing->hourly_rate * $hours;
        $fare += $this->pricing->per_km_rate * $distance;

        return round($fare, 2);
    }

    /**
     * Get average rating.
     */
    public function averageRating(): float
    {
        return round($this->ratings()->avg('rating') ?? 0, 1);
    }

    /**
     * Get first photo URL.
     */
    public function getFirstPhotoUrl(): ?string
    {
        if (empty($this->photos)) {
            return asset('carbook/images/car-placeholder.jpg');
        }

        return asset('storage/' . $this->photos[0]);
    }
}
