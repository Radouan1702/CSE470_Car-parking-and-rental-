@extends('layouts.app')

@section('title', 'Booking Details')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-receipt text-primary mr-2"></i>Booking Details
            </h1>
            <small class="text-muted">Booking #{{ $booking->id }}</small>
        </div>
        <a href="{{ route('booking-history.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Back
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">{{ $booking->parking->title }}</h5>
                    <p class="text-muted mb-2">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        {{ $booking->parking->full_address ?? $booking->parking->address }}
                    </p>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="border rounded p-3 mb-3">
                                <div class="text-muted small">Check-in</div>
                                <div class="fw-bold">{{ $booking->check_in_date->format('M d, Y h:i A') }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 mb-3">
                                <div class="text-muted small">Check-out</div>
                                <div class="fw-bold">{{ $booking->check_out_date->format('M d, Y h:i A') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded p-3">
                        <div class="d-flex justify-content-between">
                            <div class="text-muted">Total Fare</div>
                            <div class="fw-bold">${{ number_format($booking->total_fare, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3"><i class="fas fa-info-circle mr-1"></i>Status</h6>

                    @if ($booking->is_cancelled ?? false)
                        <span class="badge bg-danger">Cancelled</span>
                        @if ($booking->cancellation_reason)
                            <p class="text-muted small mt-2 mb-0">{{ $booking->cancellation_reason }}</p>
                        @endif
                    @elseif ($booking->is_completed ?? false)
                        <span class="badge bg-success">Completed</span>
                    @elseif ($booking->check_in_date > now())
                        <span class="badge bg-info">Upcoming</span>
                    @else
                        <span class="badge bg-warning">Ongoing</span>
                    @endif

                    <hr>

                    <div class="d-grid gap-2">
                        @if (!($booking->is_cancelled ?? false) && !($booking->is_completed ?? false))
                            <form action="{{ route('booking-history.complete', $booking) }}" method="POST">
                                @csrf
                                <button class="btn btn-success w-100" type="submit">
                                    <i class="fas fa-check mr-1"></i>Mark Completed
                                </button>
                            </form>

                            <form action="{{ route('booking-history.cancel', $booking) }}" method="POST">
                                @csrf
                                <input type="hidden" name="reason" value="Cancelled by user/provider">
                                <button class="btn btn-outline-danger w-100" type="submit" onclick="return confirm('Cancel this booking?')">
                                    <i class="fas fa-ban mr-1"></i>Cancel
                                </button>
                            </form>
                        @endif

                        @if (($booking->is_completed ?? false))
                            <a class="btn btn-primary" href="{{ route('ratings.create', $booking) }}">
                                <i class="fas fa-star mr-1"></i>Leave Rating
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



