@extends('layouts.carbook')
@section('title', $parking->title)

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
              @if(isset($isOwner) && $isOwner)
                  <span class="mr-2"><a href="{{ route('parking.index') }}">My Parking <i class="ion-ios-arrow-forward"></i></a></span>
              @else
                  <span class="mr-2"><a href="{{ route('parking.browse') }}">Browse Parking <i class="ion-ios-arrow-forward"></i></a></span>
              @endif
              <span>{{ $parking->title }} <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">{{ $parking->title }}</h1>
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

        @if(isset($isOwner) && $isOwner)
            <!-- Provider Management Buttons -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="btn-group" role="group">
                        <a href="{{ route('parking.edit', $parking) }}" class="btn btn-warning">
                            <i class="fas fa-edit mr-2"></i>Edit
                        </a>
                        <a href="{{ route('parking.availability', $parking) }}" class="btn btn-success">
                            <i class="fas fa-calendar mr-2"></i>Manage Availability
                        </a>
                        <a href="{{ route('parking.requests', $parking) }}" class="btn btn-info">
                            <i class="fas fa-bell mr-2"></i>View Requests
                        </a>
                        <a href="{{ route('parking.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-2"></i>Back to List
                        </a>
                    </div>
                </div>
            </div>
        @else
            <!-- Public User Actions -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <a href="{{ route('parking.browse') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Browse
                    </a>
                    @auth
                        <a href="{{ url('/bookings/' . $parking->id . '/create') }}" class="btn btn-success">
                            <i class="fas fa-calendar-check mr-2"></i>Book This Parking
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-success">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login to Book
                        </a>
                    @endauth
                </div>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="btn-group" role="group">
                    <a href="{{ route('parking.edit', $parking) }}" class="btn btn-warning">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('parking.availability', $parking) }}" class="btn btn-success">
                        <i class="fas fa-calendar mr-2"></i>Manage Availability
                    </a>
                    <a href="{{ route('parking.requests', $parking) }}" class="btn btn-info">
                        <i class="fas fa-bell mr-2"></i>View Requests
                    </a>
                    <a href="{{ route('parking.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    @if($parking->photo_path)
                        <img src="{{ asset('storage/' . $parking->photo_path) }}" class="card-img-top" alt="{{ $parking->title }}">
                    @else
                        <div class="d-flex align-items-center justify-content-center" style="background-color: #e9ecef; height: 400px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-image fa-5x mb-3"></i>
                                <p>No image uploaded</p>
                            </div>
                        </div>
                    @endif
                    <div class="card-body">
                        <h2 class="card-title">{{ $parking->title }}</h2>
                        <p class="text-muted"><i class="fas fa-map-marker-alt mr-2"></i>{{ $parking->full_address }}</p>
                        
                        @if($parking->description)
                            <hr>
                            <h5>Description</h5>
                            <p class="card-text">{{ $parking->description }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i>Status</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Status:</strong> 
                            <span class="badge {{ $parking->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                {{ ucfirst($parking->status) }}
                            </span>
                        </p>
                        <p class="mb-0">
                            <strong>Created:</strong> {{ $parking->created_at->format('M d, Y') }}
                        </p>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-dollar-sign mr-2"></i>Pricing</h5>
                    </div>
                    <div class="card-body">
                        @forelse($parking->pricing as $pricing)
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ ucfirst($pricing->car_type) }} Car:</strong>
                                <span class="text-success">TK {{ number_format($pricing->hourly_rate, 2) }}/hr</span>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No pricing set</p>
                        @endforelse
                    </div>
                </div>

                @if(isset($isOwner) && $isOwner)
                    <!-- Statistics - Only for owners -->
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-chart-bar mr-2"></i>Statistics</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-2">
                                <strong>Total Requests:</strong> {{ $parking->requests()->count() }}
                            </p>
                            <p class="mb-2">
                                <strong>Pending:</strong> {{ $parking->requests()->where('status', 'pending')->count() }}
                            </p>
                            <p class="mb-2">
                                <strong>Accepted:</strong> {{ $parking->requests()->where('status', 'accepted')->count() }}
                            </p>
                            <p class="mb-0">
                                <strong>Rejected:</strong> {{ $parking->requests()->where('status', 'rejected')->count() }}
                            </p>
                        </div>
                    </div>
                @else
                    <!-- Provider Info - For public users -->
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-user mr-2"></i>Provider Information</h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">
                                <strong>Provider:</strong> {{ $parking->provider->user->name ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
