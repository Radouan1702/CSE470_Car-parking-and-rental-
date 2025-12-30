<?php

namespace App\Http\Controllers;

use App\Models\RentalRequest;
use App\Models\VehicleListing;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RentalRequestController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the user's rental requests.
     */
    public function index()
    {
        $requests = Auth::user()->rentalRequests()
            ->with('vehicle.provider.user', 'paymentMethod')
            ->latest()
            ->paginate(10);

        return view('rentals.index', compact('requests'));
    }

    /**
     * Show the form for creating a new rental request.
     */
    public function create(VehicleListing $vehicle)
    {
        if (!$vehicle->isAvailable()) {
            return redirect()->route('vehicles.browse')
                ->with('error', 'This vehicle is not available for rental.');
        }

        $vehicle->load('pricing', 'provider.user');
        $paymentMethods = Auth::user()->paymentMethods;

        return view('rentals.create', compact('vehicle', 'paymentMethods'));
    }

    /**
     * Store a newly created rental request.
     */
    public function store(Request $request, VehicleListing $vehicle)
    {
        $validated = $request->validate([
            'start_datetime' => 'required|date|after:now',
            'end_datetime' => 'required|date|after:start_datetime',
            'estimated_distance' => 'required|numeric|min:0',
            'distance_unit' => 'required|in:km,miles',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'user_notes' => 'nullable|string|max:1000',
        ]);

        // Calculate estimated fare
        $startDatetime = Carbon::parse($validated['start_datetime']);
        $endDatetime = Carbon::parse($validated['end_datetime']);
        $hours = $startDatetime->diffInHours($endDatetime);

        if (!$vehicle->pricing) {
            return back()->with('error', 'Vehicle pricing not configured.');
        }

        $estimatedFare = $vehicle->pricing->calculateFare(
            $hours,
            $validated['estimated_distance'],
            $validated['distance_unit']
        );

        // Create rental request
        $rentalRequest = RentalRequest::create([
            'vehicle_id' => $vehicle->id,
            'user_id' => Auth::id(),
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $validated['end_datetime'],
            'estimated_distance' => $validated['estimated_distance'],
            'distance_unit' => $validated['distance_unit'],
            'estimated_fare' => $estimatedFare,
            'payment_method_id' => $validated['payment_method_id'],
            'user_notes' => $validated['user_notes'],
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        // Send notification to provider
        $vehicle->provider->user->notify(new \App\Notifications\NewRentalRequest($rentalRequest));

        return redirect()->route('rentals.show', $rentalRequest)
            ->with('success', 'Rental request sent successfully! Waiting for provider approval.');
    }

    /**
     * Display the specified rental request.
     */
    public function show(RentalRequest $rental)
    {
        $this->authorize('view', $rental);
        
        $rental->load('vehicle.provider.user', 'vehicle.pricing', 'user', 'paymentMethod');

        return view('rentals.show', compact('rental'));
    }

    /**
     * Cancel a rental request.
     */
    public function cancel(RentalRequest $rental)
    {
        $this->authorize('cancel', $rental);

        if (!$rental->isPending() && !$rental->isAccepted()) {
            return back()->with('error', 'Only pending or accepted requests can be cancelled.');
        }

        $rental->update(['status' => 'cancelled']);

        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Rental request cancelled successfully.');
    }

    /**
     * Provider: View all rental requests for their vehicles.
     */
    public function providerIndex()
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            return redirect()->route('provider.register')
                ->with('error', 'You must be registered as a provider first.');
        }

        $vehicleIds = $provider->vehicleListings()->pluck('id');

        $requests = RentalRequest::with('vehicle', 'user')
            ->whereIn('vehicle_id', $vehicleIds)
            ->latest()
            ->paginate(15);

        return view('provider.rental-requests.index', compact('requests'));
    }

    /**
     * Provider: Accept a rental request.
     */
    public function accept(RentalRequest $rental)
    {
        $this->authorize('manage', $rental);

        if (!$rental->isPending()) {
            return back()->with('error', 'Only pending requests can be accepted.');
        }

        $rental->accept();

        // Send notification to user
        $rental->user->notify(new \App\Notifications\RentalRequestAccepted($rental));

        return back()->with('success', 'Rental request accepted successfully!');
    }

    /**
     * Provider: Reject a rental request.
     */
    public function reject(Request $request, RentalRequest $rental)
    {
        $this->authorize('manage', $rental);

        if (!$rental->isPending()) {
            return back()->with('error', 'Only pending requests can be rejected.');
        }

        $validated = $request->validate([
            'provider_notes' => 'nullable|string|max:1000',
        ]);

        $rental->update([
            'status' => 'rejected',
            'provider_notes' => $validated['provider_notes'],
        ]);

        // Send notification to user
        $rental->user->notify(new \App\Notifications\RentalRequestRejected($rental));

        return back()->with('success', 'Rental request rejected.');
    }

    /**
     * Complete a rental (update actual distance and fare).
     */
    public function complete(Request $request, RentalRequest $rental)
    {
        $this->authorize('complete', $rental);

        if (!$rental->isAccepted()) {
            return back()->with('error', 'Only accepted rentals can be completed.');
        }

        $validated = $request->validate([
            'actual_distance' => 'required|numeric|min:0',
        ]);

        // Calculate final fare
        $hours = $rental->getDurationInHours();
        $finalFare = $rental->vehicle->pricing->calculateFare(
            $hours,
            $validated['actual_distance'],
            $rental->distance_unit
        );

        $rental->update([
            'actual_distance' => $validated['actual_distance'],
            'total_fare' => $finalFare,
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Rental completed successfully!');
    }

    /**
     * Calculate fare estimation (AJAX).
     */
    public function calculateFare(Request $request, VehicleListing $vehicle)
    {
        $validated = $request->validate([
            'start_datetime' => 'required|date',
            'end_datetime' => 'required|date|after:start_datetime',
            'distance' => 'required|numeric|min:0',
            'unit' => 'required|in:km,miles',
        ]);

        if (!$vehicle->pricing) {
            return response()->json(['error' => 'Pricing not configured'], 400);
        }

        $startDatetime = Carbon::parse($validated['start_datetime']);
        $endDatetime = Carbon::parse($validated['end_datetime']);
        $hours = $startDatetime->diffInHours($endDatetime);

        $estimatedFare = $vehicle->pricing->calculateFare(
            $hours,
            $validated['distance'],
            $validated['unit']
        );

        return response()->json([
            'hours' => $hours,
            'estimated_fare' => $estimatedFare,
            'breakdown' => [
                'base_fee' => $vehicle->pricing->base_fee,
                'hourly_charge' => $vehicle->pricing->hourly_rate * $hours,
                'distance_charge' => ($validated['unit'] === 'miles' ? $vehicle->pricing->per_mile_rate : $vehicle->pricing->per_km_rate) * $validated['distance'],
            ],
        ]);
    }
}
