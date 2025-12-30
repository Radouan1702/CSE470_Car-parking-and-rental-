<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\ParkingRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class RatingController extends Controller
{
    use AuthorizesRequests;
    /**
     * Show the rating form for a completed booking
     */
    public function create($bookingId, $bookingType)
    {
        $this->authorize('rate', [Rating::class, $bookingId, $bookingType]);

        if ($bookingType === 'parking') {
            $booking = ParkingRequest::with('parking.provider.user')->findOrFail($bookingId);
        } else {
            // For rental when implemented
            abort(404, 'Booking type not found');
        }

        // Check if already rated
        $existingRating = Rating::where('booking_id', $bookingId)
            ->where('rater_id', Auth::id())
            ->where('booking_type', $bookingType)
            ->first();

        if ($existingRating) {
            return redirect()->route('bookings.show', ['booking' => $bookingId])
                ->with('info', 'You have already rated this booking.');
        }

        $ratee = $bookingType === 'parking' 
            ? $booking->parking->provider->user 
            : null;

        return view('ratings.create', [
            'booking' => $booking,
            'bookingType' => $bookingType,
            'bookingId' => $bookingId,
            'ratee' => $ratee,
        ]);
    }

    /**
     * Store the rating in database
     */
    public function store(Request $request, $bookingId, $bookingType)
    {
        $this->authorize('rate', [Rating::class, $bookingId, $bookingType]);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
            'on_time' => 'nullable|boolean',
            'cleanliness' => 'nullable|boolean',
            'condition' => 'nullable|boolean',
            'communication' => 'nullable|boolean',
            'vehicle_condition' => 'nullable|boolean',
            'punctuality' => 'nullable|boolean',
            'customer_behavior' => 'nullable|boolean',
            'left_clean' => 'nullable|boolean',
        ]);

        if ($bookingType === 'parking') {
            $booking = ParkingRequest::with('parking.provider.user')->findOrFail($bookingId);
            $ratee = $booking->parking->provider->user;
        } else {
            abort(404, 'Booking type not found');
        }

        // Create rating
        $rating = Rating::create([
            'booking_id' => $bookingId,
            'booking_type' => $bookingType,
            'rater_id' => Auth::id(),
            'ratee_id' => $ratee->id,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'on_time' => $validated['on_time'] ?? null,
            'cleanliness' => $validated['cleanliness'] ?? null,
            'condition' => $validated['condition'] ?? null,
            'communication' => $validated['communication'] ?? null,
            'vehicle_condition' => $validated['vehicle_condition'] ?? null,
            'punctuality' => $validated['punctuality'] ?? null,
            'customer_behavior' => $validated['customer_behavior'] ?? null,
            'left_clean' => $validated['left_clean'] ?? null,
        ]);

        \Log::info('Rating created successfully', ['rating_id' => $rating->id, 'booking_id' => $bookingId]);

        return redirect()->route('bookings.show', ['booking' => $bookingId])
            ->with('success', 'You have successfully rated ' . $ratee->name . '! Thank you for your feedback.');
    }

    /**
     * Show ratings for a user profile
     */
    public function userRatings($userId)
    {
        $user = User::findOrFail($userId);
        $ratings = $user->ratingsReceived()->with('rater', 'parkingRequest')->paginate(10);
        
        $averageRating = $user->getAverageRating();
        $totalRatings = $user->getRatingsCount();

        // Calculate rating distribution
        $ratingDistribution = $user->ratingsReceived()
            ->selectRaw('rating, COUNT(*) as count')
            ->groupBy('rating')
            ->pluck('count', 'rating')
            ->toArray();

        return view('ratings.user-ratings', [
            'user' => $user,
            'ratings' => $ratings,
            'averageRating' => $averageRating,
            'totalRatings' => $totalRatings,
            'ratingDistribution' => $ratingDistribution,
        ]);
    }

    /**
     * Show the rating edit form
     */
    public function edit(Rating $rating)
    {
        $this->authorize('update', $rating);

        return view('ratings.edit', [
            'rating' => $rating,
        ]);
    }

    /**
     * Update the rating
     */
    public function update(Request $request, Rating $rating)
    {
        $this->authorize('update', $rating);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
            'on_time' => 'nullable|boolean',
            'cleanliness' => 'nullable|boolean',
            'condition' => 'nullable|boolean',
            'communication' => 'nullable|boolean',
            'vehicle_condition' => 'nullable|boolean',
            'punctuality' => 'nullable|boolean',
            'customer_behavior' => 'nullable|boolean',
            'left_clean' => 'nullable|boolean',
        ]);

        $rating->update($validated);

        return redirect()->route('ratings.user-ratings', ['userId' => $rating->ratee_id])
            ->with('success', 'Rating updated successfully!');
    }

    /**
     * Delete the rating
     */
    public function destroy(Rating $rating)
    {
        $this->authorize('delete', $rating);

        $rating->delete();

        return back()->with('success', 'Rating deleted successfully!');
    }

    /**
     * Show provider's bookings ready for rating
     */
    public function providerBookings()
    {
        $provider = Auth::user()->provider;
        if (!$provider) {
            return redirect()->route('provider.create')
                ->with('error', 'You must be a provider to access this page.');
        }

        // Get all bookings from provider's parking listings
        $bookings = ParkingRequest::whereHas('parking', function ($query) use ($provider) {
            $query->where('provider_id', $provider->id);
        })
        ->with('user', 'parking.provider.user')
        ->orderBy('updated_at', 'desc')
        ->get();

        $allCount = $bookings->count();
        $completedCount = $bookings->where('status', 'completed')->count();
        $activeCount = $bookings->where('status', 'active')->count();
        $pendingCount = $bookings->where('status', 'pending')->count();
        $acceptedCount = $bookings->where('status', 'accepted')->count();
        $cancelledCount = $bookings->where('status', 'rejected')->count();

        return view('provider.bookings.index', [
            'bookings' => $bookings,
            'allCount' => $allCount,
            'completedCount' => $completedCount,
            'activeCount' => $activeCount,
            'pendingCount' => $pendingCount,
            'acceptedCount' => $acceptedCount,
            'cancelledCount' => $cancelledCount,
        ]);
    }

    /**
     * Show the provider rating form for a customer
     */
    public function providerCreate($bookingId, $bookingType)
    {
        $this->authorize('rateAsProvider', [Rating::class, $bookingId, $bookingType]);

        if ($bookingType === 'parking') {
            $booking = ParkingRequest::with('user')->findOrFail($bookingId);
        } else {
            abort(404, 'Booking type not found');
        }

        // Check if provider already rated this customer
        $existingRating = Rating::where('booking_id', $bookingId)
            ->where('rater_id', Auth::id())
            ->where('booking_type', $bookingType)
            ->first();

        if ($existingRating) {
            return redirect()->route('provider.bookings.index')
                ->with('info', 'You have already rated this customer.');
        }

        return view('provider.ratings.create', [
            'booking' => $booking,
            'bookingType' => $bookingType,
            'bookingId' => $bookingId,
        ]);
    }

    /**
     * Store provider's rating of a customer
     */
    public function providerStore(Request $request, $bookingId, $bookingType)
    {
        $this->authorize('rateAsProvider', [Rating::class, $bookingId, $bookingType]);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
            'on_time' => 'nullable|boolean',
            'cleanliness' => 'nullable|boolean',
            'condition' => 'nullable|boolean',
            'communication' => 'nullable|boolean',
            'vehicle_condition' => 'nullable|boolean',
            'punctuality' => 'nullable|boolean',
            'customer_behavior' => 'nullable|boolean',
            'left_clean' => 'nullable|boolean',
        ]);

        if ($bookingType === 'parking') {
            $booking = ParkingRequest::findOrFail($bookingId);
        } else {
            abort(404, 'Booking type not found');
        }

        // Create rating
        $rating = Rating::create([
            'booking_id' => $bookingId,
            'booking_type' => $bookingType,
            'rater_id' => Auth::id(),
            'ratee_id' => $booking->user_id,
            'rating' => $validated['rating'],
            'review' => $validated['review'] ?? null,
            'on_time' => $validated['on_time'] ?? null,
            'cleanliness' => $validated['cleanliness'] ?? null,
            'condition' => $validated['condition'] ?? null,
            'communication' => $validated['communication'] ?? null,
            'vehicle_condition' => $validated['vehicle_condition'] ?? null,
            'punctuality' => $validated['punctuality'] ?? null,
            'customer_behavior' => $validated['customer_behavior'] ?? null,
            'left_clean' => $validated['left_clean'] ?? null,
        ]);

        return redirect()->route('provider.bookings.index')
            ->with('success', 'Thank you for rating this customer!');
    }
}
