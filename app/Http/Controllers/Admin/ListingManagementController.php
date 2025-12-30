<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParkingListing;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ListingManagementController extends Controller
{
    /**
     * Display all listings.
     */
    public function index(Request $request): View
    {
        $query = ParkingListing::with(['provider.user', 'pricing']);

        // Filter by approval status
        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by complaint count
        if ($request->filled('complaints')) {
            $query->where('complaint_count', '>=', $request->complaints);
        }

        // Search by title or provider
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('provider.user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
        }

        $listings = $query->latest()->paginate(15);

        $stats = [
            'total' => ParkingListing::count(),
            'pending' => ParkingListing::where('approval_status', 'pending')->count(),
            'approved' => ParkingListing::where('approval_status', 'approved')->count(),
            'rejected' => ParkingListing::where('approval_status', 'rejected')->count(),
            'under_review' => ParkingListing::where('approval_status', 'under_review')->count(),
            'with_complaints' => ParkingListing::where('complaint_count', '>', 0)->count(),
        ];

        return view('admin.listings.index', compact('listings', 'stats'));
    }

    /**
     * Show listing details.
     */
    public function show(ParkingListing $listing): View
    {
        $listing->load(['provider.user', 'pricing', 'availability', 'requests']);
        return view('admin.listings.show', compact('listing'));
    }

    /**
     * Approve a listing.
     */
    public function approve(ParkingListing $listing, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $listing->approve($request->notes ?? null);

        return redirect()->route('admin.listings.show', $listing)
            ->with('success', 'Listing approved successfully.');
    }

    /**
     * Reject a listing.
     */
    public function reject(ParkingListing $listing, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $listing->reject($request->notes);

        return redirect()->route('admin.listings.show', $listing)
            ->with('success', 'Listing rejected successfully.');
    }

    /**
     * Mark listing as under review.
     */
    public function markUnderReview(ParkingListing $listing): RedirectResponse
    {
        $listing->update(['approval_status' => 'under_review']);

        return redirect()->route('admin.listings.show', $listing)
            ->with('success', 'Listing marked as under review.');
    }

    /**
     * Delete a listing.
     */
    public function destroy(ParkingListing $listing): RedirectResponse
    {
        $title = $listing->title;
        $listing->delete();

        return redirect()->route('admin.listings.index')
            ->with('success', "Listing '{$title}' removed successfully.");
    }

    /**
     * Display all vehicles for admin review.
     */
    public function vehicleIndex(Request $request): View
    {
        $query = Vehicle::with(['provider.user']);

        // Filter by approval status
        if ($request->filled('approval_status')) {
            $query->where('approval_status', $request->approval_status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhereHas('provider.user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
        }

        $vehicles = $query->latest()->paginate(15);

        $stats = [
            'total' => Vehicle::count(),
            'pending' => Vehicle::where('approval_status', 'pending')->count(),
            'approved' => Vehicle::where('approval_status', 'approved')->count(),
            'rejected' => Vehicle::where('approval_status', 'rejected')->count(),
        ];

        return view('admin.vehicles.index', compact('vehicles', 'stats'));
    }

    /**
     * Show vehicle details.
     */
    public function vehicleShow(Vehicle $vehicle): View
    {
        $vehicle->load(['provider.user']);
        return view('admin.vehicles.show', compact('vehicle'));
    }

    /**
     * Approve a vehicle.
     */
    public function vehicleApprove(Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update(['approval_status' => 'approved']);

        return redirect()->route('admin.vehicles.show', $vehicle)
            ->with('success', 'Vehicle approved successfully.');
    }

    /**
     * Reject a vehicle.
     */
    public function vehicleReject(Vehicle $vehicle, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $vehicle->update(['approval_status' => 'rejected']);

        return redirect()->route('admin.vehicles.show', $vehicle)
            ->with('success', 'Vehicle rejected successfully.');
    }
}
