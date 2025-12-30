<?php

namespace App\Http\Controllers;

use App\Models\Payout;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProviderEarningsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:provider');
    }

    /**
     * Show provider earnings dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $provider = $user->provider;

        // Calculate earnings
        $transactions = Transaction::where('provider_id', $provider->id)->get();

        $earned = (float) $transactions->where('status', 'completed')->sum('provider_amount');
        $payoutsSum = (float) Payout::where('provider_id', $provider->id)
            ->whereIn('status', ['completed', 'approved', 'processing'])
            ->sum('amount');

        $stats = [
            'total_earned' => $earned,
            'pending_balance' => max(0, $earned - $payoutsSum),
            'monthly_earnings' => $transactions->where('status', 'completed')
                ->where('completed_at', '>=', now()->startOfMonth())
                ->sum('provider_amount'),
            'total_bookings' => \App\Models\Booking::whereHas('parking', function($q) {
                $q->where('provider_id', Auth::user()->provider->id);
            })->count(),
            'completed_bookings' => \App\Models\Booking::whereHas('parking', function($q) {
                $q->where('provider_id', Auth::user()->provider->id);
            })->where('is_completed', true)->count(),
            'average_rating' => $user->ratingsReceived()->avg('overall_rating') ?? 0,
            'total_ratings' => $user->ratingsReceived()->count(),
        ];

        // Recent transactions
        $recentTransactions = $transactions->where('status', 'completed')
            ->sortByDesc('completed_at')
            ->take(10);

        // Recent payouts
        $recentPayouts = Payout::where('provider_id', $provider->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('earnings.dashboard', compact('stats', 'recentTransactions', 'recentPayouts'));
    }

    /**
     * Show transaction history
     */
    public function transactions(Request $request)
    {
        $provider = Auth::user()->provider;

        $transactions = Transaction::where('provider_id', $provider->id);

        // Filter by status
        if ($request->status) {
            $transactions->where('status', $request->status);
        }

        // Filter by date range
        if ($request->start_date) {
            $transactions->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $transactions->whereDate('created_at', '<=', $request->end_date);
        }

        // Search
        if ($request->search) {
            $transactions->where('transaction_id', 'like', '%' . $request->search . '%');
        }

        $transactions = $transactions->orderByDesc('created_at')->paginate(20);

        return view('earnings.transactions', compact('transactions'));
    }

    /**
     * Show payout requests
     */
    public function payouts(Request $request)
    {
        $provider = Auth::user()->provider;

        $payouts = Payout::where('provider_id', $provider->id);

        if ($request->status) {
            $payouts->where('status', $request->status);
        }

        $payouts = $payouts->orderByDesc('requested_at')->paginate(20);

        // Statistics
        $stats = [
            'pending' => Payout::where('provider_id', $provider->id)
                ->where('status', 'pending')->sum('amount'),
            'approved' => Payout::where('provider_id', $provider->id)
                ->where('status', 'approved')->sum('amount'),
            'completed' => Payout::where('provider_id', $provider->id)
                ->where('status', 'completed')->sum('amount'),
            'pending_count' => Payout::where('provider_id', $provider->id)
                ->where('status', 'pending')->count(),
        ];

        return view('earnings.payouts.index', compact('payouts', 'stats'));
    }

    /**
     * Show payout details
     */
    public function showPayout(Payout $payout)
    {
        if ($payout->provider_id !== Auth::user()->provider->id) {
            abort(403);
        }

        return view('earnings.payouts.show', compact('payout'));
    }

    /**
     * Request new payout
     */
    public function requestPayout(Request $request)
    {
        $user = Auth::user();
        $provider = $user->provider;

        // Validate request
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10',
            'payout_method' => 'required|in:bank_transfer,wallet,check',
            'bank_name' => 'required_if:payout_method,bank_transfer',
            'account_number' => 'required_if:payout_method,bank_transfer',
            'account_holder' => 'required_if:payout_method,bank_transfer',
            'routing_number' => 'nullable',
        ]);

        // Check if amount is available
        $earned = (float) Transaction::where('provider_id', $provider->id)
            ->where('status', 'completed')
            ->sum('provider_amount');

        $payoutsSum = (float) Payout::where('provider_id', $provider->id)
            ->whereIn('status', ['completed', 'approved', 'processing'])
            ->sum('amount');

        $availableBalance = max(0, $earned - $payoutsSum);

        if ($validated['amount'] > $availableBalance) {
            return redirect()->back()
                ->with('error', "Insufficient balance! Available: \${$availableBalance}");
        }

        // Create payout request
        $payout = Payout::create([
            'payout_id' => 'PAYOUT-' . time(),
            'provider_id' => $provider->id,
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'payout_method' => $validated['payout_method'],
            'bank_name' => $validated['bank_name'] ?? null,
            'account_number' => $validated['account_number'] ?? null,
            'account_holder' => $validated['account_holder'] ?? null,
            'routing_number' => $validated['routing_number'] ?? null,
            'requested_at' => now(),
        ]);

        return redirect()->route('earnings.payouts.show', $payout)
            ->with('success', 'Payout request submitted! It will be reviewed and processed soon.');
    }

    /**
     * Show earnings report/analytics
     */
    public function report(Request $request)
    {
        $provider = Auth::user()->provider;

        // Time period
        $period = $request->period ?? 'monthly'; // daily, weekly, monthly, yearly
        $startDate = match($period) {
            'daily' => now()->startOfDay(),
            'weekly' => now()->startOfWeek(),
            'monthly' => now()->startOfMonth(),
            'yearly' => now()->startOfYear(),
            default => now()->startOfMonth()
        };

        $transactions = Transaction::where('provider_id', $provider->id)
            ->where('status', 'completed')
            ->where('completed_at', '>=', $startDate)
            ->get();

        $report = [
            'total_transactions' => $transactions->count(),
            'total_earnings' => $transactions->sum('provider_amount'),
            'total_platform_fees' => $transactions->sum('platform_fee'),
            'average_transaction' => $transactions->avg('provider_amount') ?? 0,
            'period' => $period,
            'chart_data' => $this->getChartData($transactions, $period),
        ];

        // Breakdown by booking type
        $breakdown = [
            'hourly' => $transactions->filter(function($t) {
                return $t->booking->booking_type === 'hourly';
            })->sum('provider_amount'),
            'daily' => $transactions->filter(function($t) {
                return $t->booking->booking_type === 'daily';
            })->sum('provider_amount'),
            'monthly_rent' => $transactions->filter(function($t) {
                return $t->booking->booking_type === 'monthly';
            })->sum('provider_amount'),
        ];

        return view('earnings.report', compact('report', 'breakdown'));
    }

    /**
     * Helper to format chart data
     */
    private function getChartData($transactions, $period)
    {
        // Group transactions by period
        return $transactions->groupBy(function($transaction) use ($period) {
            return match($period) {
                'daily' => $transaction->completed_at->format('H:00'),
                'weekly' => $transaction->completed_at->format('D'),
                'monthly' => $transaction->completed_at->format('M d'),
                'yearly' => $transaction->completed_at->format('M'),
                default => $transaction->completed_at->format('M d')
            };
        })->map(function($group) {
            return $group->sum('provider_amount');
        });
    }
}
