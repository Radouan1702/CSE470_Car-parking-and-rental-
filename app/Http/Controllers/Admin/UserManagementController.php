<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserManagementController extends Controller
{
    /**
     * Display all users.
     */
    public function index(Request $request): View
    {
        $query = User::with(['role', 'provider']);

        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('role', function($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by verification status
        if ($request->filled('verification')) {
            if ($request->verification === 'verified') {
                $query->where('is_verified', true);
            } elseif ($request->verification === 'unverified') {
                $query->where('is_verified', false);
            }
        }

        // Filter by suspension status
        if ($request->filled('suspension')) {
            if ($request->suspension === 'suspended') {
                $query->where('is_suspended', true);
            } elseif ($request->suspension === 'active') {
                $query->where('is_suspended', false);
            }
        }

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $users = $query->latest()->paginate(15);

        $stats = [
            'total' => User::count(),
            'verified' => User::where('is_verified', true)->count(),
            'unverified' => User::where('is_verified', false)->count(),
            'suspended' => User::where('is_suspended', true)->count(),
            'active' => User::where('is_suspended', false)->count(),
            'providers' => User::whereHas('role', function($q) {
                $q->where('name', 'provider');
            })->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show user details.
     */
    public function show(User $user): View
    {
        $user->load(['role', 'provider', 'disputes', 'parkingRequests']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Verify a user.
     */
    public function verify(User $user, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $user->verify($request->notes ?? null);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User verified successfully.');
    }

    /**
     * Suspend a user.
     */
    public function suspend(User $user, Request $request): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot suspend admin users.');
        }

        $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $user->suspend($request->reason);

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User suspended successfully.');
    }

    /**
     * Unsuspend a user.
     */
    public function unsuspend(User $user): RedirectResponse
    {
        $user->unsuspend();

        return redirect()->route('admin.users.show', $user)
            ->with('success', 'User unsuspended successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot delete admin users.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$userName}' deleted successfully.");
    }
}
