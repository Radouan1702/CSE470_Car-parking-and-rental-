<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProviderController extends Controller
{
    /**
     * Display the provider's profile form.
     */
    public function index(): View
    {
        $provider = Auth::user()->provider;
        
        return view('provider.index', compact('provider'));
    }

    /**
     * Display the provider creation form.
     */
    public function create(): View
    {
        return view('provider.create');
    }

    /**
     * Store a newly created provider in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider_type' => 'required|in:parking,vehicle,both',
        ]);

        $user = Auth::user();

        // Check if user already has a provider account
        if ($user->provider) {
            return back()->with('error', 'You already have a provider account.');
        }

        // Update user role to provider if not already
        if (!$user->isProvider()) {
            $providerRole = \App\Models\Role::where('name', 'provider')->first();
            $user->update(['role_id' => $providerRole->id]);
        }

        // Create provider record
        Provider::create([
            'user_id' => $user->id,
            'provider_type' => $validated['provider_type'],
            'verification_status' => 'pending',
        ]);

        return redirect()->route('provider.index')
            ->with('success', 'Provider account created successfully. Awaiting verification.');
    }

    /**
     * Update the provider's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'provider_type' => 'required|in:parking,vehicle,both',
        ]);

        $provider = Auth::user()->provider;

        if (!$provider) {
            return back()->with('error', 'Provider account not found.');
        }

        $provider->update($validated);

        return back()->with('success', 'Provider profile updated successfully.');
    }

    /**
     * Display a listing of all providers (Admin only).
     */
    public function adminIndex(): View
    {
        $this->authorize('viewAny', Provider::class);

        $providers = Provider::with('user')->latest()->paginate(15);

        return view('admin.providers.index', compact('providers'));
    }

    /**
     * Approve a provider (Admin only).
     */
    public function approve(Provider $provider, Request $request): RedirectResponse
    {
        $this->authorize('update', $provider);

        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $provider->approve($validated['notes'] ?? null);

        return back()->with('success', 'Provider approved successfully.');
    }

    /**
     * Reject a provider (Admin only).
     */
    public function reject(Provider $provider, Request $request): RedirectResponse
    {
        $this->authorize('update', $provider);

        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $provider->reject($validated['notes']);

        return back()->with('success', 'Provider rejected.');
    }

    /**
     * Remove the provider account.
     */
    public function destroy(): RedirectResponse
    {
        $provider = Auth::user()->provider;

        if (!$provider) {
            return back()->with('error', 'Provider account not found.');
        }

        $provider->delete();

        // Update user role back to regular user
        $userRole = \App\Models\Role::where('name', 'user')->first();
        Auth::user()->update(['role_id' => $userRole->id]);

        return redirect()->route('dashboard')
            ->with('success', 'Provider account deleted successfully.');
    }
}
