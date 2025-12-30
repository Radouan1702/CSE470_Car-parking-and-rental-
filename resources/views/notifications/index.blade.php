@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-bell text-primary mr-2"></i>Notifications
            </h1>
            <small class="text-muted">Stay updated with important events</small>
        </div>
        <div class="btn-group" role="group">
            @if ($stats['unread'] > 0)
                <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-check-double mr-1"></i>Mark All as Read
                    </button>
                </form>
            @endif
            <a href="{{ route('notifications.delete-all') }}" class="btn btn-outline-danger btn-sm" onclick="return confirm('Clear all notifications?')">
                <i class="fas fa-trash mr-1"></i>Clear All
            </a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total</h6>
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                        </div>
                        <i class="fas fa-bell fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Unread</h6>
                            <h3 class="mb-0 text-warning">{{ $stats['unread'] }}</h3>
                        </div>
                        <i class="fas fa-envelope fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Today</h6>
                            <h3 class="mb-0">{{ $stats['today'] }}</h3>
                        </div>
                        <i class="fas fa-calendar-today fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="d-flex gap-2 flex-wrap">
                <select name="unread" class="form-select" style="width: auto;">
                    <option value="">All Notifications</option>
                    <option value="1" @selected(request('unread'))>Unread Only</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter mr-1"></i>Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Notifications List -->
    <div class="row">
        @forelse ($notifications as $notification)
            <div class="col-md-6 mb-3">
                <div class="card h-100 @if (!$notification->is_read) border-primary border-2 @endif">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex gap-3">
                            <div>
                                @if ($notification->icon)
                                    <div class="p-2 bg-{{ $notification->color ?? 'info' }} bg-opacity-10 rounded" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                        <i class="{{ $notification->icon }} fa-lg text-{{ $notification->color ?? 'info' }}"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="card-title mb-1">
                                    {{ $notification->title }}
                                    @if (!$notification->is_read)
                                        <span class="badge bg-primary float-end">New</span>
                                    @endif
                                </h6>
                                <p class="card-text text-muted small mb-2">{{ Str::limit($notification->message, 100) }}</p>
                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                        </div>

                        <!-- Priority Badge -->
                        @if ($notification->priority !== 'normal')
                            <div class="mt-2">
                                <span class="badge bg-{{ $notification->getPriorityBadgeClass() }}">
                                    {{ ucfirst($notification->priority) }} Priority
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-light">
                        <div class="btn-group btn-group-sm w-100" role="group">
                            @if (!$notification->is_read)
                                <form action="{{ route('notifications.mark-read', $notification) }}" method="POST" class="flex-grow-1">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-check mr-1"></i>Mark as Read
                                    </button>
                                </form>
                            @endif
                            @if ($notification->action_url)
                                <a href="{{ $notification->action_url }}" class="btn btn-outline-success">
                                    {{ $notification->action_label ?? 'View' }}
                                </a>
                            @endif
                            <form action="{{ route('notifications.delete', $notification) }}" method="POST" class="flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-trash mr-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">
                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                    No notifications yet. You'll see updates about your bookings, payments, and messages here.
                </div>
            </div>
        @endforelse
    </div>

    @if ($notifications->hasPages())
        <div class="mt-4">
            {{ $notifications->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
