<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkingListing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParkingSearchController extends Controller
{
    /**
     * Search parking spaces with filters.
     * 
     * Query Parameters:
     * - location: string (search in address)
     * - car_type: small|medium|large
     * - date: Y-m-d (check availability)
     * - start_time: H:i
     * - end_time: H:i
     * - min_price: float
     * - max_price: float
     * - status: active|inactive
     * - per_page: int (default: 15)
     */
    public function search(Request $request): JsonResponse
    {
        $query = ParkingListing::query()
            ->with(['pricing', 'provider.user', 'availability'])
            ->where('status', 'active');

        // Filter by location
        if ($request->filled('location')) {
            $location = $request->location;
            $query->where(function($q) use ($location) {
                $q->where('title', 'like', "%{$location}%")
                  ->orWhere('full_address', 'like', "%{$location}%")
                  ->orWhere('description', 'like', "%{$location}%");
            });
        }

        // Filter by car type (check if pricing exists)
        if ($request->filled('car_type')) {
            $query->whereHas('pricing', function($q) use ($request) {
                $q->where('car_type', $request->car_type);
            });
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->whereHas('pricing', function($q) use ($request) {
                $q->where('hourly_rate', '>=', $request->min_price);
            });
        }

        if ($request->filled('max_price')) {
            $query->whereHas('pricing', function($q) use ($request) {
                $q->where('hourly_rate', '<=', $request->max_price);
            });
        }

        // Filter by availability on specific date/time
        if ($request->filled(['date', 'start_time', 'end_time'])) {
            $query->whereHas('availability', function($q) use ($request) {
                $q->where('date', $request->date)
                  ->where('start_time', '<=', $request->start_time)
                  ->where('end_time', '>=', $request->end_time);
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'price') {
            // Sort by minimum price
            $query->withMin('pricing', 'hourly_rate')
                  ->orderBy('pricing_min_hourly_rate', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $perPage = min($request->get('per_page', 15), 100); // Max 100 per page
        $parkingListings = $query->paginate($perPage);

        return response()->json($parkingListings);
    }

    /**
     * Get single parking details.
     */
    public function show(ParkingListing $parking): JsonResponse
    {
        $parking->load([
            'pricing',
            'provider.user',
            'availability' => function($query) {
                $query->where('date', '>=', now()->format('Y-m-d'))
                      ->orderBy('date')
                      ->orderBy('start_time');
            }
        ]);

        return response()->json([
            'id' => $parking->id,
            'title' => $parking->title,
            'description' => $parking->description,
            'address' => $parking->full_address,
            'photo_url' => $parking->photo_path ? asset('storage/' . $parking->photo_path) : null,
            'status' => $parking->status,
            'provider' => [
                'name' => $parking->provider->user->name,
                'email' => $parking->provider->user->email,
                'phone' => $parking->provider->user->phone,
            ],
            'pricing' => $parking->pricing->map(function($price) {
                return [
                    'car_type' => $price->car_type,
                    'hourly_rate' => (float) $price->hourly_rate,
                ];
            }),
            'availability' => $parking->availability->map(function($slot) {
                return [
                    'date' => $slot->date,
                    'start_time' => $slot->start_time,
                    'end_time' => $slot->end_time,
                ];
            }),
            'created_at' => $parking->created_at,
        ]);
    }

    /**
     * Get parking availability only.
     */
    public function availability(ParkingListing $parking): JsonResponse
    {
        $availability = $parking->availability()
            ->where('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date');

        return response()->json($availability);
    }

    /**
     * Get parking pricing only.
     */
    public function pricing(ParkingListing $parking): JsonResponse
    {
        $pricing = $parking->pricing()
            ->get()
            ->map(function($price) {
                return [
                    'car_type' => $price->car_type,
                    'hourly_rate' => (float) $price->hourly_rate,
                ];
            });

        return response()->json($pricing);
    }
}
