@extends('layouts.carbook')
@section('title', 'Create Parking Listing')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('parking.index') }}">My Parking <i class="ion-ios-arrow-forward"></i></a></span> <span>Create Listing <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Create Parking Listing</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle mr-2"></i>New Parking Listing</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('parking.store') }}" enctype="multipart/form-data">
                            @csrf

                            <!-- Title -->
                            <div class="form-group">
                                <label for="title">Parking Title *</label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required class="form-control">
                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Full Address -->
                            <div class="form-group">
                                <label for="full_address">Full Address *</label>
                                <textarea name="full_address" id="full_address" rows="2" required class="form-control">{{ old('full_address') }}</textarea>
                                @error('full_address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Photo -->
                            <div class="form-group">
                                <label for="photo">Parking Photo</label>
                                <input type="file" name="photo" id="photo" accept="image/*" class="form-control-file">
                                <small class="form-text text-muted">JPG, JPEG or PNG. Max 2MB.</small>
                                @error('photo')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Pricing Section -->
                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-dollar-sign mr-2"></i>Hourly Pricing by Car Size</h5>
                                    <div class="row">
                                        <!-- Small Car -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="price_small">Small Car ($/hr) *</label>
                                                <input type="number" name="price_small" id="price_small" step="0.01" min="0" value="{{ old('price_small') }}" required class="form-control">
                                                @error('price_small')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Medium Car -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="price_medium">Medium Car ($/hr) *</label>
                                                <input type="number" name="price_medium" id="price_medium" step="0.01" min="0" value="{{ old('price_medium') }}" required class="form-control">
                                                @error('price_medium')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Large Car -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="price_large">Large Car ($/hr) *</label>
                                                <input type="number" name="price_large" id="price_large" step="0.01" min="0" value="{{ old('price_large') }}" required class="form-control">
                                                @error('price_large')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="form-group">
                                <label for="status">Status *</label>
                                <select name="status" id="status" required class="form-control">
                                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('parking.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check mr-2"></i>Create Parking Listing
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
