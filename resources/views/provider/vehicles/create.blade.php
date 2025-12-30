@extends('layouts.carbook')
@section('title', 'Create Vehicle Listing')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Create Vehicle Listing <i class="ion-ios-arrow-forward"></i></span></p>
                <h1 class="mb-3 bread">List Your Vehicle</h1>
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
                        <h4 class="mb-0"><i class="fas fa-car-side"></i> Vehicle Information</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data" id="vehicleForm">
                            @csrf

                            <!-- Basic Information -->
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3"><i class="fas fa-info-circle"></i> Basic Details</h5>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="title">Vehicle Title *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="vehicle_type">Vehicle Type *</label>
                                    <select class="form-control @error('vehicle_type') is-invalid @enderror" id="vehicle_type" name="vehicle_type" required>
                                        <option value="">Select Type</option>
                                        <option value="truck" {{ old('vehicle_type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                        <option value="hiace" {{ old('vehicle_type') == 'hiace' ? 'selected' : '' }}>Hiace</option>
                                        <option value="covered_van" {{ old('vehicle_type') == 'covered_van' ? 'selected' : '' }}>Covered Van</option>
                                        <option value="ambulance" {{ old('vehicle_type') == 'ambulance' ? 'selected' : '' }}>Ambulance</option>
                                        <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                                        <option value="suv" {{ old('vehicle_type') == 'suv' ? 'selected' : '' }}>SUV</option>
                                        <option value="other" {{ old('vehicle_type') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('vehicle_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Vehicle Specifications -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3"><i class="fas fa-cogs"></i> Specifications</h5>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="brand">Brand</label>
                                    <input type="text" class="form-control @error('brand') is-invalid @enderror" id="brand" name="brand" value="{{ old('brand') }}">
                                    @error('brand')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="model">Model</label>
                                    <input type="text" class="form-control @error('model') is-invalid @enderror" id="model" name="model" value="{{ old('model') }}">
                                    @error('model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="year">Year</label>
                                    <input type="number" class="form-control @error('year') is-invalid @enderror" id="year" name="year" min="1900" max="{{ date('Y') + 1 }}" value="{{ old('year') }}">
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="color">Color</label>
                                    <input type="text" class="form-control @error('color') is-invalid @enderror" id="color" name="color" value="{{ old('color') }}">
                                    @error('color')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="license_plate">License Plate</label>
                                    <input type="text" class="form-control @error('license_plate') is-invalid @enderror" id="license_plate" name="license_plate" value="{{ old('license_plate') }}">
                                    @error('license_plate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="capacity">Seating Capacity</label>
                                    <input type="number" class="form-control @error('capacity') is-invalid @enderror" id="capacity" name="capacity" min="1" value="{{ old('capacity') }}">
                                    @error('capacity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="features">Features (comma separated)</label>
                                    <input type="text" class="form-control @error('features') is-invalid @enderror" id="features" name="features" value="{{ old('features') }}" placeholder="e.g., AC, GPS, Bluetooth, Backup Camera">
                                    @error('features')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Pickup Location -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3"><i class="fas fa-map-marked-alt"></i> Pickup Location</h5>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="pickup_location">Pickup Address *</label>
                                    <input type="text" class="form-control @error('pickup_location') is-invalid @enderror" id="pickup_location" name="pickup_location" value="{{ old('pickup_location') }}" required>
                                    <small class="form-text text-muted">Start typing to search location</small>
                                    @error('pickup_location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="pickup_latitude">Latitude</label>
                                    <input type="number" step="any" class="form-control @error('pickup_latitude') is-invalid @enderror" id="pickup_latitude" name="pickup_latitude" value="{{ old('pickup_latitude') }}" readonly>
                                    @error('pickup_latitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="pickup_longitude">Longitude</label>
                                    <input type="number" step="any" class="form-control @error('pickup_longitude') is-invalid @enderror" id="pickup_longitude" name="pickup_longitude" value="{{ old('pickup_longitude') }}" readonly>
                                    @error('pickup_longitude')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12 mb-3">
                                    <div id="map" style="height: 300px; border-radius: 5px;"></div>
                                </div>
                            </div>

                            <!-- Pricing -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3"><i class="fas fa-dollar-sign"></i> Rental Terms & Pricing</h5>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="base_fee">Base Fee (৳) *</label>
                                    <input type="number" step="0.01" class="form-control @error('base_fee') is-invalid @enderror" id="base_fee" name="base_fee" value="{{ old('base_fee') }}" required min="0">
                                    @error('base_fee')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="hourly_rate">Per Hour Rate (৳) *</label>
                                    <input type="number" step="0.01" class="form-control @error('hourly_rate') is-invalid @enderror" id="hourly_rate" name="hourly_rate" value="{{ old('hourly_rate') }}" required min="0">
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="per_km_rate">Per KM Rate (৳) *</label>
                                    <input type="number" step="0.01" class="form-control @error('per_km_rate') is-invalid @enderror" id="per_km_rate" name="per_km_rate" value="{{ old('per_km_rate') }}" required min="0">
                                    @error('per_km_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="minimum_hours">Minimum Hours *</label>
                                    <input type="number" class="form-control @error('minimum_hours') is-invalid @enderror" id="minimum_hours" name="minimum_hours" value="{{ old('minimum_hours', 1) }}" required min="1">
                                    @error('minimum_hours')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Photos -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h5 class="border-bottom pb-2 mb-3"><i class="fas fa-images"></i> Vehicle Photos</h5>
                                </div>

                                <div class="col-md-12 mb-3">
                                    <label for="photos">Upload Photos (Max 5 images)</label>
                                    <input type="file" class="form-control-file @error('photos.*') is-invalid @enderror" id="photos" name="photos[]" multiple accept="image/*">
                                    <small class="form-text text-muted">You can select multiple images. Supported formats: JPEG, PNG, JPG, GIF (Max: 2MB each)</small>
                                    @error('photos.*')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-12">
                                    <div id="preview" class="row"></div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-check"></i> Create Vehicle Listing
                                    </button>
                                    <a href="{{ route('vehicles.index') }}" class="btn btn-secondary btn-lg">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Maps API -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script>
<script>
    let map, marker;

    function initMap() {
        // Default location (Dhaka, Bangladesh)
        const defaultLocation = { lat: 23.8103, lng: 90.4125 };

        map = new google.maps.Map(document.getElementById('map'), {
            center: defaultLocation,
            zoom: 13
        });

        marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true
        });

        // Update coordinates when marker is dragged
        google.maps.event.addListener(marker, 'dragend', function() {
            const position = marker.getPosition();
            document.getElementById('pickup_latitude').value = position.lat();
            document.getElementById('pickup_longitude').value = position.lng();
        });

        // Autocomplete for address
        const input = document.getElementById('pickup_location');
        const autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.bindTo('bounds', map);

        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();

            if (!place.geometry) {
                return;
            }

            if (place.geometry.viewport) {
                map.fitBounds(place.geometry.viewport);
            } else {
                map.setCenter(place.geometry.location);
                map.setZoom(17);
            }

            marker.setPosition(place.geometry.location);
            document.getElementById('pickup_latitude').value = place.geometry.location.lat();
            document.getElementById('pickup_longitude').value = place.geometry.location.lng();
        });
    }

    // Image preview
    document.getElementById('photos').addEventListener('change', function(e) {
        const preview = document.getElementById('preview');
        preview.innerHTML = '';

        if (this.files) {
            [].forEach.call(this.files, function(file) {
                if (!/\.(jpe?g|png|gif)$/i.test(file.name)) return;

                const reader = new FileReader();
                reader.addEventListener('load', function() {
                    const div = document.createElement('div');
                    div.className = 'col-md-3 mb-3';
                    div.innerHTML = '<img src="' + this.result + '" class="img-thumbnail" style="height: 150px; object-fit: cover;">';
                    preview.appendChild(div);
                });
                reader.readAsDataURL(file);
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof google !== 'undefined') {
            initMap();
        }
    });
</script>
@endsection
