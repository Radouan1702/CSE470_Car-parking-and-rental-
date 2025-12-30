<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParkingListingRequest;
use App\Models\ParkingAvailability;
use App\Models\ParkingListing;
use App\Models\ParkingPricing;
use App\Models\ParkingRequest;
use App\Models\PaymentMethod;
use App\Models\PaymentTransaction;
use App\Notifications\BookingAccepted;
use App\Notifications\BookingRejected;
use App\Notifications\BookingCompletedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ParkingController extends Controller
{
    /**
     * Browse available parking for public users.
     */
    public function browse(Request $request): View
    {
        $query = ParkingListing::where('status', 'active')
            ->with(['pricing', 'provider.user']);

        // Filter by location/address
        if ($request->filled('location')) {
            $query->where(function($q) use ($request) {
                $q->where('full_address', 'like', '%' . $request->location . '%')
                  ->orWhere('city', 'like', '%' . $request->location . '%')
                  ->orWhere('state', 'like', '%' . $request->location . '%');
            });
        }

        // Filter by coordinates (nearby search)
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $lat = $request->latitude;
            $lng = $request->longitude;
            $radius = $request->radius ?? 10; // Default 10km radius

            // Haversine formula for distance calculation
            $query->selectRaw("*, 
                ( 6371 * acos( cos( radians(?) ) * 
                cos( radians( latitude ) ) * 
                cos( radians( longitude ) - radians(?) ) + 
                sin( radians(?) ) * 
                sin( radians( latitude ) ) ) ) AS distance", [$lat, $lng, $lat])
                ->having('distance', '<', $radius)
                ->orderBy('distance');
        }

        // Filter by car type (check if pricing exists for that car type)
        if ($request->filled('car_type')) {
            $query->whereHas('pricing', function($q) use ($request) {
                $q->where('car_type', $request->car_type);
            });
        }

        // Filter by date and time availability
        if ($request->filled('date') && $request->filled('start_time') && $request->filled('end_time')) {
            $query->whereHas('availability', function($q) use ($request) {
                $q->where('date', $request->date)
                  ->where('start_time', '<=', $request->start_time)
                  ->where('end_time', '>=', $request->end_time)
                  ->where('status', 'available');
            });
        }

        // Sort options
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->join('parking_pricing', 'parking_listings.id', '=', 'parking_pricing.parking_id')
                        ->orderBy('parking_pricing.hourly_rate', 'asc')
                        ->select('parking_listings.*')
                        ->distinct();
                    break;
                case 'price_high':
                    $query->join('parking_pricing', 'parking_listings.id', '=', 'parking_pricing.parking_id')
                        ->orderBy('parking_pricing.hourly_rate', 'desc')
                        ->select('parking_listings.*')
                        ->distinct();
                    break;
                case 'newest':
                    $query->latest();
                    break;
                default:
                    $query->latest();
            }
        } else if (!$request->filled('latitude')) {
            $query->latest();
        }

        $parkingListings = $query->paginate(9);

        return view('parking.browse', compact('parkingListings'));
    }

    /**
     * Display a listing of parking spaces for the provider.
     */
    public function index(): View
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            abort(403, 'You must be a provider to access this page.');
        }

        $parkingListings = $provider->parkingListings()
            ->withCount('requests')
            ->latest()
            ->paginate(10);

        return view('parking.index', compact('parkingListings'));
    }

    /**
     * Show the form for creating a new parking listing.
     */
    public function create(): View
    {
        $provider = Auth::user()->provider;
        
        if (!$provider || !$provider->isApproved()) {
            abort(403, 'Your provider account must be approved to create listings.');
        }

        return view('parking.create');
    }

    /**
     * Store a newly created parking listing.
     */
    public function store(Request $request): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        if (!$provider || !$provider->isApproved()) {
            return back()->with('error', 'Your provider account must be approved to create listings.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'full_address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,inactive',
            
            // Pricing
            'price_small' => 'required|numeric|min:0',
            'price_medium' => 'required|numeric|min:0',
            'price_large' => 'required|numeric|min:0',
        ]);

        // Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('parking-photos', 'public');
        }

        // Create parking listing
        $parking = ParkingListing::create([
            'provider_id' => $provider->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'full_address' => $validated['full_address'],
            'photo_path' => $photoPath,
            'status' => $validated['status'],
        ]);

        // Create pricing for each car type
        $carTypes = [
            'small' => $validated['price_small'],
            'medium' => $validated['price_medium'],
            'large' => $validated['price_large'],
        ];

        foreach ($carTypes as $type => $rate) {
            ParkingPricing::create([
                'parking_id' => $parking->id,
                'car_type' => $type,
                'hourly_rate' => $rate,
            ]);
        }

        return redirect()->route('parking.index')
            ->with('success', 'Parking listing created successfully!');
    }

    /**
     * Display the specified parking listing (public view).
     */
    public function show(ParkingListing $parking): View
    {
        // Load relationships needed for public view
        $parking->load(['pricing', 'provider.user']);

        // Check if authenticated user is the owner (for additional features)
        $isOwner = Auth::check() && 
                   Auth::user()->provider && 
                   $parking->provider_id === Auth::user()->provider->id;

        return view('parking.show', compact('parking', 'isOwner'));
    }

    /**
     * Show the form for editing the parking listing.
     */
    public function edit(ParkingListing $parking): View
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            abort(403, 'Unauthorized access.');
        }

        $parking->load('pricing');

        return view('parking.edit', compact('parking'));
    }

    /**
     * Update the specified parking listing.
     */
    public function update(Request $request, ParkingListing $parking): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'full_address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:active,inactive',
            
            // Pricing
            'price_small' => 'required|numeric|min:0',
            'price_medium' => 'required|numeric|min:0',
            'price_large' => 'required|numeric|min:0',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($parking->photo_path) {
                Storage::disk('public')->delete($parking->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('parking-photos', 'public');
        }

        // Update parking listing
        $parking->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'full_address' => $validated['full_address'],
            'photo_path' => $validated['photo_path'] ?? $parking->photo_path,
            'status' => $validated['status'],
        ]);

        // Update pricing
        $carTypes = [
            'small' => $validated['price_small'],
            'medium' => $validated['price_medium'],
            'large' => $validated['price_large'],
        ];

        foreach ($carTypes as $type => $rate) {
            ParkingPricing::updateOrCreate(
                [
                    'parking_id' => $parking->id,
                    'car_type' => $type,
                ],
                [
                    'hourly_rate' => $rate,
                ]
            );
        }

        return redirect()->route('parking.index')
            ->with('success', 'Parking listing updated successfully!');
    }

    /**
     * Remove the specified parking listing.
     */
    public function destroy(ParkingListing $parking): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        // Delete photo if exists
        if ($parking->photo_path) {
            Storage::disk('public')->delete($parking->photo_path);
        }

        $parking->delete();

        return redirect()->route('parking.index')
            ->with('success', 'Parking listing deleted successfully!');
    }

    /**
     * Show availability management page.
     */
    public function availability(ParkingListing $parking): View
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            abort(403, 'Unauthorized access.');
        }

        $availability = $parking->availability()
            ->where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date');

        return view('parking.availability', compact('parking', 'availability'));
    }

    /**
     * Store availability slots.
     */
    public function storeAvailability(Request $request, ParkingListing $parking): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        $validated = $request->validate([
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // Check for overlapping slots
        $overlapping = ParkingAvailability::where('parking_id', $parking->id)
            ->where('date', $validated['date'])
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                          ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($overlapping) {
            return back()->with('error', 'This time slot overlaps with an existing availability.');
        }

        ParkingAvailability::create([
            'parking_id' => $parking->id,
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
        ]);

        return back()->with('success', 'Availability slot added successfully!');
    }

    /**
     * Delete availability slot.
     */
    public function deleteAvailability(ParkingListing $parking, ParkingAvailability $availability): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id || $availability->parking_id !== $parking->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        $availability->delete();

        return back()->with('success', 'Availability slot deleted successfully!');
    }

    /**
     * Show all parking requests for the provider (across all their listings).
     */
    public function allRequests(): View
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            abort(403, 'You must be a provider to access this page.');
        }

        // Get all requests for all parking listings belonging to this provider
        $requests = ParkingRequest::whereHas('parking', function($query) use ($provider) {
            $query->where('provider_id', $provider->id);
        })
        ->with(['user', 'parking'])
        ->latest()
        ->paginate(20);

        return view('parking.all-requests', compact('requests'));
    }

    /**
     * Show parking requests for the provider.
     */
    public function requests(ParkingListing $parking): View
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            abort(403, 'Unauthorized access.');
        }

        $requests = $parking->requests()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('parking.requests', compact('parking', 'requests'));
    }

    /**
     * Accept a parking request.
     */
    public function acceptRequest(ParkingListing $parking, ParkingRequest $request): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id || $request->parking_id !== $parking->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        if (!$request->isPending()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $request->accept();

        // Send notification to customer
        $request->user->notify(new BookingAccepted($request));

        // Calculate pending earnings for success message
        $pendingEarnings = $provider->getPendingEarnings();
        $earningsMessage = number_format($request->total_fare, 2);

        return back()->with('success', "Parking request accepted! Customer has been notified. You will earn ৳{$earningsMessage} when this booking is completed.");
    }

    /**
     * Reject a parking request.
     */
    public function rejectRequest(ParkingListing $parking, ParkingRequest $request): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id || $request->parking_id !== $parking->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        if (!$request->isPending()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $request->reject();

        // Send notification to customer
        $request->user->notify(new BookingRejected($request));

        return back()->with('success', 'Parking request rejected. Customer has been notified.');
    }

    /**
     * Mark a booking as completed and capture payment.
     */
    public function completeRequest(ParkingListing $parking, ParkingRequest $booking): RedirectResponse
    {
        $provider = Auth::user()->provider;
        
        if (!$provider || $parking->provider_id !== $provider->id || $booking->parking_id !== $parking->id) {
            return back()->with('error', 'Unauthorized access.');
        }

        if (!in_array($booking->status, ['accepted', 'active'], true)) {
            return back()->with('error', 'Only accepted or active bookings can be completed.');
        }

        $paymentMethod = $booking->user->defaultPaymentMethod()->first() ?? $booking->user->paymentMethods()->first();

        if (!$paymentMethod) {
            return back()->with('error', 'Customer has no payment method on file.');
        }

        try {
            DB::transaction(function () use ($booking, $paymentMethod, $provider) {
                $booking->update([
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'payment_method_id' => $paymentMethod->id,
                    'completed_at' => now(),
                ]);

                PaymentTransaction::create([
                    'parking_request_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'provider_id' => $provider->id,
                    'payment_method_id' => $paymentMethod->id,
                    'amount' => $booking->total_fare ?? 0,
                    'status' => 'captured',
                    'reference' => (string) Str::uuid(),
                    'processed_at' => now(),
                    'notes' => 'Auto-captured on completion',
                ]);
            });

            // Notify customer
            $booking->user->notify(new BookingCompletedNotification($booking));

            return back()->with('success', 'Booking marked completed and payment captured.');
        } catch (\Throwable $e) {
            report($e);
            $booking->update(['payment_status' => 'failed']);

            return back()->with('error', 'Payment could not be processed. Please try again.');
        }
    }
}
