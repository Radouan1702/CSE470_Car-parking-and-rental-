@extends('layouts.carbook')

@push('styles')
<style>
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

    .rental-card {
        background: #fff;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .rental-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .vehicle-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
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
              <span>My Rental Requests <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">My Rental Requests</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($requests->count() > 0)
            <div class="row">
                @foreach($requests as $request)
                    <div class="col-md-12">
                        <div class="rental-card">
                            <div class="row">
                                <div class="col-md-3">
                                    @if($request->vehicle->photo_path)
                                        <img src="{{ asset('storage/' . $request->vehicle->photo_path) }}" alt="{{ $request->vehicle->brand }} {{ $request->vehicle->model }}" class="vehicle-image">
                                    @else
                                        <img src="{{ asset('carbook/images/car-1.jpg') }}" alt="Vehicle" class="vehicle-image">
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <h4 class="mb-2">
                                        <a href="{{ route('rentals.show', $request->id) }}" style="color: #333; text-decoration: none;">
                                            {{ $request->vehicle->brand }} {{ $request->vehicle->model }} ({{ $request->vehicle->year }})
                                        </a>
                                    </h4>
                                    <p class="mb-1">
                                        <i class="fas fa-map-marker-alt text-primary mr-2"></i>
                                        <strong>Pickup Location:</strong> {{ $request->pickup_location ?? 'N/A' }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-calendar text-success mr-2"></i>
                                        <strong>Start:</strong> {{ \Carbon\Carbon::parse($request->start_datetime)->format('M d, Y h:i A') }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-calendar text-danger mr-2"></i>
                                        <strong>End:</strong> {{ \Carbon\Carbon::parse($request->end_datetime)->format('M d, Y h:i A') }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="fas fa-user text-info mr-2"></i>
                                        <strong>Provider:</strong> {{ $request->vehicle->provider->user->name ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <h4 class="text-success mb-3">${{ number_format($request->estimated_fare ?? 0, 2) }}</h4>
                                    
                                    @if($request->status === 'pending')
                                        <span class="status-badge status-pending mb-2 d-block">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    @elseif($request->status === 'accepted')
                                        <span class="status-badge status-accepted mb-2 d-block">
                                            <i class="fas fa-check mr-1"></i>Accepted
                                        </span>
                                    @elseif($request->status === 'active')
                                        <span class="status-badge status-active mb-2 d-block">
                                            <i class="fas fa-car mr-1"></i>Active
                                        </span>
                                    @elseif($request->status === 'completed')
                                        <span class="status-badge status-completed mb-2 d-block">
                                            <i class="fas fa-check-circle mr-1"></i>Completed
                                        </span>
                                    @elseif($request->status === 'rejected')
                                        <span class="status-badge status-rejected mb-2 d-block">
                                            <i class="fas fa-times mr-1"></i>Rejected
                                        </span>
                                    @endif

                                    <div class="mt-3">
                                        <a href="{{ route('rentals.show', $request->id) }}" class="btn btn-sm btn-primary btn-block">
                                            <i class="fas fa-eye mr-2"></i>View Details
                                        </a>
                                        
                                        @if($request->status === 'pending')
                                            <form action="{{ route('rentals.cancel', $request->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Are you sure you want to cancel this rental request?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger btn-block">
                                                    <i class="fas fa-times mr-2"></i>Cancel
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-md-12">
                    {{ $requests->links() }}
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-car" style="font-size: 64px; color: #ccc; margin-bottom: 20px;"></i>
                <h3 class="mb-3">No Rental Requests Yet</h3>
                <p class="text-muted mb-4">You haven't made any vehicle rental requests yet.</p>
                <a href="{{ route('vehicles.browse') }}" class="btn btn-primary">
                    <i class="fas fa-search mr-2"></i>Browse Vehicles
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
