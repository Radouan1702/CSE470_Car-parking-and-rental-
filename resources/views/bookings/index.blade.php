@extends('layouts.carbook')
@section('title', 'My Bookings')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
              <span>My Bookings <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">My Bookings</h1>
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

        <div class="row mb-3">
            <div class="col-md-12">
                <a href="{{ route('parking.browse') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Book New Parking
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @forelse($bookings as $booking)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    @if($booking->parking->photo_path)
                                        <img src="{{ asset('storage/' . $booking->parking->photo_path) }}" class="img-fluid rounded" alt="{{ $booking->parking->title }}">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center rounded" style="background-color: #e9ecef; height: 150px;">
                                            <span class="text-muted"><i class="fas fa-image fa-2x"></i></span>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h5 class="card-title">{{ $booking->parking->title }}</h5>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt mr-2"></i>{{ $booking->parking->full_address }}
                                    </p>
                                    <p class="mb-1">
                                        <strong>Car Type:</strong> {{ ucfirst($booking->car_type) }}
                                    </p>
                                    <p class="mb-1">
                                        <strong>Start:</strong> {{ \Carbon\Carbon::parse($booking->start_datetime)->format('M d, Y h:i A') }}
                                    </p>
                                    <p class="mb-1">
                                        <strong>End:</strong> {{ \Carbon\Carbon::parse($booking->end_datetime)->format('M d, Y h:i A') }}
                                    </p>
                                    <p class="mb-1">
                                        <strong>Provider:</strong> {{ $booking->parking->provider->user->name ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <h4 class="text-success mb-3">TK {{ number_format($booking->total_fare, 2) }}</h4>
                                    
                                    @if($booking->status === 'pending')
                                        <span class="badge badge-warning badge-lg mb-2">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    @elseif($booking->status === 'accepted')
                                        <span class="badge badge-success badge-lg mb-2">
                                            <i class="fas fa-check mr-1"></i>Accepted
                                        </span>
                                    @elseif($booking->status === 'rejected')
                                        <span class="badge badge-danger badge-lg mb-2">
                                            <i class="fas fa-times mr-1"></i>Rejected
                                        </span>
                                    @elseif($booking->status === 'cancelled')
                                        <span class="badge badge-secondary badge-lg mb-2">
                                            <i class="fas fa-ban mr-1"></i>Cancelled
                                        </span>
                                    @elseif($booking->status === 'completed')
                                        <span class="badge badge-info badge-lg mb-2">
                                            <i class="fas fa-check-circle mr-1"></i>Completed
                                        </span>
                                    @endif

                                    <div class="mt-2">
                                        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-sm btn-info btn-block">
                                            <i class="fas fa-eye mr-1"></i>View Details
                                        </a>
                                        
                                        @if($booking->status === 'pending')
                                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger btn-block">
                                                    <i class="fas fa-ban mr-1"></i>Cancel Booking
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                            <h4>No Bookings Yet</h4>
                            <p class="text-muted mb-4">You haven't made any parking bookings yet.</p>
                            <a href="{{ route('parking.browse') }}" class="btn btn-primary">
                                <i class="fas fa-search mr-2"></i>Browse Available Parking
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pagination -->
        @if($bookings->hasPages())
            <div class="row mt-4">
                <div class="col text-center">
                    <div class="block-27">
                        {{ $bookings->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<style>
.badge-lg {
    font-size: 0.9rem;
    padding: 0.5rem 0.75rem;
    display: inline-block;
    width: 100%;
}
</style>
@endsection
