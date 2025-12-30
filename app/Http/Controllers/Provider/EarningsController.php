<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\PayoutRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EarningsController extends Controller
{
    /**
     * Display provider earnings dashboard.
     */
    public function index(): View
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            abort(403, 'You must be a provider to access this page.');
        }

        $totalEarnings = $provider->getTotalEarnings();
        $totalPaidOut = $provider->getTotalPaidOut();
        $availableBalance = $provider->getAvailableBalance();
        $pendingEarnings = $provider->getPendingEarnings();
        $projectedEarnings = $provider->getProjectedEarnings();

        // Get recent transactions
        $transactions = $provider->paymentTransactions()
            ->with(['parkingRequest.parking', 'user'])
            ->where('status', 'captured')
            ->latest()
            ->paginate(10);

        // Get payout requests
        $payoutRequests = $provider->payoutRequests()
            ->latest()
            ->paginate(10);

        return view('provider.earnings.index', compact(
            'totalEarnings',
            'totalPaidOut',
            'availableBalance',
            'pendingEarnings',
            'projectedEarnings',
            'transactions',
            'payoutRequests'
        ));
    }

    /**
     * Show form to request payout.
     */
    public function create(): View
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            abort(403, 'You must be a provider to access this page.');
        }

        $availableBalance = $provider->getAvailableBalance();

        if ($availableBalance <= 0) {
            return redirect()->route('provider.earnings.index')
                ->with('error', 'You have no available balance to withdraw.');
        }

        return view('provider.earnings.create', compact('availableBalance'));
    }

    /**
     * Store a new payout request.
     */
    public function store(Request $request): RedirectResponse
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            return back()->with('error', 'You must be a provider to request payouts.');
        }

        $availableBalance = $provider->getAvailableBalance();

        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:' . $availableBalance,
            'notes' => 'nullable|string|max:500',
        ]);

        PayoutRequest::create([
            'provider_id' => $provider->id,
            'amount' => $validated['amount'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('provider.earnings.index')
            ->with('success', 'Payout request submitted successfully! We will process it within 3-5 business days.');
    }
}
