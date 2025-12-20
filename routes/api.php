<?php

use App\Http\Controllers\Api\ParkingSearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public Parking Search API
Route::prefix('parking')->group(function () {
    Route::get('/search', [ParkingSearchController::class, 'search']);
    Route::get('/{parking}', [ParkingSearchController::class, 'show']);
    Route::get('/{parking}/availability', [ParkingSearchController::class, 'availability']);
    Route::get('/{parking}/pricing', [ParkingSearchController::class, 'pricing']);
});

// Authenticated APIs
Route::middleware('auth:sanctum')->group(function () {
    // Booking APIs
    Route::prefix('bookings')->group(function () {
        Route::get('/', function (Request $request) {
            return $request->user()->parkingRequests()
                ->with(['parking', 'parking.provider.user'])
                ->latest()
                ->get();
        });
        
        Route::post('/', function (Request $request) {
            $validated = $request->validate([
                'parking_id' => 'required|exists:parking_listings,id',
                'car_type' => 'required|in:small,medium,large',
                'start_datetime' => 'required|date|after:now',
                'end_datetime' => 'required|date|after:start_datetime',
            ]);

            $parking = \App\Models\ParkingListing::findOrFail($validated['parking_id']);
            $pricing = $parking->pricing()->where('car_type', $validated['car_type'])->first();

            if (!$pricing) {
                return response()->json(['message' => 'Pricing not available'], 400);
            }

            $start = \Carbon\Carbon::parse($validated['start_datetime']);
            $end = \Carbon\Carbon::parse($validated['end_datetime']);
            $hours = $start->diffInHours($end, true);
            $totalFare = $pricing->calculateFare($hours);

            $bookingRequest = \App\Models\ParkingRequest::create([
                'parking_id' => $validated['parking_id'],
                'user_id' => $request->user()->id,
                'car_type' => $validated['car_type'],
                'start_datetime' => $validated['start_datetime'],
                'end_datetime' => $validated['end_datetime'],
                'status' => 'pending',
                'total_fare' => $totalFare,
            ]);

            // Notify provider
            $parking->provider->user->notify(new \App\Notifications\NewBookingRequest($bookingRequest));

            return response()->json([
                'message' => 'Booking request created successfully',
                'booking' => $bookingRequest->load(['parking', 'user']),
            ], 201);
        });
    });
});
