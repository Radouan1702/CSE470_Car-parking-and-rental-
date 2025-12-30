<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParkingAvailability extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'parking_availability';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'parking_id',
        'date',
        'start_time',
        'end_time',
        'is_available',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'is_available' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the parking listing that owns the availability.
     */
    public function parking(): BelongsTo
    {
        return $this->belongsTo(ParkingListing::class, 'parking_id');
    }

    /**
     * Check if this slot overlaps with given time range.
     */
    public function overlaps(string $startTime, string $endTime): bool
    {
        return !(
            $endTime <= $this->start_time || 
            $startTime >= $this->end_time
        );
    }
}
