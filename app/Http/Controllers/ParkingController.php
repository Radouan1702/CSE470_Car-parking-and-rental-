<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreParkingListingRequest;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\ParkingAvailability;
use App\Models\ParkingListing;
use App\Models\ParkingPricing;
use App\Models\ParkingRequest;
use App\Models\Notification as AppNotification;
use App\Notifications\BookingAccepted;
use App\Notifications\BookingRejected;
use App\Services\GeocodingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ParkingController extends Controller
{
    /**
     * Browse available parking for public users.
     */
    public function browse(Request $request): View
    {
        $query = ParkingListing::query()
            ->with(['pricing', 'provider.user']);

        // Only show listings that are admin-approved and from approved providers
        $query->where('approval_status', 'approved')
            ->whereHas('provider', function ($q) {
                $q->where('verification_status', 'approved');
            });

        // Filter by status (default active)
        $status = $request->input('status', 'active');
        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        } else {
            $query->where('status', 'active');
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('full_address', 'like', '%' . $request->location . '%');
        }

        // Filter by car type (check if pricing exists for that car type)
        if ($request->filled('car_type')) {
            $query->whereHas('pricing', function($q) use ($request) {
                $q->where('car_type', $request->car_type);
            });
        }

        // Filter by availability window (Feature #2)
        if ($request->filled('date') && $request->filled('start_time') && $request->filled('end_time')) {
            $date = $request->input('date');
            $startTime = $request->input('start_time');
            $endTime = $request->input('end_time');

            $query->whereHas('availability', function ($q) use ($date, $startTime, $endTime) {
                $q->where('date', $date)
                    ->where('start_time', '<=', $startTime)
                    ->where('end_time', '>=', $endTime)
                    ->where('is_available', true);
            });
        }

        $parkingListings = $query->paginate(9)->withQueryString();

        // Map payload (keep Blade simple to avoid parse errors)
        $mapPoints = $parkingListings->getCollection()->map(function ($p) {
            return [
                'id' => $p->id,
                'title' => $p->title,
                'address' => $p->full_address,
                'lat' => $p->latitude,
                'lng' => $p->longitude,
                'url' => url('/parking/' . $p->id),
            ];
        })->values();

        return view('parking.browse', compact('parkingListings', 'mapPoints'));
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

        // Geocode for map display (Feature #1)
        $geo = app(GeocodingService::class)->geocode($parking->full_address);
        if ($geo) {
            $parking->update([
                'latitude' => $geo['lat'],
                'longitude' => $geo['lng'],
            ]);
        }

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

        // Important: provider must set availability slots before users can book.
        return redirect()->route('parking.availability', $parking)
            ->with('success', 'Parking listing created successfully! Now add availability slots so users can book.');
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

        // Re-geocode if address changed (Feature #1)
        if ($parking->wasChanged('full_address')) {
            $geo = app(GeocodingService::class)->geocode($parking->full_address);
            $parking->update([
                'latitude' => $geo['lat'] ?? null,
                'longitude' => $geo['lng'] ?? null,
            ]);
        }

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

        return redirect()->route('parking.show', $parking)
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

        $availabilities = $parking->availability()
            ->where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->orderBy('start_time')
            ->paginate(15);

        return view('parking.availability', compact('parking', 'availabilities'));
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
            'is_available' => 'required|boolean',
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
            'is_available' => (bool) $validated['is_available'],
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

        // Create a confirmed Booking record (used by booking history / ratings / earnings)
        $booking = Booking::firstOrCreate(
            ['parking_request_id' => $request->id],
            [
                'parking_id' => $request->parking_id,
                'user_id' => $request->user_id,
                'check_in_date' => $request->start_datetime,
                'check_out_date' => $request->end_datetime,
                'total_fare' => $request->total_fare,
                'booking_type' => 'hourly',
            ]
        );

        // Create a conversation for user <-> provider logistics (Feature #14)
        $providerUserId = $parking->provider?->user_id;
        if ($providerUserId) {
            Conversation::firstOrCreate(
                ['booking_id' => $booking->id],
                [
                    'booking_id' => $booking->id,
                    'user_one_id' => $request->user_id,
                    'user_two_id' => $providerUserId,
                ]
            );
        }

        // Send notification to customer
        $request->user->notify(new BookingAccepted($request));

        // In-app notification (UI)
        AppNotification::createNotification(
            $request->user_id,
            'booking_accepted',
            'Parking request accepted',
            "Your request for \"{$parking->title}\" was accepted.",
            [
                'icon' => 'fas fa-check-circle',
                'color' => 'success',
                'action_url' => route('booking-history.show', $booking),
                'action_label' => 'View Booking',
                'data' => [
                    'parking_request_id' => $request->id,
                    'booking_id' => $booking->id,
                    'parking_id' => $parking->id,
                ],
            ]
        );

        return back()->with('success', 'Parking request accepted! Customer has been notified.');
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

        // In-app notification (UI)
        AppNotification::createNotification(
            $request->user_id,
            'booking_rejected',
            'Parking request rejected',
            "Your request for \"{$parking->title}\" was rejected.",
            [
                'icon' => 'fas fa-times-circle',
                'color' => 'danger',
                'action_url' => route('bookings.index'),
                'action_label' => 'View Requests',
                'data' => [
                    'parking_request_id' => $request->id,
                    'parking_id' => $parking->id,
                ],
            ]
        );

        return back()->with('success', 'Parking request rejected. Customer has been notified.');
    }
}
