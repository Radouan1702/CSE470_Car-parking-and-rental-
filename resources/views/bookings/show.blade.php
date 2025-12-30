@extends('layouts.carbook')
@section('title', 'Booking Details')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span><a href="{{ route('bookings.index') }}">Bookings <i class="ion-ios-arrow-forward"></i></a></span> <span>Booking #{{ $booking->id }} <i class="ion-ios-arrow-forward"></i></span></p>
                <h1 class="mb-3 bread">Booking Details</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" id="success-alert" style="font-size: 16px; padding: 15px;">
                <i class="fas fa-check-circle mr-2"></i>
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="font-size: 16px; padding: 15px;">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert" style="font-size: 16px; padding: 15px;">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Info!</strong> {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <!-- Booking Information Card -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Booking Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Booking ID:</strong> #{{ $booking->id }}</p>
                                <p><strong>Status:</strong> 
                                    @if($booking->status === 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($booking->status === 'accepted')
                                        <span class="badge badge-success">Accepted</span>
                                    @elseif($booking->status === 'rejected')
                                        <span class="badge badge-danger">Rejected</span>
                                    @else
                                        <span class="badge badge-info">{{ ucfirst($booking->status) }}</span>
                                    @endif
                                </p>
                                <p><strong>Car Type:</strong> {{ ucfirst($booking->car_type) }}</p>
                                <p><strong>Booked On:</strong> {{ $booking->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Check-in:</strong> {{ $booking->start_datetime->format('M d, Y h:i A') }}</p>
                                <p><strong>Check-out:</strong> {{ $booking->end_datetime->format('M d, Y h:i A') }}</p>
                                <p><strong>Total Fare:</strong> <strong class="text-success">৳{{ number_format($booking->total_fare, 2) }}</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Parking Information Card -->
                <div class="card mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-parking mr-2"></i>Parking Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Parking Name:</strong> {{ $booking->parking->title }}</p>
                                <p><strong>Location:</strong> {{ $booking->parking->full_address }}</p>
                                <p><strong>Provider:</strong> {{ $booking->parking->provider->user->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Description:</strong> {{ $booking->parking->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Provider Information Card -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-user mr-2"></i>Provider Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Provider Name:</strong> {{ $booking->parking->provider->user->name }}</p>
                        <p><strong>Email:</strong> {{ $booking->parking->provider->user->email }}</p>
                    </div>
                </div>

                <!-- Payment Status -->
                @if(in_array($booking->status, ['accepted', 'active', 'completed']))
                <div class="card mb-4">
                    <div class="card-header {{ $booking->payment_status === 'paid' ? 'bg-success' : 'bg-warning' }} text-white">
                        <h5 class="mb-0"><i class="fas fa-credit-card mr-2"></i>Payment Status</h5>
                    </div>
                    <div class="card-body">
                        @if($booking->payment_status === 'paid')
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-check-circle mr-2"></i>
                                <strong>Payment Completed!</strong>
                                <p class="mb-0 mt-2">Amount Paid: <strong>৳{{ number_format($booking->total_fare, 2) }}</strong></p>
                                @if($booking->completed_at)
                                    <p class="mb-0">Paid On: {{ $booking->completed_at->format('M d, Y h:i A') }}</p>
                                @endif
                            </div>
                        @elseif($booking->payment_status === 'failed')
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Payment Failed!</strong>
                                <p class="mb-2">Your previous payment attempt failed. Please try again.</p>
                                <form action="{{ route('bookings.pay', $booking) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-redo mr-2"></i>Retry Payment
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-hourglass-half mr-2"></i>
                                <strong>Payment Pending</strong>
                                <p class="mb-2">Amount Due: <strong>৳{{ number_format($booking->total_fare, 2) }}</strong></p>
                                <p class="mb-3 small">Please complete your payment to confirm this booking.</p>
                                @if(auth()->user()->paymentMethods()->count() > 0)
                                    <form action="{{ route('bookings.pay', $booking) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg btn-block">
                                            <i class="fas fa-credit-card mr-2"></i>Pay Now - ৳{{ number_format($booking->total_fare, 2) }}
                                        </button>
                                        <p class="text-muted small mt-2 mb-0">
                                            <i class="fas fa-shield-alt mr-1"></i>Secure payment with your saved payment method
                                        </p>
                                    </form>
                                @else
                                    <a href="{{ route('payment-methods.create') }}" class="btn btn-primary btn-block">
                                        <i class="fas fa-plus mr-2"></i>Add Payment Method First
                                    </a>
                                    <p class="text-muted small mt-2 mb-0">
                                        <i class="fas fa-info-circle mr-1"></i>You need to add a payment method before you can pay
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="card mb-4">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-cogs mr-2"></i>Actions</h5>
                    </div>
                    <div class="card-body">
                        @if($booking->status === 'pending')
                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    <i class="fas fa-times mr-2"></i>Cancel Booking
                                </button>
                            </form>
                        @elseif($booking->status === 'accepted' && $booking->payment_status !== 'paid')
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>This booking is confirmed. Please complete your payment above.
                            </div>
                        @elseif($booking->status === 'accepted' && $booking->payment_status === 'paid')
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle mr-2"></i>Booking confirmed and paid! You're all set.
                            </div>
                        @endif

                        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Bookings
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-md-4">
                <!-- Rating Section -->
                <div class="card mb-4">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-star mr-2"></i>Rating & Review</h5>
                    </div>
                    <div class="card-body">
                        @if($booking->status === 'accepted' || $booking->status === 'active')
                            <p class="text-muted mb-3">Share your experience with this parking service.</p>
                            <a href="{{ route('ratings.create', ['bookingId' => $booking->id, 'bookingType' => 'parking']) }}" class="btn btn-warning btn-block">
                                <i class="fas fa-pen mr-2"></i>Leave a Review
                            </a>
                        @else
                            <p class="text-muted">
                                <i class="fas fa-info-circle mr-2"></i>You can rate this booking once it's accepted.
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Booking Summary -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt mr-2"></i>Summary</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td>Booking ID:</td>
                                <td><strong>#{{ $booking->id }}</strong></td>
                            </tr>
                            <tr>
                                <td>Duration:</td>
                                <td><strong>{{ $booking->start_datetime->diffInHours($booking->end_datetime) }} hours</strong></td>
                            </tr>
                            <tr>
                                <td>Total Amount:</td>
                                <td><strong class="text-success">৳{{ number_format($booking->total_fare, 2) }}</strong></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Scroll to success message if it exists
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            successAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>
@endpush
@endsection
