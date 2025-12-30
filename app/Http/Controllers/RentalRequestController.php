<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\RentalRequest;
use App\Models\Conversation;
use App\Services\GeocodingService;

class RentalRequestController extends Controller
{


    public function index()
    {
        $requests = RentalRequest::where('user_id', Auth::id())->latest()->get();
        return view('rental_requests.index', compact('requests'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'estimated_distance' => 'nullable|numeric|min:0',
            'destination_address' => 'nullable|string|max:255',
        ]);

        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        // Estimate fare based on provider-defined rental terms (Feature #11 + #15)
        $vehicle = \App\Models\Vehicle::findOrFail($data['vehicle_id']);
        $start = \Carbon\Carbon::parse($data['start_time']);
        $end = \Carbon\Carbon::parse($data['end_time']);
        $hours = max(0, $start->diffInMinutes($end, true) / 60);

        // Auto-estimate distance from pickup -> destination if user provided an address (Feature #15)
        $distance = (float) ($data['estimated_distance'] ?? 0);
        if ($distance <= 0 && !empty($data['destination_address']) && !empty($vehicle->pickup_location)) {
            $geo = app(GeocodingService::class);
            $from = $geo->geocode($vehicle->pickup_location);
            $to = $geo->geocode($data['destination_address']);
            if ($from && $to) {
                $distance = $geo->distanceKm($from['lat'], $from['lng'], $to['lat'], $to['lng']);
                $data['estimated_distance'] = (int) round($distance);
            }
        }

        $base = (float) ($vehicle->base_fee ?? 0);
        $perHour = (float) ($vehicle->hourly_rate ?? 0);
        $perKm = (float) ($vehicle->per_km_rate ?? 0);

        $data['estimated_fare'] = round($base + ($hours * $perHour) + ($distance * $perKm), 2);

        RentalRequest::create($data);

        return back()->with('success', 'Rental request sent. Estimated fare: $' . number_format($data['estimated_fare'], 2));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $rental = RentalRequest::with('vehicle')->findOrFail($id);

        
        if ($rental->vehicle->provider_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $rental->status = $request->status;
        $rental->save();

        // Create conversation on acceptance (Feature #14)
        if ($rental->status === 'accepted') {
            Conversation::firstOrCreate(
                ['rental_request_id' => $rental->id],
                [
                    'rental_request_id' => $rental->id,
                    'user_one_id' => $rental->user_id,
                    'user_two_id' => $rental->vehicle->provider_id,
                ]
            );
        }

        return back()->with('success', 'Rental request updated');
    }

}
