@extends('layouts.carbook')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <div class="hero-wrap ftco-degree-bg" style="background-image: url('{{ asset('carbook/images/bg_1.jpg') }}');" data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text justify-content-start align-items-center justify-content-center">
                <div class="col-lg-8 ftco-animate">
                    <div class="text w-100 text-center mb-md-5 pb-md-5">
                        <h1 class="mb-4">Fast &amp; Easy Way To Rent A Car or Find Parking</h1>
                        <p style="font-size: 18px;">Your trusted platform for car rentals and parking solutions. Making transportation easier, one booking at a time.</p>
                        <div class="mt-5">
                            <a href="{{ url('/parking/browse') }}" class="btn btn-primary btn-lg mr-2">Browse Parking</a>
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Become a Provider</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <section class="ftco-section ftco-no-pt bg-light">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-12 featured-top">
                    <div class="row no-gutters">
                        <div class="col-md-4 d-flex align-items-center">
                            <form action="{{ url('/parking/browse') }}" method="GET" class="request-form ftco-animate bg-primary">
                                <h2>Find Parking</h2>
                                <div class="form-group">
                                    <label for="" class="label">Location</label>
                                    <input type="text" name="location" class="form-control" placeholder="City, Address, Area">
                                </div>
                                <div class="form-group">
                                    <label for="" class="label">Car Type</label>
                                    <select name="car_type" class="form-control car-type-select">
                                        <option value="">Any</option>
                                        <option value="small">Small</option>
                                        <option value="medium">Medium</option>
                                        <option value="large">Large</option>
                                    </select>
                                </div>
                                <div class="d-flex">
                                    <div class="form-group mr-2">
                                        <label for="" class="label">Check-in date</label>
                                        <input type="text" name="date" class="form-control" id="book_pick_date" placeholder="Date">
                                    </div>
                                    <div class="form-group ml-2">
                                        <label for="" class="label">Time</label>
                                        <input type="text" name="time" class="form-control" id="time_pick" placeholder="Time">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="submit" value="Search Parking Now" class="btn btn-secondary py-3 px-4">
                                </div>
                            </form>
                        </div>
                        <div class="col-md-8 d-flex align-items-center">
                            <div class="services-wrap rounded-right w-100">
                                <h3 class="heading-section mb-4">Better Way to Find Your Perfect Parking</h3>
                                <div class="row d-flex mb-4">
                                    <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                                        <div class="services w-100 text-center">
                                            <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-route"></span></div>
                                            <div class="text w-100">
                                                <h3 class="heading mb-2">Choose Your Location</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                                        <div class="services w-100 text-center">
                                            <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-handshake"></span></div>
                                            <div class="text w-100">
                                                <h3 class="heading mb-2">Select the Best Deal</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-flex align-self-stretch ftco-animate">
                                        <div class="services w-100 text-center">
                                            <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-rent"></span></div>
                                            <div class="text w-100">
                                                <h3 class="heading mb-2">Reserve Your Spot</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p><a href="{{ url('/parking/browse') }}" class="btn btn-primary py-3 px-4">Browse All Parking</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="ftco-section ftco-about">
        <div class="container">
            <div class="row no-gutters">
                <div class="col-md-6 p-md-5 img img-2 d-flex justify-content-center align-items-center" style="background-image: url({{ asset('carbook/images/about.jpg') }});">
                </div>
                <div class="col-md-6 wrap-about ftco-animate">
                    <div class="heading-section heading-section-white pl-md-5">
                        <span class="subheading">About us</span>
                        <h2 class="mb-4">Welcome to CarPR</h2>

                        <p>CarPR is your trusted platform connecting car owners and parking providers with customers looking for convenient and affordable solutions.</p>
                        <p>Whether you need a reliable car rental for your next trip or a secure parking spot in the city, we've got you covered. Our platform makes it easy to find, compare, and book the perfect option for your needs.</p>
                        <p>Join thousands of satisfied customers who trust CarPR for their transportation and parking needs.</p>
                        <p><a href="{{ url('/parking/browse') }}" class="btn btn-primary py-3 px-4">Browse Parking</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-md-7 text-center heading-section ftco-animate">
                    <span class="subheading">Services</span>
                    <h2 class="mb-3">Our Latest Services</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-wedding-car"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Event Parking</h3>
                            <p>Secure parking spaces for weddings, conferences, and special events.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-transportation"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">City Parking</h3>
                            <p>Convenient parking locations throughout the city at competitive rates.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-car"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Airport Parking</h3>
                            <p>Long-term and short-term parking near major airports.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="services services-2 w-100 text-center">
                        <div class="icon d-flex align-items-center justify-content-center"><span class="flaticon-rent"></span></div>
                        <div class="text w-100">
                            <h3 class="heading mb-2">Car Rentals</h3>
                            <p>Wide selection of vehicles for daily, weekly, or monthly rentals.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="ftco-section ftco-intro" style="background-image: url({{ asset('carbook/images/bg_3.jpg') }});">
        <div class="overlay"></div>
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-md-6 heading-section heading-section-white ftco-animate">
                    <h2 class="mb-3">Do You Want To Earn With Us? So Don't Be Late.</h2>
                    <p>Become a provider and start earning by renting out your parking spaces or vehicles.</p>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Become A Provider</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="ftco-counter ftco-section img bg-light" id="section-counter">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text text-border d-flex align-items-center">
                            <strong class="number" data-number="5">0</strong>
                            <span>Years <br>Experienced</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text text-border d-flex align-items-center">
                            <strong class="number" data-number="100">0</strong>
                            <span>Total <br>Parking Spots</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text text-border d-flex align-items-center">
                            <strong class="number" data-number="500">0</strong>
                            <span>Happy <br>Customers</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 justify-content-center counter-wrap ftco-animate">
                    <div class="block-18">
                        <div class="text d-flex align-items-center">
                            <strong class="number" data-number="50">0</strong>
                            <span>Total <br>Providers</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

<style>
    /* Fix car type dropdown styling */
    .car-type-select {
        background-color: #fff !important;
        color: #000 !important;
        border: 1px solid #ced4da !important;
    }
    
    .car-type-select option {
        background-color: #fff !important;
        color: #000 !important;
    }
    
    .car-type-select:focus {
        background-color: #fff !important;
        color: #000 !important;
        border-color: #01d28e !important;
        box-shadow: 0 0 0 0.2rem rgba(1, 210, 142, 0.25) !important;
    }
    
    .car-type-select:hover {
        background-color: #fff !important;
        color: #000 !important;
    }
</style>
