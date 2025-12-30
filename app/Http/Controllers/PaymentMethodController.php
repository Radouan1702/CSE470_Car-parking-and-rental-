<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentMethodController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's payment methods
     */
    public function index()
    {
        $paymentMethods = Auth::user()->paymentMethods()->orderBy('is_primary', 'desc')->get();

        return view('payment-methods.index', compact('paymentMethods'));
    }

    /**
     * Show form to add payment method
     */
    public function create()
    {
        return view('payment-methods.create');
    }

    /**
     * Store new payment method
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:credit_card,debit_card,mobile_banking,wallet,bank_transfer',
            'is_primary' => 'boolean',
            'card_holder_name' => 'nullable|required_if:type,credit_card,debit_card|string',
            'card_last_four' => 'nullable|required_if:type,credit_card,debit_card|digits:4',
            'card_brand' => 'nullable|required_if:type,credit_card,debit_card|in:Visa,Mastercard,Amex,Discover',
            'expiry_month' => 'nullable|required_if:type,credit_card,debit_card|integer|between:1,12',
            'expiry_year' => 'nullable|required_if:type,credit_card,debit_card|integer|min:2025',
            'phone_number' => 'nullable|required_if:type,mobile_banking|string',
            'provider' => 'nullable|required_if:type,mobile_banking|in:bKash,Nagad,Rocket,RobiCash',
            'bank_name' => 'nullable|required_if:type,bank_transfer|string',
            'account_number' => 'nullable|required_if:type,bank_transfer|string',
            'account_holder_name' => 'nullable|required_if:type,bank_transfer|string',
        ]);

        $validated['user_id'] = Auth::id();

        $paymentMethod = PaymentMethod::create($validated);

        if ($request->boolean('is_primary')) {
            $paymentMethod->setAsPrimary();
        }

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method added successfully!');
    }

    /**
     * Show payment method details
     */
    public function show(PaymentMethod $paymentMethod)
    {
        $this->authorize('view', $paymentMethod);

        return view('payment-methods.show', compact('paymentMethod'));
    }

    /**
     * Show form to edit payment method
     */
    public function edit(PaymentMethod $paymentMethod)
    {
        $this->authorize('update', $paymentMethod);

        return view('payment-methods.edit', compact('paymentMethod'));
    }

    /**
     * Update payment method
     */
    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $this->authorize('update', $paymentMethod);

        $validated = $request->validate([
            'card_holder_name' => 'nullable|string',
            'expiry_month' => 'nullable|integer|between:1,12',
            'expiry_year' => 'nullable|integer|min:2025',
            'phone_number' => 'nullable|string',
            'provider' => 'nullable|in:bKash,Nagad,Rocket,RobiCash',
        ]);

        $paymentMethod->update($validated);

        return redirect()->route('payment-methods.show', $paymentMethod)
            ->with('success', 'Payment method updated successfully!');
    }

    /**
     * Set as primary payment method
     */
    public function setPrimary(PaymentMethod $paymentMethod)
    {
        $this->authorize('update', $paymentMethod);

        $paymentMethod->setAsPrimary();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method set as primary!');
    }

    /**
     * Deactivate payment method
     */
    public function deactivate(PaymentMethod $paymentMethod)
    {
        $this->authorize('delete', $paymentMethod);

        $paymentMethod->deactivate();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method deactivated!');
    }

    /**
     * Activate payment method
     */
    public function activate(PaymentMethod $paymentMethod)
    {
        $this->authorize('delete', $paymentMethod);

        $paymentMethod->activate();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method activated!');
    }

    /**
     * Delete payment method
     */
    public function destroy(PaymentMethod $paymentMethod)
    {
        $this->authorize('delete', $paymentMethod);

        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')
            ->with('success', 'Payment method deleted!');
    }
}
