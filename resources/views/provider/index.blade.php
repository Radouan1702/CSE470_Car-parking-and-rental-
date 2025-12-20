@extends('layouts.carbook')
@section('title', 'Provider Dashboard')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Provider Dashboard <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Provider Dashboard</h1>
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
            <div class="col-md-12">
                <h3 class="mb-4">Welcome, {{ auth()->user()->name }}!</h3>
                
                @if($provider)
                    <!-- Quick Actions -->
                    @if($provider->verification_status === 'approved' && in_array($provider->provider_type, ['parking', 'both']))
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <a href="{{ route('parking.index') }}" class="card border-primary text-decoration-none h-100" style="transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <i class="fas fa-parking fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title text-primary">My Parking Listings</h5>
                                        <p class="card-text text-muted small">View and manage</p>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-3 mb-3">
                                <a href="{{ route('parking.create') }}" class="card border-success text-decoration-none h-100" style="transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                                        <h5 class="card-title text-success">Add New Parking</h5>
                                        <p class="card-text text-muted small">List new space</p>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-3 mb-3">
                                <a href="{{ route('provider.dashboard') }}" class="card border-info text-decoration-none h-100" style="transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                                        <h5 class="card-title text-info">Analytics</h5>
                                        <p class="card-text text-muted small">View statistics</p>
                                    </div>
                                </a>
                            </div>

                            <div class="col-md-3 mb-3">
                                <a href="{{ route('parking.requests.all') }}" class="card border-warning text-decoration-none h-100" style="transition: all 0.3s;">
                                    <div class="card-body text-center">
                                        <i class="fas fa-bell fa-3x text-warning mb-3"></i>
                                        <h5 class="card-title text-warning">Booking Requests</h5>
                                        <p class="card-text text-muted small">Manage requests</p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Provider Information Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Provider Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Provider Type:</strong> 
                                    <span class="text-capitalize">{{ $provider->provider_type }}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Verification Status:</strong>
                                    <span class="badge 
                                        @if($provider->verification_status === 'approved') badge-success
                                        @elseif($provider->verification_status === 'pending') badge-warning
                                        @else badge-danger
                                        @endif">
                                        {{ ucfirst($provider->verification_status) }}
                                    </span>
                                </div>
                            </div>

                            @if($provider->verification_notes)
                                <div class="mb-3">
                                    <strong>Verification Notes:</strong>
                                    <p class="text-muted mb-0">{{ $provider->verification_notes }}</p>
                                </div>
                            @endif

                            @if($provider->verification_status === 'pending')
                                <div class="alert alert-warning">
                                    <strong>Note:</strong> Your provider account is pending verification. You will be able to list services once approved by an administrator.
                                </div>
                            @elseif($provider->verification_status === 'approved')
                                <div class="alert alert-success">
                                    <strong>Congratulations!</strong> Your provider account is approved. You can now list your services.
                                </div>
                            @elseif($provider->verification_status === 'rejected')
                                <div class="alert alert-danger">
                                    <strong>Notice:</strong> Your provider application has been rejected. Please contact support for more information.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Update Provider Form -->
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0">Update Provider Settings</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('provider.update') }}">
                                @csrf
                                @method('PATCH')

                                <div class="form-group">
                                    <label for="provider_type">Provider Type</label>
                                    <select id="provider_type" name="provider_type" class="form-control">
                                        <option value="parking" {{ $provider->provider_type === 'parking' ? 'selected' : '' }}>Parking Space Provider</option>
                                        <option value="vehicle" {{ $provider->provider_type === 'vehicle' ? 'selected' : '' }}>Vehicle Rental Provider</option>
                                        <option value="both" {{ $provider->provider_type === 'both' ? 'selected' : '' }}>Both</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-2"></i>Update Provider Info
                                    </button>
                                </div>
                            </form>

                            <hr class="my-4">

                            <form method="POST" action="{{ route('provider.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your provider account? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash mr-2"></i>Delete Provider Account
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="card text-center">
                        <div class="card-body py-5">
                            <i class="fas fa-user-plus fa-5x text-muted mb-4"></i>
                            <h3 class="mb-3">You don't have a provider account yet.</h3>
                            <p class="text-muted mb-4">Become a provider to start listing parking spaces or vehicles for rent.</p>
                            <a href="{{ route('provider.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus-circle mr-2"></i>Become a Provider
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
.card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}
</style>
@endsection
