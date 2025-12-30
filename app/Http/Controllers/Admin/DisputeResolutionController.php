<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DisputeResolutionController extends Controller
{
    /**
     * Display all disputes.
     */
    public function index(Request $request): View
    {
        $query = Dispute::with(['user', 'provider.user', 'resolvedByAdmin']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by resolution type
        if ($request->filled('resolution_type')) {
            $query->where('resolution_type', $request->resolution_type);
        }

        // Search by title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
        }

        $disputes = $query->latest()->paginate(15);

        $stats = [
            'total' => Dispute::count(),
            'open' => Dispute::where('status', 'open')->count(),
            'under_review' => Dispute::where('status', 'under_review')->count(),
            'resolved' => Dispute::where('status', 'resolved')->count(),
            'closed' => Dispute::where('status', 'closed')->count(),
            'pending_resolution' => Dispute::where('resolution_type', 'pending')->count(),
        ];

        return view('admin.disputes.index', compact('disputes', 'stats'));
    }

    /**
     * Show dispute details.
     */
    public function show(Dispute $dispute): View
    {
        $dispute->load(['user', 'provider.user', 'resolvedByAdmin']);
        return view('admin.disputes.show', compact('dispute'));
    }

    /**
     * Mark dispute as under review.
     */
    public function markUnderReview(Dispute $dispute): RedirectResponse
    {
        $dispute->markUnderReview();

        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'Dispute marked as under review.');
    }

    /**
     * Resolve with refund.
     */
    public function resolveWithRefund(Dispute $dispute, Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:1000',
        ]);

        $dispute->resolveWithRefund(
            $request->amount,
            auth()->id(),
            $request->notes ?? null
        );

        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'Dispute resolved with refund.');
    }

    /**
     * Resolve with compensation.
     */
    public function resolveWithCompensation(Dispute $dispute, Request $request): RedirectResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string|max:1000',
        ]);

        $dispute->resolveWithCompensation(
            $request->amount,
            auth()->id(),
            $request->notes ?? null
        );

        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'Dispute resolved with compensation.');
    }

    /**
     * Resolve with no action.
     */
    public function resolveWithNoAction(Dispute $dispute, Request $request): RedirectResponse
    {
        $request->validate([
            'notes' => 'required|string|max:1000',
        ]);

        $dispute->resolveWithNoAction(auth()->id(), $request->notes);

        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'Dispute resolved with no action.');
    }

    /**
     * Close a dispute.
     */
    public function close(Dispute $dispute): RedirectResponse
    {
        $dispute->update(['status' => 'closed']);

        return redirect()->route('admin.disputes.show', $dispute)
            ->with('success', 'Dispute closed.');
    }

    /**
     * Create a dispute (for testing or admin intervention).
     */
    public function create(): View
    {
        $users = User::where('role_id', 3)->orderBy('name')->get();
        return view('admin.disputes.create', compact('users'));
    }

    /**
     * Store a new dispute.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:payment,damage,service_quality,booking,cancellation,other',
            'amount_claimed' => 'nullable|numeric|min:0.01',
        ]);

        Dispute::create($request->validated());

        return redirect()->route('admin.disputes.index')
            ->with('success', 'Dispute created successfully.');
    }
}
