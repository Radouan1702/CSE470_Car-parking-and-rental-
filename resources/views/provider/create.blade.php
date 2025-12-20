@extends('layouts.carbook')
@section('title', 'Become a Provider')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Become a Provider <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Become a Provider</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-plus mr-2"></i>Create Provider Account</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-4">Join our platform as a service provider and start earning by offering parking spaces or vehicle rentals.</p>

                        <form method="POST" action="{{ route('provider.store') }}">
                            @csrf

                            <div class="form-group">
                                <label for="provider_type">Provider Type *</label>
                                <select id="provider_type" name="provider_type" class="form-control" required>
                                    <option value="">Select Provider Type</option>
                                    <option value="parking" {{ old('provider_type') === 'parking' ? 'selected' : '' }}>Parking Space Provider</option>
                                    <option value="vehicle" {{ old('provider_type') === 'vehicle' ? 'selected' : '' }}>Vehicle Rental Provider</option>
                                    <option value="both" {{ old('provider_type') === 'both' ? 'selected' : '' }}>Both</option>
                                </select>
                                @error('provider_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Note:</strong> Your provider account will require verification by an administrator before you can start listing services on the platform.
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check mr-2"></i>Create Provider Account
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Benefits Section -->
                <div class="card mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-star mr-2"></i>Provider Benefits</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Earn money from your unused parking spaces or vehicles</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Manage your listings with an easy-to-use dashboard</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Set your own pricing and availability</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Get real-time notifications for booking requests</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i>Track your revenue with detailed analytics</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
