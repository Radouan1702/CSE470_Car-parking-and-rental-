@extends('layouts.carbook')
@section('title', 'Dashboard')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Dashboard <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">My Dashboard</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-user-circle fa-5x text-primary mb-3"></i>
                        <h3>Welcome back, {{ auth()->user()->name }}!</h3>
                        <p class="text-muted">You're successfully logged in to CarPR.</p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card border-primary h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-search fa-3x text-primary mb-3"></i>
                                <h4 class="card-title">Browse Parking</h4>
                                <p class="card-text text-muted">Find and book parking spaces near you</p>
                                <a href="{{ route('parking.browse') }}" class="btn btn-primary mt-3">
                                    Browse Parking Spaces
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-info h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-calendar-check fa-3x text-info mb-3"></i>
                                <h4 class="card-title">My Bookings</h4>
                                <p class="card-text text-muted">View and manage your reservations</p>
                                <a href="{{ route('bookings.index') }}" class="btn btn-info mt-3">
                                    View My Bookings
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-warning h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-star fa-3x text-warning mb-3"></i>
                                <h4 class="card-title">My Ratings</h4>
                                <p class="card-text text-muted">View and manage your ratings and reviews</p>
                                <a href="{{ route('ratings.user-ratings', auth()->user()->id) }}" class="btn btn-warning mt-3">
                                    View My Ratings
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-secondary h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-credit-card fa-3x text-secondary mb-3"></i>
                                <h4 class="card-title">Payment Methods</h4>
                                <p class="card-text text-muted">Manage your saved payment methods</p>
                                <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary mt-3">
                                    Manage Payment Methods
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card border-success h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-user-plus fa-3x text-success mb-3"></i>
                                <h4 class="card-title">Become a Provider</h4>
                                <p class="card-text text-muted">Start earning by listing your parking spaces</p>
                                @if(!auth()->user()->provider)
                                    <a href="{{ route('provider.create') }}" class="btn btn-success mt-3">
                                        Register as Provider
                                    </a>
                                @else
                                    <a href="{{ route('provider.index') }}" class="btn btn-success mt-3">
                                        Go to Provider Dashboard
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
