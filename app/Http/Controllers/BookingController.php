<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\ParkingListing;
use App\Models\ParkingRequest;
use App\Notifications\NewBookingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display user's booking history.
     */
    public function index(Request $request): View
    {
        $status = $request->get('status', 'all');
        
        $query = Auth::user()->parkingRequests()
            ->with(['parking.provider.user', 'parking.pricing'])
            ->latest();

        // Filter by status
        if ($status === 'upcoming') {
            $query->whereIn('status', ['pending', 'accepted', 'active'])
                  ->where('start_datetime', '>=', now());
        } elseif ($status === 'completed') {
            $query->where('status', 'completed');
        } elseif ($status === 'cancelled') {
            $query->where('status', 'rejected');
        }
        // 'all' shows everything

        $bookings = $query->paginate(10)->withQueryString();

        // Get counts for each status
        $allCount = Auth::user()->parkingRequests()->count();
        $upcomingCount = Auth::user()->parkingRequests()
            ->whereIn('status', ['pending', 'accepted', 'active'])
            ->where('start_datetime', '>=', now())
            ->count();
        $completedCount = Auth::user()->parkingRequests()->where('status', 'completed')->count();
        $cancelledCount = Auth::user()->parkingRequests()->where('status', 'rejected')->count();

        return view('bookings.index', compact('bookings', 'allCount', 'upcomingCount', 'completedCount', 'cancelledCount', 'status'));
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

        return view('bookings.create', compact('parking'));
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

    /**
     * Process payment for an accepted booking.
     */
    public function makePayment(ParkingRequest $booking): RedirectResponse
    {
        // Check if user owns this booking
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized access.');
        }

        // Check if booking is in acceptable state for payment
        if (!in_array($booking->status, ['accepted', 'active'])) {
            return back()->with('error', 'This booking cannot be paid at this time.');
        }

        // Check if already paid
        if ($booking->payment_status === 'paid') {
            return back()->with('info', 'This booking has already been paid.');
        }

        // Get user's default payment method
        $paymentMethod = Auth::user()->defaultPaymentMethod();
        
        if (!$paymentMethod) {
            $paymentMethod = Auth::user()->paymentMethods()->first();
        }

        if (!$paymentMethod) {
            return back()->with('error', 'Please add a payment method before making payment.');
        }

        try {
            \DB::transaction(function () use ($booking, $paymentMethod) {
                // Update booking with payment info
                $booking->update([
                    'payment_status' => 'paid',
                    'payment_method_id' => $paymentMethod->id,
                    'completed_at' => now(),
                ]);

                // Create payment transaction record
                \App\Models\PaymentTransaction::create([
                    'parking_request_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'provider_id' => $booking->parking->provider_id,
                    'payment_method_id' => $paymentMethod->id,
                    'amount' => $booking->total_fare,
                    'status' => 'captured',
                    'reference' => (string) \Illuminate\Support\Str::uuid(),
                    'processed_at' => now(),
                    'notes' => 'Payment by customer',
                ]);
            });

            return back()->with('success', 'Payment successful! Your booking is now fully confirmed.');
        } catch (\Throwable $e) {
            \Log::error('Payment failed: ' . $e->getMessage());
            
            // Mark payment as failed
            $booking->update(['payment_status' => 'failed']);

            return back()->with('error', 'Payment could not be processed. Please try again or contact support.');
        }
    }
}
