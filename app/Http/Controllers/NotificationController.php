<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display user's notifications
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Filter by read status
        $query = $user->appNotifications();

        if ($request->unread) {
            $query->where('is_read', false);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        // Pagination
        $notifications = $query->paginate(20);

        // Statistics
        $stats = [
            'total' => $user->appNotifications()->count(),
            'unread' => $user->unreadAppNotifications()->count(),
            'today' => $user->appNotifications()
                ->where('created_at', '>=', now()->startOfDay())
                ->count(),
        ];

        return view('notifications.index', compact('notifications', 'stats'));
    }

    /**
     * Get unread notifications count (for navbar badge)
     */
    public function unreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadAppNotifications()->count()
        ]);
    }

    /**
     * Get recent unread notifications (AJAX)
     */
    public function recent()
    {
        $notifications = Auth::user()->unreadAppNotifications()
            ->limit(5)
            ->get();

        return view('notifications.recent-dropdown', compact('notifications'));
    }

    /**
     * Mark single notification as read
     */
    public function markAsRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsRead();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back();
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Auth::user()->appNotifications()
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
        }

        return redirect()->back()->with('success', 'All notifications marked as read');
    }

    /**
     * Mark notification as unread
     */
    public function markAsUnread(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->markAsUnread();

        return redirect()->back();
    }

    /**
     * Show notification details
     */
    public function show(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        // Mark as read if not already
        if (!$notification->is_read) {
            $notification->markAsRead();
        }

        return view('notifications.show', compact('notification'));
    }

    /**
     * Delete notification
     */
    public function delete(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notification deleted');
    }

    /**
     * Clear all notifications (optional)
     */
    public function deleteAll()
    {
        Auth::user()->appNotifications()->delete();

        return redirect()->back()->with('success', 'All notifications cleared');
    }

    /**
     * Update notification preferences (for future notification settings page)
     */
    public function preferences()
    {
        return view('notifications.preferences');
    }

    /**
     * Store preference updates
     */
    public function updatePreferences(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'booking_notifications' => 'boolean',
            'payment_notifications' => 'boolean',
            'rating_notifications' => 'boolean',
            'payout_notifications' => 'boolean',
        ]);

        // Store preferences in user profile or separate preferences table
        // This is a simplified implementation - in production you'd have a preferences table
        session()->put('notification_preferences', $validated);

        return redirect()->back()->with('success', 'Notification preferences updated!');
    }
}
