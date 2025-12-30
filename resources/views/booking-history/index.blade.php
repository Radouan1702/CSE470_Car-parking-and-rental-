@extends('layouts.app')

@section('title', 'Booking History')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-history text-info mr-2"></i>Booking History
            </h1>
            <small class="text-muted">View your upcoming, completed, and cancelled bookings</small>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Bookings</h6>
                            <h3 class="mb-0">{{ $stats['total'] }}</h3>
                        </div>
                        <i class="fas fa-bookmark fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Upcoming</h6>
                            <h3 class="mb-0">{{ $stats['upcoming'] }}</h3>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Completed</h6>
                            <h3 class="mb-0">{{ $stats['completed'] }}</h3>
                        </div>
                        <i class="fas fa-check-circle fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Cancelled</h6>
                            <h3 class="mb-0">{{ $stats['cancelled'] }}</h3>
                        </div>
                        <i class="fas fa-ban fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="d-flex gap-3 flex-wrap">
                <div class="flex-grow-1">
                    <input type="text" name="search" class="form-control" placeholder="Search bookings..." value="{{ request('search') }}">
                </div>
                <select name="status" class="form-select" style="width: 150px;">
                    <option value="">All Status</option>
                    <option value="upcoming" @selected(request('status') === 'upcoming')>Upcoming</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search mr-1"></i>Search
                </button>
            </form>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th><i class="fas fa-map-pin mr-1"></i>Parking/Space</th>
                        <th><i class="fas fa-calendar mr-1"></i>Check-in</th>
                        <th><i class="fas fa-clock mr-1"></i>Check-out</th>
                        <th><i class="fas fa-tag mr-1"></i>Amount</th>
                        <th><i class="fas fa-circle mr-1"></i>Status</th>
                        <th class="text-center"><i class="fas fa-cog mr-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ Str::limit($booking->parking->title, 25) }}</strong><br>
                                <small class="text-muted">{{ $booking->parking->full_address ?? $booking->parking->address }}</small>
                            </td>
                            <td>{{ $booking->check_in_date->format('M d, Y h:i A') }}</td>
                            <td>{{ $booking->check_out_date->format('M d, Y h:i A') }}</td>
                            <td><strong>${{ number_format($booking->total_fare, 2) }}</strong></td>
                            <td>
                                @if ($booking->is_cancelled)
                                    <span class="badge bg-danger">Cancelled</span>
                                @elseif ($booking->is_completed)
                                    <span class="badge bg-success">Completed</span>
                                @elseif ($booking->check_in_date > now())
                                    <span class="badge bg-info">Upcoming</span>
                                @else
                                    <span class="badge bg-warning">Ongoing</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('booking-history.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No bookings found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($bookings->hasPages())
            <div class="card-footer bg-light">
                {{ $bookings->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>
@endsection
