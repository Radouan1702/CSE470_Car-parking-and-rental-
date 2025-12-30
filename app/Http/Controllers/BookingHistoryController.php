<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Rating;
use App\Models\Transaction;
use App\Models\PlatformFee;
use App\Models\Notification as AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingHistoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display booking history with filters
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Booking::query();

        // If user is provider, show their bookings as provider
        if ($user->isProvider()) {
            $query->whereHas('parking', function($q) {
                $q->where('provider_id', Auth::user()->provider->id);
            });
        } else {
            // Otherwise show bookings as renter
            $query->where('user_id', Auth::id());
        }

        // Filter by status
        if ($request->status) {
            match($request->status) {
                'upcoming' => $query->where('check_in_date', '>', now())
                    ->where('is_cancelled', false),
                'completed' => $query->where('is_completed', true),
                'cancelled' => $query->where('is_cancelled', true),
                default => null
            };
        }

        // Search
        if ($request->search) {
            $query->whereHas('parking', function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            })->orWhereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $bookings = $query->orderByDesc('created_at')->paginate(15);

        // Statistics
        $stats = [
            'total' => Booking::where(function($q) use ($user) {
                if ($user->isProvider()) {
                    $q->whereHas('parking', function($sq) {
                        $sq->where('provider_id', Auth::user()->provider->id);
                    });
                } else {
                    $q->where('user_id', Auth::id());
                }
            })->count(),
            'upcoming' => Booking::where(function($q) use ($user) {
                if ($user->isProvider()) {
                    $q->whereHas('parking', function($sq) {
                        $sq->where('provider_id', Auth::user()->provider->id);
                    });
                } else {
                    $q->where('user_id', Auth::id());
                }
            })->where('check_in_date', '>', now())
                ->where('is_cancelled', false)->count(),
            'completed' => Booking::where(function($q) use ($user) {
                if ($user->isProvider()) {
                    $q->whereHas('parking', function($sq) {
                        $sq->where('provider_id', Auth::user()->provider->id);
                    });
                } else {
                    $q->where('user_id', Auth::id());
                }
            })->where('is_completed', true)->count(),
            'cancelled' => Booking::where(function($q) use ($user) {
                if ($user->isProvider()) {
                    $q->whereHas('parking', function($sq) {
                        $sq->where('provider_id', Auth::user()->provider->id);
                    });
                } else {
                    $q->where('user_id', Auth::id());
                }
            })->where('is_cancelled', true)->count(),
        ];

        return view('booking-history.index', compact('bookings', 'stats'));
    }

    /**
     * Show booking details
     */
    public function show(Booking $booking)
    {
        $user = Auth::user();

        // Check authorization
        if ($user->isProvider()) {
            $this->authorize('viewByProvider', $booking);
        } else {
            $this->authorize('view', $booking);
        }

        // Get ratings if any
        $userRating = Rating::where('booking_id', $booking->id)
            ->where('reviewer_id', $user->id)->first();
        $partnerRating = Rating::where('booking_id', $booking->id)
            ->where('reviewer_id', '!=', $user->id)->first();

        return view('booking-history.show', compact('booking', 'userRating', 'partnerRating'));
    }

    /**
     * Cancel booking
     */
    public function cancel(Booking $booking, Request $request)
    {
        $user = Auth::user();

        // Check if user can cancel
        if ($user->isProvider()) {
            $this->authorize('updateByProvider', $booking);
        } else {
            $this->authorize('update', $booking);
        }

        // Check if cancellation is allowed
        if ($booking->is_cancelled) {
            return redirect()->back()->with('error', 'Booking is already cancelled!');
        }

        if ($booking->check_in_date <= now()) {
            return redirect()->back()->with('error', 'Cannot cancel ongoing or past bookings!');
        }

        $validated = $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        $booking->update([
            'is_cancelled' => true,
            'cancelled_at' => now(),
            'cancellation_reason' => $validated['reason']
        ]);

        // Process refund (simplified - in real app would use payment gateway)
        if ($booking->transaction) {
            $booking->transaction->processRefund();
        }

        return redirect()->route('booking-history.show', $booking)
            ->with('success', 'Booking cancelled successfully! Refund will be processed.');
    }

    /**
     * Complete booking
     */
    public function complete(Booking $booking)
    {
        $user = Auth::user();

        if ($user->isProvider()) {
            $this->authorize('updateByProvider', $booking);
        } else {
            $this->authorize('update', $booking);
        }

        // Check if already completed
        if ($booking->is_completed) {
            return redirect()->back()->with('error', 'Booking is already completed!');
        }

        $booking->update([
            'is_completed' => true,
            'completed_at' => now()
        ]);

        // Process payment after service completion (Feature #19)
        // In this project we record a completed transaction (gateway integration can be added later).
        $existingTxn = Transaction::where('booking_id', $booking->id)
            ->where('type', 'booking')
            ->first();

        if (!$existingTxn) {
            $commissionPct = PlatformFee::getActiveCommissionPercentage();
            $amount = (float) $booking->total_fare;
            $platformFee = round($amount * ($commissionPct / 100), 2);
            $providerAmount = round($amount - $platformFee, 2);

            $paymentMethodId = $booking->user?->primaryPaymentMethod()?->id;

            $txn = Transaction::create([
                'transaction_id' => 'TXN-' . now()->format('YmdHis') . '-' . random_int(1000, 9999),
                'user_id' => $booking->user_id,
                'provider_id' => $booking->parking->provider_id,
                'booking_id' => $booking->id,
                'type' => 'booking',
                'amount' => $amount,
                'platform_fee' => $platformFee,
                'provider_amount' => $providerAmount,
                'tax' => 0,
                'currency' => 'USD',
                'payment_method_id' => $paymentMethodId,
                'payment_gateway' => null,
                'gateway_transaction_id' => null,
                'status' => 'completed',
                'completed_at' => now(),
                'description' => "Completed booking payment for booking #{$booking->id}",
                'metadata' => [
                    'commission_percentage' => $commissionPct,
                ],
            ]);

            // In-app notifications (Feature #21)
            AppNotification::createNotification(
                $booking->user_id,
                'payment_completed',
                'Payment processed',
                "Your payment of \${$txn->amount} has been recorded for booking #{$booking->id}.",
                [
                    'icon' => 'fas fa-credit-card',
                    'color' => 'success',
                    'action_url' => route('booking-history.show', $booking),
                    'action_label' => 'View Booking',
                ]
            );

            $providerUserId = $booking->parking->provider?->user_id;
            if ($providerUserId) {
                AppNotification::createNotification(
                    $providerUserId,
                    'earning_added',
                    'Earnings updated',
                    "You earned \${$txn->provider_amount} from booking #{$booking->id}.",
                    [
                        'icon' => 'fas fa-wallet',
                        'color' => 'info',
                        'action_url' => route('earnings.dashboard'),
                        'action_label' => 'View Earnings',
                    ]
                );
            }
        }

        return redirect()->route('booking-history.show', $booking)
            ->with('success', 'Booking marked as completed! You can now leave a rating.');
    }
}
