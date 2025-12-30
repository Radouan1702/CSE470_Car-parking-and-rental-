<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's ratings given
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $ratings = $user->ratingsGiven();

        if ($request->type) {
            $ratings->where('type', $request->type);
        }

        $ratings = $ratings->orderByDesc('created_at')->paginate(12);

        // Get statistics
        $stats = [
            'total' => $user->ratingsGiven()->count(),
            'average' => $user->ratingsGiven()->avg('overall_rating') ?? 0,
            'helpful_count' => $user->ratingsGiven()->where('is_helpful', true)->count(),
        ];

        // Get ratings received if provider
        if ($user->isProvider()) {
            $receivedRatings = $user->ratingsReceived()->orderByDesc('created_at')->paginate(12);
            $receivedStats = [
                'total' => $user->ratingsReceived()->count(),
                'average' => $user->ratingsReceived()->avg('overall_rating') ?? 0,
                'five_star' => $user->ratingsReceived()->where('overall_rating', '>=', 4.5)->count(),
                'one_star' => $user->ratingsReceived()->where('overall_rating', '<', 2)->count(),
            ];
            return view('ratings.index-provider', compact('ratings', 'receivedRatings', 'stats', 'receivedStats'));
        }

        return view('ratings.index', compact('ratings', 'stats'));
    }

    /**
     * Show rating details
     */
    public function show(Rating $rating)
    {
        // Check authorization
        if (Auth::id() !== $rating->reviewer_id && Auth::id() !== $rating->reviewee_id) {
            abort(403);
        }

        return view('ratings.show', compact('rating'));
    }

    /**
     * Create new rating for completed booking
     */
    public function create(Booking $booking)
    {
        $user = Auth::user();

        // Check if booking is completed
        if (!$booking->is_completed) {
            return redirect()->back()->with('error', 'Booking must be completed before rating!');
        }

        // Check if already rated
        $existingRating = Rating::where('booking_id', $booking->id)
            ->where('reviewer_id', $user->id)->first();

        if ($existingRating) {
            return redirect()->route('ratings.show', $existingRating)
                ->with('info', 'You have already rated this booking!');
        }

        // Determine rating type
        if ($user->isProvider()) {
            $type = 'user';
        } else {
            $type = 'provider';
        }

        return view('ratings.create', compact('booking', 'type'));
    }

    /**
     * Store rating
     */
    public function store(Booking $booking, Request $request)
    {
        $user = Auth::user();

        // Validation
        $validated = $request->validate([
            'cleanliness' => 'nullable|integer|between:1,5',
            'condition' => 'nullable|integer|between:1,5',
            'location' => 'nullable|integer|between:1,5',
            'communication' => 'required|integer|between:1,5',
            'punctuality' => 'nullable|integer|between:1,5',
            'overall_rating' => 'required|numeric|between:1,5',
            'review_text' => 'nullable|string|max:1000',
            'photos' => 'nullable|array|max:5',
            'positive_tags' => 'nullable|array',
            'negative_tags' => 'nullable|array',
        ]);

        // Determine who is being rated
        if ($user->isProvider()) {
            $revieweeId = $booking->user_id;
            $type = 'user';
        } else {
            $revieweeId = $booking->parking->provider->user_id;
            $type = 'provider';
        }

        // Create rating
        $rating = Rating::create([
            'reviewer_id' => $user->id,
            'reviewee_id' => $revieweeId,
            'booking_id' => $booking->id,
            'type' => $type,
            'cleanliness' => $validated['cleanliness'] ?? null,
            'condition' => $validated['condition'] ?? null,
            'location' => $validated['location'] ?? null,
            'communication' => $validated['communication'],
            'punctuality' => $validated['punctuality'] ?? null,
            'overall_rating' => $validated['overall_rating'],
            'review_text' => $validated['review_text'] ?? null,
            'photos' => $validated['photos'] ?? null,
            'positive_tags' => $validated['positive_tags'] ?? null,
            'negative_tags' => $validated['negative_tags'] ?? null,
        ]);

        // Send notification
        \App\Models\Notification::notifyRatingReceived($rating);

        return redirect()->route('ratings.show', $rating)
            ->with('success', 'Rating submitted successfully!');
    }

    /**
     * Edit rating (only before partner replies)
     */
    public function edit(Rating $rating)
    {
        if (Auth::id() !== $rating->reviewer_id) {
            abort(403);
        }

        return view('ratings.edit', compact('rating'));
    }

    /**
     * Update rating
     */
    public function update(Rating $rating, Request $request)
    {
        if (Auth::id() !== $rating->reviewer_id) {
            abort(403);
        }

        $validated = $request->validate([
            'cleanliness' => 'nullable|integer|between:1,5',
            'condition' => 'nullable|integer|between:1,5',
            'location' => 'nullable|integer|between:1,5',
            'communication' => 'required|integer|between:1,5',
            'punctuality' => 'nullable|integer|between:1,5',
            'overall_rating' => 'required|numeric|between:1,5',
            'review_text' => 'nullable|string|max:1000',
            'positive_tags' => 'nullable|array',
            'negative_tags' => 'nullable|array',
        ]);

        $rating->update($validated);

        return redirect()->route('ratings.show', $rating)
            ->with('success', 'Rating updated successfully!');
    }

    /**
     * Mark rating as helpful
     */
    public function markHelpful(Rating $rating)
    {
        if (Auth::id() === $rating->reviewer_id) {
            return redirect()->back()->with('error', 'You cannot mark your own rating as helpful!');
        }

        $rating->markAsHelpful();

        return redirect()->back()->with('success', 'Rating marked as helpful!');
    }

    /**
     * Flag rating (spam/inappropriate)
     */
    public function flag(Rating $rating, Request $request)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:200'
        ]);

        $rating->flag($validated['reason']);

        return redirect()->back()->with('success', 'Rating flagged for review!');
    }

    /**
     * Delete rating
     */
    public function destroy(Rating $rating)
    {
        if (Auth::id() !== $rating->reviewer_id) {
            abort(403);
        }

        $rating->delete();

        return redirect()->route('ratings.index')
            ->with('success', 'Rating deleted successfully!');
    }
}
