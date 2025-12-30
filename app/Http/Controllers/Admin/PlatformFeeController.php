<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformFee;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PlatformFeeController extends Controller
{
    /**
     * Display all platform fees.
     */
    public function index(Request $request): View
    {
        $query = PlatformFee::with('createdByAdmin');

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $platformFees = $query->latest()->paginate(15);

        $currentFee = PlatformFee::getActiveFee();
        $currentPercentage = PlatformFee::getActiveCommissionPercentage();

        return view('admin.platform-fees.index', compact('platformFees', 'currentFee', 'currentPercentage'));
    }

    /**
     * Show fee details.
     */
    public function show(PlatformFee $platformFee): View
    {
        $platformFee->load('createdByAdmin');
        return view('admin.platform-fees.show', compact('platformFee'));
    }

    /**
     * Create new fee.
     */
    public function create(): View
    {
        $currentFee = PlatformFee::getActiveFee();
        return view('admin.platform-fees.create', compact('currentFee'));
    }

    /**
     * Store new fee.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'commission_percentage' => 'required|numeric|between:0,100',
            'description' => 'nullable|string|max:500',
            'effective_from' => 'nullable|date|after:today',
        ]);

        $fee = PlatformFee::create([
            'commission_percentage' => $request->commission_percentage,
            'description' => $request->description,
            'created_by_admin_id' => auth()->id(),
            'effective_from' => $request->effective_from ? \Carbon\Carbon::parse($request->effective_from) : now(),
            'is_active' => !$request->filled('effective_from'), // Activate immediately if no future date
        ]);

        // If activating now, deactivate others
        if (!$request->filled('effective_from')) {
            PlatformFee::where('id', '!=', $fee->id)->update(['is_active' => false]);
        }

        return redirect()->route('admin.platform-fees.show', $fee)
            ->with('success', 'Platform fee created successfully.');
    }

    /**
     * Edit fee.
     */
    public function edit(PlatformFee $platformFee): View
    {
        return view('admin.platform-fees.edit', compact('platformFee'));
    }

    /**
     * Update fee.
     */
    public function update(PlatformFee $platformFee, Request $request): RedirectResponse
    {
        $request->validate([
            'commission_percentage' => 'required|numeric|between:0,100',
            'description' => 'nullable|string|max:500',
        ]);

        $platformFee->update([
            'commission_percentage' => $request->commission_percentage,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.platform-fees.show', $platformFee)
            ->with('success', 'Platform fee updated successfully.');
    }

    /**
     * Activate fee immediately.
     */
    public function activate(PlatformFee $platformFee): RedirectResponse
    {
        $platformFee->activateAsNew();

        return redirect()->route('admin.platform-fees.show', $platformFee)
            ->with('success', 'Platform fee activated immediately.');
    }

    /**
     * Deactivate fee.
     */
    public function deactivate(PlatformFee $platformFee): RedirectResponse
    {
        if ($platformFee->is_active && PlatformFee::where('is_active', true)->count() <= 1) {
            return back()->with('error', 'Cannot deactivate the only active fee.');
        }

        $platformFee->update(['is_active' => false]);

        return redirect()->route('admin.platform-fees.index')
            ->with('success', 'Platform fee deactivated.');
    }

    /**
     * Delete fee.
     */
    public function destroy(PlatformFee $platformFee): RedirectResponse
    {
        if ($platformFee->is_active) {
            return back()->with('error', 'Cannot delete an active fee.');
        }

        $platformFee->delete();

        return redirect()->route('admin.platform-fees.index')
            ->with('success', 'Platform fee deleted successfully.');
    }
}
