@extends('layouts.carbook')
@section('title', 'My Parking Listings')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('provider.index') }}">Provider <i class="ion-ios-arrow-forward"></i></a></span> <span>My Parking Listings <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">My Parking Listings</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-md-6">
                <h3>Manage Your Parking Spaces</h3>
            </div>
            <div class="col-md-6 text-right">
                <a href="{{ route('parking.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle mr-2"></i>Add New Parking
                </a>
            </div>
        </div>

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
            @if($parkingListings->count() > 0)
                @foreach($parkingListings as $parking)
                    <div class="col-md-4 ftco-animate">
                        <div class="car-wrap rounded ftco-animate">
                            @if($parking->photo_path)
                                <div class="img rounded d-flex align-items-end" style="background-image: url({{ asset('storage/' . $parking->photo_path) }}); height: 250px;">
                                    <div class="price-wrap d-flex">
                                        <span class="badge {{ $parking->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                            {{ ucfirst($parking->status) }}
                                        </span>
                                    </div>
                                </div>
                            @else
                                <div class="img rounded d-flex align-items-center justify-content-center" style="background-color: #e9ecef; height: 250px; position: relative;">
                                    <span class="text-muted"><i class="fas fa-image fa-3x"></i></span>
                                    <div class="price-wrap d-flex" style="position: absolute; bottom: 0; left: 0;">
                                        <span class="badge {{ $parking->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                                            {{ ucfirst($parking->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="text">
                                <h2 class="mb-0"><a href="{{ route('parking.show', $parking) }}">{{ $parking->title }}</a></h2>
                                <div class="d-flex mb-2">
                                    <span class="cat"><i class="fas fa-map-marker-alt"></i> {{ Str::limit($parking->full_address, 30) }}</span>
                                </div>
                                <p class="d-flex mb-0 text-muted">
                                    <small><i class="fas fa-bell"></i> {{ $parking->requests_count }} booking(s)</small>
                                </p>
                                <p class="d-flex mb-0 d-block mt-3">
                                    <a href="{{ route('parking.show', $parking) }}" class="btn btn-primary py-2 mr-1" style="flex: 1;">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <a href="{{ route('parking.edit', $parking) }}" class="btn btn-warning py-2 mr-1" style="flex: 1;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="{{ route('parking.availability', $parking) }}" class="btn btn-success py-2" style="flex: 1;">
                                        <i class="fas fa-calendar"></i> Availability
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-md-12 text-center mt-5">
                    {{ $parkingListings->links() }}
                </div>
            @else
                <div class="col-md-12">
                    <div class="card text-center py-5">
                        <div class="card-body">
                            <i class="fas fa-parking fa-5x text-muted mb-4"></i>
                            <h3 class="mt-2">No parking listings</h3>
                            <p class="text-muted">Get started by creating a new parking listing.</p>
                            <div class="mt-4">
                                <a href="{{ route('parking.create') }}" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus-circle mr-2"></i>Add New Parking
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
