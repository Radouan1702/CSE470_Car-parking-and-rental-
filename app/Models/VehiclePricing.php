<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehiclePricing extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'base_fee',
        'hourly_rate',
        'per_km_rate',
        'per_mile_rate',
        'minimum_hours',
    ];

    protected $casts = [
        'base_fee' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'per_km_rate' => 'decimal:2',
        'per_mile_rate' => 'decimal:2',
        'minimum_hours' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the vehicle that owns the pricing.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(VehicleListing::class, 'vehicle_id');
    }

    /**
     * Calculate total fare.
     */
    public function calculateFare(float $hours, float $distance, string $unit = 'km'): float
    {
        $fare = $this->base_fee;
        
        // Apply minimum hours
        $billableHours = max($hours, $this->minimum_hours);
        $fare += $this->hourly_rate * $billableHours;
        
        // Apply distance rate
        if ($unit === 'miles') {
            $fare += $this->per_mile_rate * $distance;
        } else {
            $fare += $this->per_km_rate * $distance;
        }

        return round($fare, 2);
    }
}
