<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\ParkingListing;
use App\Models\ParkingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display provider dashboard with statistics and recent activities.
     */
    public function index(): View
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            abort(403, 'You must be a provider to access this dashboard.');
        }

        // Get provider's parking listings
        $parkingListings = $provider->parkingListings()
            ->with(['pricing', 'requests'])
            ->withCount([
                'requests as total_requests',
                'requests as pending_requests' => function($q) {
                    $q->where('status', 'pending');
                },
                'requests as accepted_requests' => function($q) {
                    $q->where('status', 'accepted');
                }
            ])
            ->latest()
            ->get();

        // Calculate statistics
        $stats = [
            'total_listings' => $parkingListings->count(),
            'active_listings' => $parkingListings->where('status', 'active')->count(),
            'inactive_listings' => $parkingListings->where('status', 'inactive')->count(),
            'total_requests' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))->count(),
            'pending_requests' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->where('status', 'pending')->count(),
            'accepted_requests' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->where('status', 'accepted')->count(),
            'rejected_requests' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->where('status', 'rejected')->count(),
            'total_revenue' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->where('status', 'accepted')->sum('total_fare'),
            'monthly_revenue' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->where('status', 'accepted')
                ->whereMonth('created_at', now()->month)
                ->sum('total_fare'),
            'today_requests' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->whereDate('created_at', today())->count(),
        ];

        // Get recent booking requests (last 10)
        $recentRequests = ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
            ->with(['parking', 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Get monthly revenue chart data (last 6 months)
        $monthlyQuery = ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
            ->where('status', 'accepted')
            ->where('created_at', '>=', now()->subMonths(6));

        // Use DB-specific date formatting: SQLite uses strftime, MySQL uses DATE_FORMAT
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $dateExpr = "strftime('%Y-%m', created_at)";
        } else {
            $dateExpr = "DATE_FORMAT(created_at, '%Y-%m')";
        }

        $monthlyRevenue = $monthlyQuery
            ->select(
                DB::raw($dateExpr . ' as month'),
                DB::raw('SUM(total_fare) as revenue'),
                DB::raw('COUNT(*) as bookings')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Get requests by status for chart
        $requestsByStatus = ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Get top performing listings
        $topListings = $parkingListings
            ->sortByDesc(function($listing) {
                return $listing->requests->where('status', 'accepted')->sum('total_fare');
            })
            ->take(5);

        return view('provider.dashboard', compact(
            'provider',
            'stats',
            'parkingListings',
            'recentRequests',
            'monthlyRevenue',
            'requestsByStatus',
            'topListings'
        ));
    }
}
