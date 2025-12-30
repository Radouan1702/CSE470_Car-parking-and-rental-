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
                ->whereIn('status', ['accepted', 'active', 'completed'])->count(),
            'rejected_requests' => ParkingRequest::whereIn('parking_id', $parkingListings->pluck('id'))
                ->where('status', 'rejected')->count(),
            'total_revenue' => $provider->getTotalEarnings(),
            'pending_earnings' => $provider->getPendingEarnings(),
            'monthly_revenue' => $provider->paymentTransactions()
                ->where('status', 'captured')
                ->whereMonth('processed_at', now()->month)
                ->whereYear('processed_at', now()->year)
                ->sum('amount'),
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
        $monthlyRevenue = $provider->paymentTransactions()
            ->where('status', 'captured')
            ->where('processed_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(processed_at, "%Y-%m") as month'),
                DB::raw('SUM(amount) as revenue'),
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
            ->sortByDesc(function($listing) use ($provider) {
                return $provider->paymentTransactions()
                    ->whereHas('parkingRequest', function($q) use ($listing) {
                        $q->where('parking_id', $listing->id);
                    })
                    ->where('status', 'captured')
                    ->sum('amount');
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
