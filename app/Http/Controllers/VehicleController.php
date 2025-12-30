<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function create()
    {
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vehicle_type' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'capacity' => 'required|integer|min:1',
            'pickup_location' => 'nullable|string|max:255',
            'base_fee' => 'nullable|numeric|min:0',
            'hourly_rate' => 'nullable|numeric|min:0',
            'per_km_rate' => 'nullable|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('vehicles', 'public');
        }
        Vehicle::create([
            'provider_id' => auth()->id(),
            'vehicle_type' => $validated['vehicle_type'],
            'model' => $validated['model'],
            'capacity' => $validated['capacity'],
            'pickup_location' => $validated['pickup_location'] ?? null,
            'base_fee' => $validated['base_fee'] ?? 0,
            'hourly_rate' => $validated['hourly_rate'] ?? 0,
            'per_km_rate' => $validated['per_km_rate'] ?? 0,
            'photo' => $photoPath,
        ]);

        return back()->with('success', 'Vehicle added successfully!!');
    }

    public function browse(Request $request)
{
    $vehicleType = $request->query('vehicle_type');

    // Get distinct vehicle types from provider-added vehicles
    $allTypes = Vehicle::select('vehicle_type')->distinct()->pluck('vehicle_type');

    // FIRST LOAD → show nothing
    if (!$vehicleType) {
        $vehicles = collect();
    }
    // ALL selected
    elseif ($vehicleType === 'all') {
        $vehicles = Vehicle::all();
    }
    // Specific type selected
    else {
        $vehicles = Vehicle::where('vehicle_type', $vehicleType)->get();
    }

    return view('user_rentals.browse', compact('vehicles', 'vehicleType', 'allTypes'));
}


}
