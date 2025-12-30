<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VehicleAvailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'date',
        'start_time',
        'end_time',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the vehicle that owns the availability.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(VehicleListing::class, 'vehicle_id');
    }

    /**
     * Check if this slot is available.
     */
    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Mark as booked.
     */
    public function markAsBooked(): void
    {
        $this->update(['status' => 'booked']);
    }

    /**
     * Mark as available.
     */
    public function markAsAvailable(): void
    {
        $this->update(['status' => 'available']);
    }
}
