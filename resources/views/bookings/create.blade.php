@extends('layouts.carbook')
@section('title', 'Book Parking - ' . $parking->title)

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
              <span class="mr-2"><a href="{{ route('parking.browse') }}">Browse Parking <i class="ion-ios-arrow-forward"></i></a></span> 
              <span class="mr-2"><a href="{{ url('/parking/' . $parking->id) }}">{{ $parking->title }} <i class="ion-ios-arrow-forward"></i></a></span>
              <span>Book Now <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">Book Parking Space</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-calendar-check mr-2"></i>Booking Details</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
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

                        @if(isset($hasAnyAvailability) && !$hasAnyAvailability)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Not bookable yet:</strong> the provider hasn’t set any availability slots for this parking space.
                                Please check back later.
                            </div>
                        @endif

                        <form method="POST" action="{{ route('bookings.store') }}">
                            @csrf
                            <input type="hidden" name="parking_id" value="{{ $parking->id }}">

                            <!-- Car Type Selection -->
                            <div class="form-group">
                                <label for="car_type">Car Type *</label>
                                <select id="car_type" name="car_type" class="form-control @error('car_type') is-invalid @enderror" required>
                                    <option value="">Select Car Type</option>
                                    @foreach($parking->pricing as $pricing)
                                        <option value="{{ $pricing->car_type }}" 
                                                data-rate="{{ $pricing->hourly_rate }}"
                                                {{ old('car_type') === $pricing->car_type ? 'selected' : '' }}>
                                            {{ ucfirst($pricing->car_type) }} - ${{ number_format($pricing->hourly_rate, 2) }}/hour
                                        </option>
                                    @endforeach
                                </select>
                                @error('car_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="row">
                                <!-- Start Date & Time -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="start_datetime">Start Date & Time *</label>
                                        <input type="datetime-local" 
                                               id="start_datetime" 
                                               name="start_datetime" 
                                               class="form-control @error('start_datetime') is-invalid @enderror" 
                                               value="{{ old('start_datetime', $defaultStart ?? '') }}"
                                               min="{{ now()->format('Y-m-d\TH:i') }}"
                                               required>
                                        @error('start_datetime')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <!-- End Date & Time -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="end_datetime">End Date & Time *</label>
                                        <input type="datetime-local" 
                                               id="end_datetime" 
                                               name="end_datetime" 
                                               class="form-control @error('end_datetime') is-invalid @enderror" 
                                               value="{{ old('end_datetime', $defaultEnd ?? '') }}"
                                               min="{{ now()->format('Y-m-d\TH:i') }}"
                                               required>
                                        @error('end_datetime')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Estimated Fare Display -->
                            <div class="alert alert-info" id="fareEstimate" style="display: none;">
                                <h5 class="mb-2"><i class="fas fa-calculator mr-2"></i>Estimated Fare</h5>
                                <p class="mb-1"><strong>Duration:</strong> <span id="duration">-</span></p>
                                <p class="mb-0"><strong>Total Fare:</strong> <span id="totalFare" class="text-success font-weight-bold">$0.00</span></p>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ url('/parking/' . $parking->id) }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left mr-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-success" @if(isset($hasAnyAvailability) && !$hasAnyAvailability) disabled @endif>
                                    <i class="fas fa-check mr-2"></i>Submit Booking Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Parking Details -->
                <div class="card mb-3">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-parking mr-2"></i>Parking Details</h5>
                    </div>
                    @if($parking->photo_path)
                        <img src="{{ asset('storage/' . $parking->photo_path) }}" class="card-img-top" alt="{{ $parking->title }}">
                    @else
                        <img src="{{ asset('carbook/images/car-1.jpg') }}" class="card-img-top" alt="{{ $parking->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $parking->title }}</h5>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt mr-2"></i>{{ $parking->full_address }}
                        </p>
                        @if($parking->description)
                            <hr>
                            <p class="card-text small">{{ Str::limit($parking->description, 100) }}</p>
                        @endif
                    </div>
                </div>

                <!-- Important Notes -->
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="fas fa-exclamation-circle mr-2"></i>Important Notes</h6>
                    </div>
                    <div class="card-body">
                        <ul class="small mb-0">
                            <li>Your booking request will be sent to the provider for approval</li>
                            <li>You will receive a notification once the provider responds</li>
                            <li>Payment is due upon arrival</li>
                            <li>Make sure to arrive on time</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carTypeSelect = document.getElementById('car_type');
    const startInput = document.getElementById('start_datetime');
    const endInput = document.getElementById('end_datetime');
    const fareEstimate = document.getElementById('fareEstimate');
    const durationSpan = document.getElementById('duration');
    const totalFareSpan = document.getElementById('totalFare');

    function calculateFare() {
        const carType = carTypeSelect.value;
        const startDate = new Date(startInput.value);
        const endDate = new Date(endInput.value);

        if (!carType || !startInput.value || !endInput.value) {
            fareEstimate.style.display = 'none';
            return;
        }

        if (endDate <= startDate) {
            fareEstimate.style.display = 'none';
            return;
        }

        // Get hourly rate from selected option
        const selectedOption = carTypeSelect.options[carTypeSelect.selectedIndex];
        const hourlyRate = parseFloat(selectedOption.getAttribute('data-rate'));

        // Calculate hours
        const diffMs = endDate - startDate;
        const hours = diffMs / (1000 * 60 * 60);
        const totalFare = hours * hourlyRate;

        // Format duration
        const days = Math.floor(hours / 24);
        const remainingHours = Math.floor(hours % 24);
        let durationText = '';
        if (days > 0) {
            durationText = `${days} day${days > 1 ? 's' : ''} ${remainingHours} hour${remainingHours !== 1 ? 's' : ''}`;
        } else {
            durationText = `${hours.toFixed(1)} hour${hours !== 1 ? 's' : ''}`;
        }

        durationSpan.textContent = durationText;
        totalFareSpan.textContent = `$${totalFare.toFixed(2)}`;
        fareEstimate.style.display = 'block';
    }

    carTypeSelect.addEventListener('change', calculateFare);
    startInput.addEventListener('change', calculateFare);
    endInput.addEventListener('change', calculateFare);

    // Set minimum end time based on start time
    startInput.addEventListener('change', function() {
        endInput.min = this.value;
        if (endInput.value && endInput.value < this.value) {
            endInput.value = '';
        }
    });
});
</script>
@endsection
