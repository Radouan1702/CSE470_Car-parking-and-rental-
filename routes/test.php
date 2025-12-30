<?php

use Illuminate\Support\Facades\Route;

Route::get('/test-provider', function () {
    if (!Auth::check()) {
        return 'Not logged in';
    }
    
    $user = Auth::user();
    
    return response()->json([
        'user' => $user->name,
        'email' => $user->email,
        'role' => $user->role->name,
        'has_provider' => $user->provider ? true : false,
        'provider_status' => $user->provider ? $user->provider->verification_status : 'N/A',
        'can_access_parking_create' => Route::has('parking.create'),
    ]);
});
