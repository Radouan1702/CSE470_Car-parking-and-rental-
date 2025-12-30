@extends('layouts.carbook')

@push('styles')
<style>
    .filter-tabs {
        background: #fff;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .filter-tabs .btn-tab {
        background: none;
        border: none;
        padding: 10px 20px;
        color: #666;
        font-weight: 500;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        margin-right: 10px;
        transition: all 0.3s ease;
    }
    
    .filter-tabs .btn-tab.active {
        color: #01d28e;
        border-bottom-color: #01d28e;
    }
    
    .filter-tabs .btn-tab:hover {
        color: #01d28e;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }
    
    .status-pending {
        background: #fff3e0;
        color: #f57f17;
    }
    
    .status-accepted {
        background: #e3f2fd;
        color: #1565c0;
    }
    
    .status-active {
        background: #e8f5e9;
        color: #2e7d32;
    }
    
    .status-completed {
        background: #f3e5f5;
        color: #7b1fa2;
    }
    
    .status-rejected {
        background: #ffebee;
        color: #c62828;
    }
</style>
@endpush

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

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="{{ route('bookings.index', ['status' => 'all']) }}" 
               class="btn-tab {{ $status === 'all' ? 'active' : '' }}">
                All Bookings ({{ $allCount }})
            </a>
            <a href="{{ route('bookings.index', ['status' => 'upcoming']) }}" 
               class="btn-tab {{ $status === 'upcoming' ? 'active' : '' }}">
                Upcoming ({{ $upcomingCount }})
            </a>
            <a href="{{ route('bookings.index', ['status' => 'completed']) }}" 
               class="btn-tab {{ $status === 'completed' ? 'active' : '' }}">
                Completed ({{ $completedCount }})
            </a>
            <a href="{{ route('bookings.index', ['status' => 'cancelled']) }}" 
               class="btn-tab {{ $status === 'cancelled' ? 'active' : '' }}">
                Cancelled ({{ $cancelledCount }})
            </a>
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
                                        <img src="{{ asset('carbook/images/car-1.jpg') }}" class="img-fluid rounded" alt="{{ $booking->parking->title }}">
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
                                    <h4 class="text-success mb-3">${{ number_format($booking->total_fare, 2) }}</h4>
                                    
                                    @if($booking->status === 'pending')
                                        <span class="status-badge status-pending mb-2 d-block">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    @elseif($booking->status === 'accepted')
                                        <span class="status-badge status-accepted mb-2 d-block">
                                            <i class="fas fa-check mr-1"></i>Accepted
                                        </span>
                                    @elseif($booking->status === 'active')
                                        <span class="status-badge status-active mb-2 d-block">
                                            <i class="fas fa-play mr-1"></i>Active
                                        </span>
                                    @elseif($booking->status === 'completed')
                                        <span class="status-badge status-completed mb-2 d-block">
                                            <i class="fas fa-check-circle mr-1"></i>Completed
                                        </span>
                                    @elseif($booking->status === 'rejected')
                                        <span class="status-badge status-rejected mb-2 d-block">
                                            <i class="fas fa-times mr-1"></i>Cancelled
                                        </span>
                                    @endif

                                    @php
                                        $paymentStatus = $booking->payment_status ?? 'pending';
                                    @endphp
                                    @if($paymentStatus === 'paid')
                                        <span class="status-badge status-completed mb-2 d-block">
                                            <i class="fas fa-lock mr-1"></i>Paid
                                        </span>
                                    @elseif($paymentStatus === 'failed')
                                        <span class="status-badge status-rejected mb-2 d-block">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Payment Failed
                                        </span>
                                    @else
                                        <span class="status-badge status-pending mb-2 d-block">
                                            <i class="fas fa-hourglass-half mr-1"></i>Payment Pending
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
