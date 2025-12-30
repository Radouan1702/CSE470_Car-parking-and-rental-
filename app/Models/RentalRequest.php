<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalRequest extends Model
{
    protected $fillable = [
        'vehicle_id',
        'user_id',
        'start_time',
        'end_time',
        'destination_address',
        'estimated_distance',
        'estimated_fare',
        'status',
    ];

    public function vehicle()
    {
        return $this->belongsTo(\App\Models\Vehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
