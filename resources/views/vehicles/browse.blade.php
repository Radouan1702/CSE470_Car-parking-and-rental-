@extends('layouts.carbook')
@section('title', 'Browse Vehicles')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Rent Vehicles <i class="ion-ios-arrow-forward"></i></span></p>
                <h1 class="mb-3 bread">Find Your Perfect Vehicle</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <!-- Search and Filter Section -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('vehicles.browse') }}" method="GET" id="filterForm">
                            <div class="row">
                                <!-- Location Search -->
                                <div class="col-md-3 mb-3">
                                    <label><i class="fas fa-map-marker-alt"></i> Pickup Location</label>
                                    <input type="text" name="location" class="form-control" placeholder="Enter location" value="{{ request('location') }}" id="locationInput">
                                    <input type="hidden" name="latitude" id="latitude" value="{{ request('latitude') }}">
                                    <input type="hidden" name="longitude" id="longitude" value="{{ request('longitude') }}">
                                </div>

                                <!-- Vehicle Type Filter -->
                                <div class="col-md-3 mb-3">
                                    <label><i class="fas fa-car"></i> Vehicle Type</label>
                                    <select name="vehicle_type" class="form-control">
                                        <option value="">All Types</option>
                                        <option value="truck" {{ request('vehicle_type') == 'truck' ? 'selected' : '' }}>Truck</option>
                                        <option value="hiace" {{ request('vehicle_type') == 'hiace' ? 'selected' : '' }}>Hiace</option>
                                        <option value="covered_van" {{ request('vehicle_type') == 'covered_van' ? 'selected' : '' }}>Covered Van</option>
                                        <option value="ambulance" {{ request('vehicle_type') == 'ambulance' ? 'selected' : '' }}>Ambulance</option>
                                        <option value="car" {{ request('vehicle_type') == 'car' ? 'selected' : '' }}>Car</option>
                                        <option value="suv" {{ request('vehicle_type') == 'suv' ? 'selected' : '' }}>SUV</option>
                                        <option value="other" {{ request('vehicle_type') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>

                                <!-- Minimum Capacity -->
                                <div class="col-md-2 mb-3">
                                    <label><i class="fas fa-users"></i> Min. Capacity</label>
                                    <input type="number" name="min_capacity" class="form-control" min="1" placeholder="Seats" value="{{ request('min_capacity') }}">
                                </div>

                                <!-- Sort By -->
                                <div class="col-md-2 mb-3">
                                    <label><i class="fas fa-sort"></i> Sort By</label>
                                    <select name="sort" class="form-control">
                                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                    </select>
                                </div>

                                <!-- Search Button -->
                                <div class="col-md-2 mb-3">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicles Grid -->
        <div class="row">
            @forelse($vehicles as $vehicle)
                <div class="col-md-4">
                    <div class="card mb-4 shadow-sm">
                        <img src="{{ $vehicle->getFirstPhotoUrl() }}" class="card-img-top" alt="{{ $vehicle->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge badge-info mb-2">{{ ucfirst(str_replace('_', ' ', $vehicle->vehicle_type)) }}</span>
                            <h5 class="card-title">{{ $vehicle->title }}</h5>
                            <p class="text-muted mb-2">
                                <i class="fas fa-map-marker-alt"></i> {{ $vehicle->pickup_location }}
                            </p>
                            
                            @if($vehicle->pricing)
                            <div class="pricing-info mb-3">
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-dollar-sign"></i> Base Fee:</span>
                                    <strong>৳{{ number_format($vehicle->pricing->base_fee, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-clock"></i> Per Hour:</span>
                                    <strong>৳{{ number_format($vehicle->pricing->hourly_rate, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span><i class="fas fa-road"></i> Per KM:</span>
                                    <strong>৳{{ number_format($vehicle->pricing->per_km_rate, 2) }}</strong>
                                </div>
                            </div>
                            @endif

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    @if($vehicle->capacity)
                                        <i class="fas fa-users"></i> {{ $vehicle->capacity }} seats
                                    @endif
                                </div>
                                <div>
                                    <i class="fas fa-star text-warning"></i> {{ $vehicle->averageRating() }}
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('vehicles.public.show', $vehicle) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-info-circle"></i> Details
                                </a>
                                @auth
                                    <a href="{{ route('rentals.create', $vehicle) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-calendar-check"></i> Rent Now
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-sign-in-alt"></i> Login to Rent
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle fa-3x mb-3"></i>
                        <h4>No vehicles found</h4>
                        <p>Try adjusting your search filters or check back later for new listings.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="row mt-4">
            <div class="col-md-12">
                {{ $vehicles->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</section>

<!-- Google Maps API for Location Autocomplete -->
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&libraries=places"></script>
<script>
    // Initialize Google Places Autocomplete
    function initAutocomplete() {
        const input = document.getElementById('locationInput');
        const autocomplete = new google.maps.places.Autocomplete(input);

        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            if (place.geometry) {
                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof google !== 'undefined') {
            initAutocomplete();
        }
    });
</script>
@endsection
