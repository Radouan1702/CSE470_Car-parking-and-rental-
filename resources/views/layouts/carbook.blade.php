<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CarPR') }} - @yield('title', 'Car Rental & Parking Platform')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">

    <!-- Styles -->
    <!-- Icons (Font Awesome 5 for `fas fa-*` classes used across CarPR menus/pages) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('carbook/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('carbook/css/style.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">Car<span>PR</span></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item {{ request()->is('/') ? 'active' : '' }}">
                        <a href="{{ url('/') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item {{ request()->is('parking*') ? 'active' : '' }}">
                        <a href="{{ route('parking.browse') }}" class="nav-link">Parking</a>
                    </li>
                    @auth
                        @if(Auth::user()->isProvider())
                            <li class="nav-item {{ request()->is('vehicle/create') ? 'active' : '' }}">
                                <a href="{{ route('vehicle.create') }}" class="nav-link">Add Vehicle</a>
                            </li>
                        @endif
                    @endauth
                    <li class="nav-item {{ request()->is('rentals*') ? 'active' : '' }}">
                        <a href="{{ route('rentals.browse') }}" class="nav-link">Car Rentals</a>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link">Register</a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                @if(Auth::user()->isAdmin())
                                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt mr-2"></i>Admin Dashboard</a>
                                    <a class="dropdown-item" href="{{ route('admin.providers.index') }}"><i class="fas fa-users mr-2"></i>Manage Providers</a>
                                @elseif(Auth::user()->isProvider())
                                    <a class="dropdown-item" href="{{ route('provider.dashboard') }}"><i class="fas fa-chart-line mr-2"></i>Analytics Dashboard</a>
                                    <a class="dropdown-item" href="{{ route('provider.index') }}"><i class="fas fa-user-cog mr-2"></i>Provider Settings</a>
                                    <a class="dropdown-item" href="{{ route('parking.index') }}"><i class="fas fa-parking mr-2"></i>My Parking Listings</a>
                                    <a class="dropdown-item" href="{{ route('parking.create') }}"><i class="fas fa-plus-circle mr-2"></i>Add New Parking</a>
                                    <a class="dropdown-item" href="{{ route('parking.requests.all') }}"><i class="fas fa-bell mr-2"></i>Booking Requests</a>
                                @else
                                    <a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-home mr-2"></i>Dashboard</a>
                                    <a class="dropdown-item" href="{{ route('parking.browse') }}"><i class="fas fa-search mr-2"></i>Browse Parking</a>
                                @endif
                                <a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user mr-2"></i>Profile</a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt mr-2"></i>Logout</button>
                                </form>
                            </div>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <!-- END nav -->

    <!-- Page Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="ftco-footer ftco-bg-dark ftco-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2"><a href="{{ url('/') }}" class="logo">Car<span>PR</span></a></h2>
                        <p>Your trusted platform for car rentals and parking solutions. Making transportation easier, one booking at a time.</p>
                        <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                            <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                            <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                            <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4 ml-md-5">
                        <h2 class="ftco-heading-2">Information</h2>
                        <ul class="list-unstyled">
                            <li><a href="#" class="py-2 d-block">About</a></li>
                            <li><a href="#" class="py-2 d-block">Services</a></li>
                            <li><a href="#" class="py-2 d-block">Become a Provider</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Customer Support</h2>
                        <ul class="list-unstyled">
                            <li><a href="#" class="py-2 d-block">FAQ</a></li>
                            <li><a href="#" class="py-2 d-block">Payment Options</a></li>
                            <li><a href="#" class="py-2 d-block">How it works</a></li>
                            <li><a href="#" class="py-2 d-block">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Have Questions?</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><span class="icon icon-map-marker"></span><span class="text">Your City, Your Country</span></li>
                                <li><a href="#"><span class="icon icon-phone"></span><span class="text">+123 456 7890</span></a></li>
                                <li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@carpr.com</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 text-center">
                    <p>
                        Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | CarPR Platform
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen">
        <svg class="circular" width="48px" height="48px">
            <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
            <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/>
        </svg>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="{{ asset('carbook/js/jquery.min.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('carbook/js/popper.min.js') }}"></script>
    <script src="{{ asset('carbook/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('carbook/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('carbook/js/aos.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('carbook/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('carbook/js/jquery.timepicker.min.js') }}"></script>
    <script src="{{ asset('carbook/js/scrollax.min.js') }}"></script>
    <script src="{{ asset('carbook/js/main.js') }}"></script>
    

    @stack('scripts')
</body>
</html>
