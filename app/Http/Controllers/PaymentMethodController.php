<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    /**
     * Display user's payment methods.
     */
    public function index(): View
    {
        $paymentMethods = Auth::user()->paymentMethods()->latest()->get();
        
        return view('payment-methods.index', compact('paymentMethods'));
    }

    /**
     * Show form to add new payment method.
     */
    public function create(): View
    {
        return view('payment-methods.create');
    }

    /**
     * Store a new payment method.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:credit_card,debit_card,mobile_banking,paypal',
            'provider' => 'nullable|string|max:100',
            'account_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'card_last_four' => 'nullable|string|size:4',
            'expiry_month' => 'nullable|string|size:2',
            'expiry_year' => 'nullable|string|size:4',
            'mobile_number' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        // Additional validation based on type
        if (in_array($request->type, ['credit_card', 'debit_card'])) {
            $request->validate([
                'account_number' => 'required|string|max:255',
                'card_last_four' => 'required|string|size:4',
                'expiry_month' => 'required|string|size:2',
                'expiry_year' => 'required|string|size:4',
            ]);
        } elseif ($request->type === 'mobile_banking') {
            $request->validate([
                'mobile_number' => 'required|string|max:20',
            ]);
        } elseif ($request->type === 'paypal') {
            $request->validate([
                'account_number' => 'required|email|max:255',
            ]);
        }

        $validated['user_id'] = Auth::id();
        
        // If this is the first payment method, make it default
        if (Auth::user()->paymentMethods()->count() === 0) {
            $validated['is_default'] = true;
        }

        $paymentMethod = PaymentMethod::create($validated);

        // If marked as default, update other methods
        if ($validated['is_default'] ?? false) {
            $paymentMethod->setAsDefault();
        }

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method added successfully!');
    }

    /**
     * Show form to edit payment method.
     */
    public function edit(PaymentMethod $paymentMethod): View
    {
        // Check ownership
        if ($paymentMethod->user_id !== Auth::id()) {
            abort(403);
        }

        return view('payment-methods.edit', compact('paymentMethod'));
    }

    /**
     * Update payment method.
     */
    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        // Check ownership
        if ($paymentMethod->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'account_name' => 'required|string|max:255',
            'expiry_month' => 'nullable|string|size:2',
            'expiry_year' => 'nullable|string|size:4',
            'is_default' => 'nullable|boolean',
        ]);

        $paymentMethod->update($validated);

        // If marked as default, update other methods
        if ($validated['is_default'] ?? false) {
            $paymentMethod->setAsDefault();
        }

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method updated successfully!');
    }

    /**
     * Set payment method as default.
     */
    public function setDefault(PaymentMethod $paymentMethod): RedirectResponse
    {
        // Check ownership
        if ($paymentMethod->user_id !== Auth::id()) {
            abort(403);
        }

        $paymentMethod->setAsDefault();

        return back()->with('success', 'Default payment method updated!');
    }

    /**
     * Delete payment method.
     */
    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        // Check ownership
        if ($paymentMethod->user_id !== Auth::id()) {
            abort(403);
        }

        // If this was the default, set another one as default
        if ($paymentMethod->is_default) {
            $nextMethod = Auth::user()->paymentMethods()
                ->where('id', '!=', $paymentMethod->id)
                ->first();
            
            if ($nextMethod) {
                $nextMethod->setAsDefault();
            }
        }

        $paymentMethod->delete();

        return back()->with('success', 'Payment method deleted successfully!');
    }
}
