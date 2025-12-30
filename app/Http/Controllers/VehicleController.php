<?php

namespace App\Http\Controllers;

use App\Models\VehicleListing;
use App\Models\VehiclePricing;
use App\Models\VehicleAvailability;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class VehicleController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the vehicles.
     */
    public function index()
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('provider.register')
                ->with('error', 'You must be registered as a provider first.');
        }

        $vehicles = VehicleListing::with('pricing', 'availability', 'rentalRequests')
            ->where('provider_id', $provider->id)
            ->latest()
            ->paginate(10);

        return view('provider.vehicles.index', compact('vehicles'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        $provider = Auth::user()->provider;
        
        if (!$provider) {
            return redirect()->route('provider.register')
                ->with('error', 'You must be registered as a provider first.');
        }

        return view('provider.vehicles.create');
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            return redirect()->route('provider.register')
                ->with('error', 'You must be registered as a provider first.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vehicle_type' => 'required|in:truck,hiace,covered_van,ambulance,car,suv,other',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'nullable|string|max:255',
            'license_plate' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'features' => 'nullable|string',
            'pickup_location' => 'required|string',
            'pickup_latitude' => 'nullable|numeric',
            'pickup_longitude' => 'nullable|numeric',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'base_fee' => 'required|numeric|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'per_km_rate' => 'required|numeric|min:0',
            'per_mile_rate' => 'nullable|numeric|min:0',
            'minimum_hours' => 'required|integer|min:1',
        ]);

        // Handle multiple photo uploads
        $photos = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('vehicles', 'public');
                $photos[] = $path;
            }
        }

        // Create vehicle listing
        $vehicle = VehicleListing::create([
            'provider_id' => $provider->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'vehicle_type' => $validated['vehicle_type'],
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'year' => $validated['year'],
            'color' => $validated['color'],
            'license_plate' => $validated['license_plate'],
            'capacity' => $validated['capacity'],
            'features' => $validated['features'],
            'pickup_location' => $validated['pickup_location'],
            'pickup_latitude' => $validated['pickup_latitude'],
            'pickup_longitude' => $validated['pickup_longitude'],
            'photos' => $photos,
            'status' => 'active',
        ]);

        // Create pricing
        VehiclePricing::create([
            'vehicle_id' => $vehicle->id,
            'base_fee' => $validated['base_fee'],
            'hourly_rate' => $validated['hourly_rate'],
            'per_km_rate' => $validated['per_km_rate'],
            'per_mile_rate' => $validated['per_mile_rate'] ?? 0,
            'minimum_hours' => $validated['minimum_hours'],
        ]);

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle listing created successfully!');
    }

    /**
     * Display the specified vehicle.
     */
    public function show(VehicleListing $vehicle)
    {
        $vehicle->load('provider.user', 'pricing', 'availability', 'ratings');
        
        return view('provider.vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(VehicleListing $vehicle)
    {
        $this->authorize('update', $vehicle);
        
        $vehicle->load('pricing');
        
        return view('provider.vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified vehicle in storage.
     */
    public function update(Request $request, VehicleListing $vehicle)
    {
        $this->authorize('update', $vehicle);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'vehicle_type' => 'required|in:truck,hiace,covered_van,ambulance,car,suv,other',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'nullable|string|max:255',
            'license_plate' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer|min:1',
            'features' => 'nullable|string',
            'pickup_location' => 'required|string',
            'pickup_latitude' => 'nullable|numeric',
            'pickup_longitude' => 'nullable|numeric',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive,rented',
            'base_fee' => 'required|numeric|min:0',
            'hourly_rate' => 'required|numeric|min:0',
            'per_km_rate' => 'required|numeric|min:0',
            'per_mile_rate' => 'nullable|numeric|min:0',
            'minimum_hours' => 'required|integer|min:1',
        ]);

        // Handle multiple photo uploads
        $photos = $vehicle->photos ?? [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('vehicles', 'public');
                $photos[] = $path;
            }
        }

        // Update vehicle listing
        $vehicle->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'vehicle_type' => $validated['vehicle_type'],
            'brand' => $validated['brand'],
            'model' => $validated['model'],
            'year' => $validated['year'],
            'color' => $validated['color'],
            'license_plate' => $validated['license_plate'],
            'capacity' => $validated['capacity'],
            'features' => $validated['features'],
            'pickup_location' => $validated['pickup_location'],
            'pickup_latitude' => $validated['pickup_latitude'],
            'pickup_longitude' => $validated['pickup_longitude'],
            'photos' => $photos,
            'status' => $validated['status'],
        ]);

        // Update or create pricing
        VehiclePricing::updateOrCreate(
            ['vehicle_id' => $vehicle->id],
            [
                'base_fee' => $validated['base_fee'],
                'hourly_rate' => $validated['hourly_rate'],
                'per_km_rate' => $validated['per_km_rate'],
                'per_mile_rate' => $validated['per_mile_rate'] ?? 0,
                'minimum_hours' => $validated['minimum_hours'],
            ]
        );

        return redirect()->route('vehicles.show', $vehicle)
            ->with('success', 'Vehicle listing updated successfully!');
    }

    /**
     * Remove the specified vehicle from storage.
     */
    public function destroy(VehicleListing $vehicle)
    {
        $this->authorize('delete', $vehicle);
        
        // Delete photos from storage
        if ($vehicle->photos) {
            foreach ($vehicle->photos as $photo) {
                Storage::disk('public')->delete($photo);
            }
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'Vehicle listing deleted successfully!');
    }

    /**
     * Browse all available vehicles (public).
     */
    public function browse(Request $request)
    {
        $query = VehicleListing::with('provider.user', 'pricing', 'ratings')
            ->where('status', 'active');

        // Filter by vehicle type
        if ($request->filled('vehicle_type')) {
            $query->where('vehicle_type', $request->vehicle_type);
        }

        // Search by location
        if ($request->filled('location')) {
            $query->where('pickup_location', 'like', '%' . $request->location . '%');
        }

        // Filter by capacity
        if ($request->filled('min_capacity')) {
            $query->where('capacity', '>=', $request->min_capacity);
        }

        // Sort by price or rating
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->join('vehicle_pricing', 'vehicle_listings.id', '=', 'vehicle_pricing.vehicle_id')
                        ->orderBy('vehicle_pricing.hourly_rate', 'asc');
                    break;
                case 'price_high':
                    $query->join('vehicle_pricing', 'vehicle_listings.id', '=', 'vehicle_pricing.vehicle_id')
                        ->orderBy('vehicle_pricing.hourly_rate', 'desc');
                    break;
                case 'newest':
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        $vehicles = $query->paginate(12);

        return view('vehicles.browse', compact('vehicles'));
    }

    /**
     * Show public vehicle details.
     */
    public function publicShow(VehicleListing $vehicle)
    {
        $vehicle->load('provider.user', 'pricing', 'availability', 'ratings');
        
        return view('vehicles.show', compact('vehicle'));
    }

    /**
     * Manage availability for a vehicle.
     */
    public function manageAvailability(Request $request, VehicleListing $vehicle)
    {
        $this->authorize('update', $vehicle);

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'dates' => 'required|array',
                'dates.*.date' => 'required|date',
                'dates.*.start_time' => 'required|date_format:H:i',
                'dates.*.end_time' => 'required|date_format:H:i|after:dates.*.start_time',
            ]);

            foreach ($validated['dates'] as $dateData) {
                VehicleAvailability::updateOrCreate(
                    [
                        'vehicle_id' => $vehicle->id,
                        'date' => $dateData['date'],
                    ],
                    [
                        'start_time' => $dateData['start_time'],
                        'end_time' => $dateData['end_time'],
                        'status' => 'available',
                    ]
                );
            }

            return redirect()->route('vehicles.show', $vehicle)
                ->with('success', 'Availability updated successfully!');
        }

        $availability = VehicleAvailability::where('vehicle_id', $vehicle->id)
            ->orderBy('date')
            ->get();

        return view('provider.vehicles.availability', compact('vehicle', 'availability'));
    }
}
