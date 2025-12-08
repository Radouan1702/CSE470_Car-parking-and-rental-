<?php

namespace App\Http\Controllers;

use App\Models\ParkingAvailability;
use App\Models\ParkingListing;
use App\Models\ParkingPricing;
use App\Models\ParkingRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ParkingController extends Controller
{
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

        return redirect()->route('parking.show', $parking)
            ->with('success', 'Parking listing created successfully!');
    }

    /**
     * Display the specified parking listing.
     */
    public function show(ParkingListing $parking): View
    {
        $provider = Auth::user()->provider;
        
        // Check ownership
        if ($parking->provider_id !== $provider->id) {
            abort(403, 'Unauthorized access.');
        }

        $parking->load(['pricing', 'availability', 'requests.user']);

        return view('parking.show', compact('parking'));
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

        return back()->with('success', 'Parking request accepted!');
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

        return back()->with('success', 'Parking request rejected!');
    }
}
