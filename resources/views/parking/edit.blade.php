@extends('layouts.carbook')
@section('title', 'Edit Parking Listing')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('parking.index') }}">My Parking <i class="ion-ios-arrow-forward"></i></a></span> <span>Edit Listing <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Edit Parking Listing</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="fas fa-edit mr-2"></i>Edit: {{ $parking->title }}</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('parking.update', $parking) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label for="title">Parking Title *</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $parking->title) }}" required class="form-control">
                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $parking->description) }}</textarea>
                                @error('description')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="full_address">Full Address *</label>
                                <textarea name="full_address" id="full_address" rows="2" required class="form-control">{{ old('full_address', $parking->full_address) }}</textarea>
                                @error('full_address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            @if($parking->photo_path)
                                <div class="form-group">
                                    <label>Current Photo</label><br>
                                    <img src="{{ asset('storage/' . $parking->photo_path) }}" alt="{{ $parking->title }}" class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="photo">Change Photo</label>
                                <input type="file" name="photo" id="photo" accept="image/*" class="form-control-file">
                                <small class="form-text text-muted">JPG, JPEG or PNG. Max 2MB.</small>
                                @error('photo')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="card bg-light mb-4">
                                <div class="card-body">
                                    <h5 class="card-title"><i class="fas fa-dollar-sign mr-2"></i>Hourly Pricing by Car Size</h5>
                                    <div class="row">
                                        @php
                                            $pricingMap = $parking->pricing->keyBy('car_type');
                                        @endphp

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="price_small">Small Car (TK/hr) *</label>
                                                <input type="number" name="price_small" id="price_small" step="0.01" min="0" 
                                                    value="{{ old('price_small', $pricingMap->get('small')->hourly_rate ?? '') }}" required class="form-control">
                                                @error('price_small')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="price_medium">Medium Car (TK/hr) *</label>
                                                <input type="number" name="price_medium" id="price_medium" step="0.01" min="0" 
                                                    value="{{ old('price_medium', $pricingMap->get('medium')->hourly_rate ?? '') }}" required class="form-control">
                                                @error('price_medium')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="price_large">Large Car (TK/hr) *</label>
                                                <input type="number" name="price_large" id="price_large" step="0.01" min="0" 
                                                    value="{{ old('price_large', $pricingMap->get('large')->hourly_rate ?? '') }}" required class="form-control">
                                                @error('price_large')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="status">Status *</label>
                                <select name="status" id="status" required class="form-control">
                                    <option value="active" {{ old('status', $parking->status) === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $parking->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('parking.show', $parking) }}" class="btn btn-secondary">
                                    <i class="fas fa-times mr-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-2"></i>Update Parking Listing
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <form method="POST" action="{{ route('parking.destroy', $parking) }}" onsubmit="return confirm('Are you sure you want to delete this parking listing? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash mr-2"></i>Delete This Parking Listing
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
