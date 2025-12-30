@extends('layouts.carbook')

@section('title', 'Car Rentals')

@section('content')
    <!-- Page Header -->
    <section class="hero-wrap hero-wrap-2 js-fullheight" 
        style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}');"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
                <div class="col-md-9 ftco-animate pb-5">
                    <p class="breadcrumbs">
                        <span class="mr-2"><a href="{{ url('/') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
                        <span>Car Rentals <i class="ion-ios-arrow-forward"></i></span>
                    </p>
                    <h1 class="mb-3 bread">Browse Cars for Rent</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Rental Listings -->
    <section class="ftco-section bg-light">
        <div class="container">
            
        <!--Popup Messages-->
           
        @if(session('success'))
        <script>
        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
        </script>
        @endif



            <!-- Search Filter -->
            <div class="row mb-5">
                <div class="col-md-12">
                    <form method="GET" action="{{ route('rentals.browse') }}" class="bg-white p-4 rounded">
                        <div class="row">
                            <div class="col-md-10 mb-3">
                                <label>Vehicle Type</label>
                                <select name="vehicle_type" class="form-control">
                                    <option value="">All</option>
                                    @foreach($allTypes as $type)
                                        <option value="{{ $type }}" {{ request('vehicle_type') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2 mb-3">
                                <label>&nbsp;</label>
                                <button class="btn btn-primary w-100" type="submit">Search</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Rental Grid -->
            <div class="row">
                @forelse($vehicles as $vehicle)
                    <div class="col-md-4 ftco-animate">
                        <div class="car-wrap rounded">
                            <div class="img rounded d-flex align-items-end" 
                                 style="background-image: url('{{ $vehicle->photo ? asset('storage/'.$vehicle->photo) : asset('carbook/images/car-1.jpg') }}'); height: 250px;">
                            </div>
                            <div class="text">
                                <h2 class="mb-0">{{ $vehicle->model }}</h2>
                                <div class="d-flex mb-3">
                                    <span class="cat">{{ $vehicle->vehicle_type }}</span>
                                    <p class="price ml-auto">
                                        ${{ number_format($vehicle->hourly_rate, 2) }} <span>/hour</span>
                                    </p>
                                </div>
                                <p class="mb-2 text-muted small">
                                    Base: ${{ number_format($vehicle->base_fee ?? 0, 2) }} |
                                    Per km: ${{ number_format($vehicle->per_km_rate ?? 0, 2) }}
                                </p>
                              
                                <form method="POST" action="{{ route('rental.store') }}" class="mt-2">
                                    @csrf

                                    <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                                    <div class="form-group">
                                        <label>Start Time</label>
                                        <input type="datetime-local" name="start_time" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label>End Time</label>
                                        <input type="datetime-local" name="end_time" class="form-control" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Destination Address (optional)</label>
                                        <input type="text" name="destination_address" class="form-control" placeholder="e.g., Dhanmondi, Dhaka">
                                        <small class="form-text text-muted">
                                            If provided, the system will try to estimate distance from pickup → destination automatically.
                                        </small>
                                    </div>

                                    <div class="form-group">
                                        <label>Estimated Distance (km)</label>
                                        <input type="number" name="estimated_distance" class="form-control" min="0">
                                        <small class="form-text text-muted">
                                            Estimated fare = base fee + (hours × per-hour) + (km × per-km).
                                        </small>
                                    </div>

                                    <button type="submit" class="btn btn-secondary w-100">
                                        Rent Now
                                    </button>
                                </form>

                                
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="alert alert-info text-center">
                            <h4>No Vehicles Found</h4>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
@endsection
