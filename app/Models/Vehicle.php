<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'provider_id',
        'vehicle_type',
        'model',
        'capacity',
        'pickup_location',
        'base_fee',
        'hourly_rate',
        'per_km_rate',
        'photo'
    ];
    public function provider()
    {
        return $this->belongsTo(User::class, 'provider_id');
    }

    public function rentalRequests()
    {
        return $this->hasMany(RentalRequest::class);
    }
}
