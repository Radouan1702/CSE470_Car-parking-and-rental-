<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParkingListing;
use App\Models\ParkingRequest;
use App\Models\User;
use App\Models\Provider;
use App\Models\Dispute;
use App\Models\PlatformFee;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParkingAdminController extends Controller
{
    /**
     * Display all parking listings for admin review.
     */
    public function index(Request $request): View
    {
        $query = ParkingListing::with(['provider.user', 'pricing'])
            ->withCount(['requests as pending_requests_count' => function($q) {
                $q->where('status', 'pending');
            }]);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by provider
        if ($request->filled('provider')) {
            $query->whereHas('provider.user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->provider . '%')
                  ->orWhere('email', 'like', '%' . $request->provider . '%');
            });
        }

        $parkingListings = $query->latest()->paginate(15);

        $stats = [
            'total' => ParkingListing::count(),
            'active' => ParkingListing::where('status', 'active')->count(),
            'inactive' => ParkingListing::where('status', 'inactive')->count(),
            'total_requests' => ParkingRequest::count(),
            'pending_requests' => ParkingRequest::where('status', 'pending')->count(),
        ];

        return view('admin.parking.index', compact('parkingListings', 'stats'));
    }

    /**
     * Display all booking requests for admin monitoring.
     */
    public function requests(Request $request): View
    {
        $query = ParkingRequest::with(['parking.provider.user', 'user'])
            ->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to . ' 23:59:59');
        }

        $bookingRequests = $query->paginate(20);

        $stats = [
            'total' => ParkingRequest::count(),
            'pending' => ParkingRequest::where('status', 'pending')->count(),
            'accepted' => ParkingRequest::where('status', 'accepted')->count(),
            'rejected' => ParkingRequest::where('status', 'rejected')->count(),
            'total_revenue' => ParkingRequest::where('status', 'accepted')->sum('total_fare'),
        ];

        return view('admin.parking.requests', compact('bookingRequests', 'stats'));
    }

    /**
     * Display statistics dashboard.
     */
    public function dashboard(): View
    {
        // Parking & Listing Stats
        $stats = [
            // Users
            'total_users' => User::where('role_id', 3)->count(),
            'verified_users' => User::where('role_id', 3)->where('is_verified', true)->count(),
            'suspended_users' => User::where('is_suspended', true)->count(),

            // Listings
            'total_parkings' => ParkingListing::count(),
            'active_parkings' => ParkingListing::where('status', 'active')->count(),
            'pending_listings' => ParkingListing::where('approval_status', 'pending')->count(),
            'listings_with_complaints' => ParkingListing::where('complaint_count', '>', 0)->count(),

            // Providers
            'total_providers' => Provider::count(),
            'approved_providers' => Provider::where('verification_status', 'approved')->count(),
            'pending_providers' => Provider::where('verification_status', 'pending')->count(),

            // Requests
            'total_requests' => ParkingRequest::count(),
            'pending_requests' => ParkingRequest::where('status', 'pending')->count(),
            'accepted_requests' => ParkingRequest::where('status', 'accepted')->count(),

            // Disputes
            'total_disputes' => Dispute::count(),
            'open_disputes' => Dispute::where('status', 'open')->count(),
            'under_review_disputes' => Dispute::where('status', 'under_review')->count(),
            'resolved_disputes' => Dispute::where('status', 'resolved')->count(),

            // Revenue
            'total_revenue' => ParkingRequest::where('status', 'accepted')->sum('total_fare'),
            'monthly_revenue' => ParkingRequest::where('status', 'accepted')
                ->whereMonth('created_at', now()->month)
                ->sum('total_fare'),

            // Platform Fee
            'current_commission_percentage' => PlatformFee::getActiveCommissionPercentage(),
        ];

        // Recent activities
        $recentRequests = ParkingRequest::with(['parking.provider.user', 'user'])
            ->latest()
            ->take(10)
            ->get();

        $recentParkings = ParkingListing::with(['provider.user'])
            ->latest()
            ->take(5)
            ->get();

        $recentDisputes = Dispute::with(['user', 'provider.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.parking.dashboard', compact('stats', 'recentRequests', 'recentParkings', 'recentDisputes'));
    }
}
