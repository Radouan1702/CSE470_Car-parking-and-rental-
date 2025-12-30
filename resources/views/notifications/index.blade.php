@extends('layouts.carbook')

@push('styles')
<style>
    .notifications-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        color: white;
    }

    .notification-item {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .notification-item:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        transform: translateX(5px);
    }

    .notification-item.unread {
        background: #f0f8ff;
        border-left-color: #1089ff;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: start;
        margin-bottom: 10px;
    }

    .notification-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-right: 15px;
    }

    .icon-success { background: #d4edda; color: #155724; }
    .icon-info { background: #d1ecf1; color: #0c5460; }
    .icon-warning { background: #fff3cd; color: #856404; }
    .icon-danger { background: #f8d7da; color: #721c24; }

    .notification-content {
        flex: 1;
    }

    .notification-title {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    .notification-message {
        font-size: 14px;
        color: #666;
        margin-bottom: 8px;
    }

    .notification-time {
        font-size: 12px;
        color: #999;
    }

    .notification-actions {
        display: flex;
        gap: 10px;
    }

    .btn-sm-action {
        padding: 5px 12px;
        font-size: 12px;
        border-radius: 5px;
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 80px;
        margin-bottom: 20px;
        opacity: 0.5;
    }
</style>
@endpush

@section('content')

<div class="notifications-header">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 700; margin-bottom: 10px;">
            <i class="fas fa-bell mr-3"></i>Notifications
        </h1>
        <p style="font-size: 18px; margin: 0; opacity: 0.9;">
            You have {{ $unreadCount }} unread notification{{ $unreadCount !== 1 ? 's' : '' }}
        </p>
    </div>
</div>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h4 style="margin: 0;">All Notifications</h4>
                @if($unreadCount > 0)
                    <form action="{{ route('notifications.read-all') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-check-double mr-2"></i>Mark All as Read
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if($notifications->count() > 0)
            @foreach($notifications as $notification)
                <div class="notification-item {{ $notification->read_at ? '' : 'unread' }}">
                    <div style="display: flex;">
                        <div class="notification-icon {{ $notification->type === 'App\\Notifications\\BookingAccepted' ? 'icon-success' : ($notification->type === 'App\\Notifications\\BookingRejected' ? 'icon-danger' : 'icon-info') }}">
                            @if($notification->type === 'App\\Notifications\\BookingAccepted')
                                <i class="fas fa-check-circle"></i>
                            @elseif($notification->type === 'App\\Notifications\\BookingRejected')
                                <i class="fas fa-times-circle"></i>
                            @elseif($notification->type === 'App\\Notifications\\NewBookingRequest')
                                <i class="fas fa-calendar-plus"></i>
                            @elseif($notification->type === 'App\\Notifications\\BookingCompletedNotification')
                                <i class="fas fa-flag-checkered"></i>
                            @elseif($notification->type === 'App\\Notifications\\UpcomingBookingReminder')
                                <i class="fas fa-clock"></i>
                            @elseif($notification->type === 'App\\Notifications\\PayoutProcessed')
                                <i class="fas fa-money-bill-wave"></i>
                            @else
                                <i class="fas fa-info-circle"></i>
                            @endif
                        </div>

                        <div class="notification-content">
                            <div class="notification-header">
                                <div>
                                    <div class="notification-title">
                                        @if($notification->type === 'App\\Notifications\\BookingAccepted')
                                            Booking Request Accepted
                                        @elseif($notification->type === 'App\\Notifications\\BookingRejected')
                                            Booking Request Rejected
                                        @elseif($notification->type === 'App\\Notifications\\NewBookingRequest')
                                            New Booking Request
                                        @elseif($notification->type === 'App\\Notifications\\BookingCompletedNotification')
                                            Booking Completed
                                        @elseif($notification->type === 'App\\Notifications\\UpcomingBookingReminder')
                                            Upcoming Booking Reminder
                                        @elseif($notification->type === 'App\\Notifications\\PayoutProcessed')
                                            Payout {{ ucfirst($notification->data['status'] ?? 'processed') }}
                                        @else
                                            Notification
                                        @endif
                                    </div>
                                    <div class="notification-message">
                                        @if(isset($notification->data['parking_title']))
                                            <strong>{{ $notification->data['parking_title'] }}</strong>
                                        @endif
                                        @if(isset($notification->data['total_fare']))
                                            - ${{ number_format($notification->data['total_fare'], 2) }}
                                        @endif
                                        @if(isset($notification->data['amount']))
                                            - ${{ number_format($notification->data['amount'], 2) }}
                                        @endif
                                    </div>
                                    <div class="notification-time">
                                        <i class="far fa-clock mr-1"></i>{{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="notification-actions">
                                    @if(!$notification->read_at)
                                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" style="margin: 0;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm-action btn-outline-primary" title="Mark as read">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Delete this notification?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm-action btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="mt-4">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-bell-slash"></i>
                <h4>No Notifications</h4>
                <p>You don't have any notifications yet.</p>
            </div>
        @endif

        <div class="text-center mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</section>

@endsection
