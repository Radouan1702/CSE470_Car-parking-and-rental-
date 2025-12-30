@extends('layouts.carbook')
@section('title', 'Add Vehicle')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 220px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 220px;">
      <div class="col-md-9 ftco-animate pb-5">
        <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('provider.dashboard') }}">Provider <i class="ion-ios-arrow-forward"></i></a></span> <span>Add Vehicle <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Add Vehicle</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-car mr-2"></i>New Vehicle</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('vehicle.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="vehicle_type">Vehicle Type *</label>
                                    <input type="text" name="vehicle_type" id="vehicle_type" class="form-control" value="{{ old('vehicle_type') }}" required>
                                    @error('vehicle_type')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="model">Model *</label>
                                    <input type="text" name="model" id="model" class="form-control" value="{{ old('model') }}" required>
                                    @error('model')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="capacity">Capacity *</label>
                                    <input type="number" name="capacity" id="capacity" class="form-control" value="{{ old('capacity') }}" required>
                                    @error('capacity')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="pickup_location">Pickup Location</label>
                                    <input type="text" name="pickup_location" id="pickup_location" class="form-control" value="{{ old('pickup_location') }}">
                                    @error('pickup_location')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="base_fee">Base Fee ($)</label>
                                    <input type="number" name="base_fee" id="base_fee" step="0.01" min="0" class="form-control" value="{{ old('base_fee', 0) }}">
                                    @error('base_fee')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="hourly_rate">Per-Hour Rate ($/hour)</label>
                                    <input type="number" name="hourly_rate" id="hourly_rate" step="0.01" min="0" class="form-control" value="{{ old('hourly_rate', 0) }}">
                                    @error('hourly_rate')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="per_km_rate">Per-KM Rate ($/km)</label>
                                    <input type="number" name="per_km_rate" id="per_km_rate" step="0.01" min="0" class="form-control" value="{{ old('per_km_rate', 0) }}">
                                    @error('per_km_rate')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="photo">Vehicle Photo</label>
                                <input type="file" name="photo" id="photo" accept="image/*" class="form-control-file">
                                <small class="form-text text-muted">Optional. JPG, PNG. Max 2MB.</small>
                                @error('photo')<small class="text-danger d-block">{{ $message }}</small>@enderror
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="fas fa-times mr-2"></i>Cancel</a>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-check mr-2"></i>Save Vehicle</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
