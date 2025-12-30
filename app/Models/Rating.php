<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    protected $fillable = [
        'booking_id',
        'booking_type',
        'rater_id',
        'ratee_id',
        'rating',
        'review',
        'on_time',
        'cleanliness',
        'condition',
        'communication',
        'vehicle_condition',
        'punctuality',
        'customer_behavior',
        'left_clean',
    ];

    protected $casts = [
        'on_time' => 'boolean',
        'cleanliness' => 'boolean',
        'condition' => 'boolean',
        'communication' => 'boolean',
        'vehicle_condition' => 'boolean',
        'punctuality' => 'boolean',
        'customer_behavior' => 'boolean',
        'left_clean' => 'boolean',
    ];

    /**
     * Get the user who gave the rating
     */
    public function rater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rater_id');
    }

    /**
     * Get the user who received the rating
     */
    public function ratee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ratee_id');
    }

    /**
     * Get the parking request (if booking_type is 'parking')
     */
    public function parkingRequest()
    {
        return $this->belongsTo(ParkingRequest::class, 'booking_id');
    }

    /**
     * Get the rental request (if booking_type is 'rental')
     */
    public function rentalRequest()
    {
        // Placeholder for future rental functionality
        return null;
    }

    /**
     * Check if this is a parking rating
     */
    public function isParking(): bool
    {
        return $this->booking_type === 'parking';
    }

    /**
     * Check if this is a rental rating
     */
    public function isRental(): bool
    {
        return $this->booking_type === 'rental';
    }

    /**
     * Get star rating in percentage (for progress bars)
     */
    public function getStarPercentage(): int
    {
        return ($this->rating / 5) * 100;
    }

    /**
     * Get readable rating label
     */
    public function getRatingLabel(): string
    {
        return match($this->rating) {
            5 => 'Excellent',
            4 => 'Very Good',
            3 => 'Good',
            2 => 'Fair',
            1 => 'Poor',
            default => 'Not Rated'
        };
    }
}
