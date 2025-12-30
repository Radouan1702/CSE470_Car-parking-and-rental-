<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'parking_id',
        'user_id',
        'parking_request_id',
        'check_in_date',
        'check_out_date',
        'total_fare',
        'booking_type',

        // Added later by migration 2025_01_01_000010_add_rating_to_bookings_table.php
        'user_rating_id',
        'provider_rating_id',
        'is_completed',
        'completed_at',
        'is_cancelled',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'check_in_date' => 'datetime',
        'check_out_date' => 'datetime',
        'total_fare' => 'decimal:2',
        'is_completed' => 'boolean',
        'is_cancelled' => 'boolean',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function parking(): BelongsTo
    {
        return $this->belongsTo(ParkingListing::class, 'parking_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function parkingRequest(): BelongsTo
    {
        return $this->belongsTo(ParkingRequest::class, 'parking_request_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'booking_id');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'booking_id')->latestOfMany();
    }
}



