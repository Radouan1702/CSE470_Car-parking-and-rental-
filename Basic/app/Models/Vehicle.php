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
        'hourly_rate'
    ];
}
