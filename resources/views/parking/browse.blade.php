@extends('layouts.carbook')

@section('title', 'Browse Parking')

@section('content')
    <!-- Page Header -->
    <section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Parking <i class="ion-ios-arrow-forward"></i></span></p>
                    <h1 class="mb-3 bread">Browse Available Parking</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Parking Listings -->
    <section class="ftco-section bg-light">
        <div class="container">
            <!-- Search Filter -->
            <div class="row mb-5">
                <div class="col-md-12">
                    <form action="{{ url('/parking/browse') }}" method="GET" class="bg-white p-4 rounded">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" placeholder="Search by location" value="{{ request('location') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Car Type</label>
                                <select name="car_type" class="form-control car-type-select">
                                    <option value="">Any</option>
                                    <option value="small" {{ request('car_type') == 'small' ? 'selected' : '' }}>Small</option>
                                    <option value="medium" {{ request('car_type') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="large" {{ request('car_type') == 'large' ? 'selected' : '' }}>Large</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="active" {{ request('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label>Date</label>
                                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>From</label>
                                <input type="time" name="start_time" class="form-control" value="{{ request('start_time') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>To</label>
                                <input type="time" name="end_time" class="form-control" value="{{ request('end_time') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Map (Feature #1: Interactive map browsing) -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="bg-white p-3 rounded">
                        <h5 class="mb-3">Map View</h5>
                        <div id="parking-map" style="height: 380px; width: 100%;"></div>
                        <small class="text-muted d-block mt-2">
                            Pins appear for listings with saved coordinates (auto-geocoded from address on create/update).
                        </small>
                    </div>
                </div>
            </div>

            <!-- Parking Grid -->
            <div class="row">
                @forelse($parkingListings as $parking)
                    <div class="col-md-4 ftco-animate">
                        <div class="car-wrap rounded ftco-animate">
                            <div class="img rounded d-flex align-items-end" style="background-image: url({{ $parking->photo_path ? asset('storage/' . $parking->photo_path) : asset('carbook/images/car-1.jpg') }}); height: 250px;">
                            </div>
                            <div class="text">
                                <h2 class="mb-0"><a href="{{ url('/parking/' . $parking->id) }}">{{ $parking->title }}</a></h2>
                                <div class="d-flex mb-3">
                                    <span class="cat">{{ ucfirst($parking->status) }}</span>
                                    <p class="price ml-auto">
                                        ${{ $parking->pricing->min('hourly_rate') ?? 'N/A' }} 
                                        <span>/hour</span>
                                    </p>
                                </div>
                                <p class="d-flex mb-0 d-block">
                                    <a href="{{ url('/parking/' . $parking->id) }}" class="btn btn-primary py-2 mr-1">View Details</a>
                                    @auth
                                        <a href="{{ route('bookings.create', $parking->id) }}" class="btn btn-secondary py-2 ml-1">Book Now</a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-secondary py-2 ml-1">Login to Book</a>
                                    @endauth
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="alert alert-info text-center">
                            <h4>No Parking Spaces Available</h4>
                            <p>Check back later or try different search criteria.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($parkingListings->hasPages())
                <div class="row mt-5">
                    <div class="col text-center">
                        <div class="block-27">
                            {{ $parkingListings->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <style>
        /* Custom styling for car type selector */
        .car-type-select {
            background-color: #000;
            color: #fff;
            border: 2px solid #333;
        }
        
        .car-type-select option {
            background-color: #000;
            color: #fff;
        }
        
        .car-type-select:focus {
            background-color: #000;
            color: #fff;
            border-color: #01d28e;
            box-shadow: 0 0 0 0.2rem rgba(1, 210, 142, 0.25);
        }
    </style>

    <!-- Leaflet (no API key required) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
      (function () {
        const el = document.getElementById('parking-map');
        if (!el || typeof L === 'undefined') return;

        const items = @json($mapPoints);

        const points = items.filter(p => p.lat && p.lng);
        const center = points.length ? [points[0].lat, points[0].lng] : [23.8103, 90.4125]; // Dhaka fallback

        const map = L.map('parking-map').setView(center, points.length ? 12 : 6);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        points.forEach(p => {
          const marker = L.marker([p.lat, p.lng]).addTo(map);
          marker.bindPopup(`<strong>${p.title}</strong><br>${p.address}<br><a href="${p.url}">View</a>`);
        });
      })();
    </script>
@endsection
