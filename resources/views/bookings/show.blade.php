@extends('layouts.carbook')
@section('title', 'Booking Details')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
              <span class="mr-2"><a href="{{ route('bookings.index') }}">My Bookings <i class="ion-ios-arrow-forward"></i></a></span> 
              <span>Booking #{{ $booking->id }} <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">Booking Details</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Booking Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Booking ID</h6>
                                <p class="font-weight-bold">#{{ $booking->id }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Status</h6>
                                <p>
                                    @if($booking->status === 'pending')
                                        <span class="badge badge-warning badge-lg">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    @elseif($booking->status === 'accepted')
                                        <span class="badge badge-success badge-lg">
                                            <i class="fas fa-check mr-1"></i>Accepted
                                        </span>
                                    @elseif($booking->status === 'rejected')
                                        <span class="badge badge-danger badge-lg">
                                            <i class="fas fa-times mr-1"></i>Rejected
                                        </span>
                                    @elseif($booking->status === 'cancelled')
                                        <span class="badge badge-secondary badge-lg">
                                            <i class="fas fa-ban mr-1"></i>Cancelled
                                        </span>
                                    @elseif($booking->status === 'completed')
                                        <span class="badge badge-info badge-lg">
                                            <i class="fas fa-check-circle mr-1"></i>Completed
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Car Type</h6>
                                <p class="font-weight-bold">{{ ucfirst($booking->car_type) }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">Total Fare</h6>
                                <p class="font-weight-bold text-success">TK {{ number_format($booking->total_fare, 2) }}</p>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted">Start Date & Time</h6>
                                <p class="font-weight-bold">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    {{ \Carbon\Carbon::parse($booking->start_datetime)->format('M d, Y') }}<br>
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ \Carbon\Carbon::parse($booking->start_datetime)->format('h:i A') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted">End Date & Time</h6>
                                <p class="font-weight-bold">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    {{ \Carbon\Carbon::parse($booking->end_datetime)->format('M d, Y') }}<br>
                                    <i class="fas fa-clock mr-2"></i>
                                    {{ \Carbon\Carbon::parse($booking->end_datetime)->format('h:i A') }}
                                </p>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-muted">Created At</h6>
                                <p>{{ $booking->created_at->format('M d, Y h:i A') }} ({{ $booking->created_at->diffForHumans() }})</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($booking->status === 'pending')
                    <div class="card">
                        <div class="card-header bg-warning text-dark">
                            <h5 class="mb-0"><i class="fas fa-hourglass-half mr-2"></i>Pending Approval</h5>
                        </div>
                        <div class="card-body">
                            <p>Your booking request is awaiting approval from the parking provider. You will receive a notification once they respond.</p>
                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                @csrf
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-ban mr-2"></i>Cancel Booking
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4">
                <!-- Parking Details -->
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-parking mr-2"></i>Parking Details</h5>
                    </div>
                    @if($booking->parking->photo_path)
                        <img src="{{ asset('storage/' . $booking->parking->photo_path) }}" class="card-img-top" alt="{{ $booking->parking->title }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="background-color: #e9ecef; height: 200px;">
                            <span class="text-muted"><i class="fas fa-image fa-3x"></i></span>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $booking->parking->title }}</h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>{{ $booking->parking->full_address }}
                        </p>
                        <a href="{{ url('/parking/' . $booking->parking->id) }}" class="btn btn-sm btn-info btn-block">
                            <i class="fas fa-eye mr-2"></i>View Parking Details
                        </a>
                    </div>
                </div>

                <!-- Provider Info -->
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-user mr-2"></i>Provider</h5>
                    </div>
                    <div class="card-body">
                        <h6>{{ $booking->parking->provider->user->name ?? 'N/A' }}</h6>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-envelope mr-2"></i>{{ $booking->parking->provider->user->email ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="row mt-4">
            <div class="col-md-12">
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>Back to My Bookings
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
}
</style>
@endsection
