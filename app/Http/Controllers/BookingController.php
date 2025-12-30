<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\ParkingListing;
use App\Models\ParkingRequest;
use App\Notifications\NewBookingRequest;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display user's booking history.
     */
    public function index(): View
    {
        $bookings = Auth::user()->parkingRequests()
            ->with(['parking.provider.user', 'parking.pricing'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show booking form for a parking space.
     */
    public function create(ParkingListing $parking): View
    {
        // Check if parking is active
        if ($parking->status !== 'active') {
            abort(404, 'This parking space is not available.');
        }

        $parking->load(['pricing', 'availability']);

        $hasAnyAvailability = $parking->availability()
            ->where('date', '>=', now()->toDateString())
            ->exists();

        // Suggest the next bookable slot (>= 1 hour) to avoid immediate "not available" errors.
        $defaultStart = null;
        $defaultEnd = null;
        if ($hasAnyAvailability) {
            $slots = $parking->availability()
                ->where('date', '>=', now()->toDateString())
                ->orderBy('date')
                ->orderBy('start_time')
                ->limit(25)
                ->get();

            foreach ($slots as $slot) {
                $start = Carbon::parse($slot->date->format('Y-m-d') . ' ' . $slot->start_time);
                $end = Carbon::parse($slot->date->format('Y-m-d') . ' ' . $slot->end_time);
                if ($end->diffInMinutes($start) >= 60) {
                    $defaultStart = $start->format('Y-m-d\TH:i');
                    $suggestedEnd = $start->copy()->addHour();
                    if ($suggestedEnd->gt($end)) {
                        $suggestedEnd = $end;
                    }
                    $defaultEnd = $suggestedEnd->format('Y-m-d\TH:i');
                    break;
                }
            }
        }

        return view('bookings.create', compact('parking', 'hasAnyAvailability', 'defaultStart', 'defaultEnd'));
    }

    /**
     * Store a new booking request.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        
        $parking = ParkingListing::findOrFail($validated['parking_id']);

        // Calculate fare
        $pricing = $parking->pricing()
            ->where('car_type', $validated['car_type'])
            ->first();

        if (!$pricing) {
            return back()->with('error', 'Pricing not available for selected car type.');
        }

        $start = \Carbon\Carbon::parse($validated['start_datetime']);
        $end = \Carbon\Carbon::parse($validated['end_datetime']);
        $hours = $start->diffInHours($end, true); // true for float
        
        $totalFare = $pricing->calculateFare($hours);

        // Create booking request
        $bookingRequest = ParkingRequest::create([
            'parking_id' => $validated['parking_id'],
            'user_id' => Auth::id(),
            'car_type' => $validated['car_type'],
            'start_datetime' => $validated['start_datetime'],
            'end_datetime' => $validated['end_datetime'],
            'status' => 'pending',
            'total_fare' => $totalFare,
        ]);

        // Notify provider
        $parking->provider->user->notify(new NewBookingRequest($bookingRequest));

        return redirect()->route('bookings.index')
            ->with('success', 'Booking request submitted successfully! Total fare: $' . number_format($totalFare, 2));
    }

    /**
     * Show booking details.
     */
    public function show(ParkingRequest $booking): View
    {
        // Check if user owns this booking
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $booking->load(['parking.provider.user', 'parking.pricing']);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Cancel a pending booking request.
     */
    public function cancel(ParkingRequest $booking): RedirectResponse
    {
        // Check if user owns this booking
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized access.');
        }

        if (!$booking->isPending()) {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $booking->reject(); // Using reject status for cancelled bookings

        return back()->with('success', 'Booking request cancelled successfully.');
    }
}
