@extends('layouts.carbook')

@push('styles')
<style>
    .provider-header {
        background-image: url('{{ asset('carbook/images/bg_1.jpg') }}');
        background-size: cover;
        background-position: center;
        padding: 60px 0 220px 0;
        position: relative;
        overflow: visible;
    }
    
    .provider-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 1;
    }
    
    .provider-header .container {
        position: relative;
        z-index: 2;
    }
    
    .provider-header h1 {
        color: #ffffff;
    }
    
    .provider-header h1 .brand-text {
        color: #01d28e;
    }

    .rating-form-container {
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin: 40px auto;
        max-width: 700px;
    }

    .rating-form-title {
        color: #333;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .form-subtitle {
        color: #666;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section-title {
        background: #f5f5f5;
        padding: 12px 15px;
        border-radius: 5px;
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .star-rating {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-bottom: 20px;
    }

    .star-rating label {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        margin: 0;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating .star {
        font-size: 48px;
        color: #ddd;
        transition: color 0.2s ease;
        margin-bottom: 5px;
    }

    .star-rating input[type="radio"]:checked ~ .star,
    .star-rating label:hover .star,
    .star-rating label:hover ~ label .star {
        color: #ffc107;
    }

    .star-rating .star-value {
        font-size: 12px;
        color: #666;
        font-weight: 500;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-family: inherit;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #01d28e;
        box-shadow: 0 0 5px rgba(1, 210, 142, 0.2);
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .checkbox-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .checkbox-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .checkbox-item input[type="checkbox"] {
        margin-top: 3px;
        cursor: pointer;
    }

    .checkbox-item label {
        margin: 0;
        cursor: pointer;
        font-weight: normal;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #e0e0e0;
    }

    .btn-primary {
        background: #01d28e;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s ease;
        flex: 1;
        text-align: center;
    }

    .btn-primary:hover {
        background: #00c074;
    }

    .btn-secondary {
        background: #f5f5f5;
        color: #333;
        border: 1px solid #ddd;
        padding: 12px 30px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        flex: 1;
        text-align: center;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #e0e0e0;
        text-decoration: none;
        color: #333;
    }

    .booking-info {
        background: #f9f9f9;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 30px;
    }

    .booking-info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .booking-info-row:last-child {
        margin-bottom: 0;
    }

    .booking-info-label {
        color: #666;
        font-weight: 500;
    }

    .booking-info-value {
        color: #333;
        font-weight: 600;
    }

    .alert {
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .alert-danger {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #ef5350;
    }

    .rating-display {
        text-align: center;
        margin: 20px 0;
    }

    .rating-display .stars {
        font-size: 36px;
        color: #ffc107;
        margin-bottom: 10px;
    }

    .rating-display .rating-text {
        font-size: 14px;
        color: #666;
    }
</style>
@endpush

@section('content')

<section class="provider-header">
    <div class="container">
        <h1><span class="brand-text">Car</span>PR - <span style="color: #ffffff;">Rate Customer</span></h1>
        <p style="font-size: 16px; margin: 0;">Share your experience with this customer</p>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="rating-form-container">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <strong>Oops!</strong> Please fix the following errors:
                            <ul style="margin-bottom: 0; padding-left: 20px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <h2 class="rating-form-title">Rate {{ $booking->user->name }}</h2>
                    <p class="form-subtitle">Your feedback helps build trust in our community</p>

                    <!-- Booking Details -->
                    <div class="booking-info">
                        <div class="booking-info-row">
                            <span class="booking-info-label">Customer Name:</span>
                            <span class="booking-info-value">{{ $booking->user->name }}</span>
                        </div>
                        <div class="booking-info-row">
                            <span class="booking-info-label">Booking Period:</span>
                            <span class="booking-info-value">
                                {{ \Carbon\Carbon::parse($booking->check_in)->format('M d, Y') }} → 
                                {{ \Carbon\Carbon::parse($booking->check_out)->format('M d, Y') }}
                            </span>
                        </div>
                        <div class="booking-info-row">
                            <span class="booking-info-label">Location:</span>
                            <span class="booking-info-value">{{ $booking->parking->location ?? 'N/A' }}</span>
                        </div>
                    </div>

                    <!-- Rating Form -->
                    <form action="{{ route('provider.ratings.store', ['bookingId' => $booking->id, 'bookingType' => 'parking']) }}" method="POST">
                        @csrf

                        <!-- Overall Rating -->
                        <div class="form-section">
                            <div class="form-section-title">Overall Rating</div>
                            
                            <div style="text-align: center; margin-bottom: 30px;">
                                <div class="star-rating" id="starRating">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <label style="order: {{ 6 - $i }};">
                                            <input type="radio" name="rating" value="{{ $i }}" required>
                                            <i class="fas fa-star star"></i>
                                            <span class="star-value">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</span>
                                        </label>
                                    @endfor
                                </div>
                            </div>

                            <div class="rating-display" id="ratingDisplay" style="display: none;">
                                <div class="stars" id="displayStars"></div>
                                <div class="rating-text" id="ratingLabel"></div>
                            </div>
                        </div>

                        <!-- Review Text -->
                        <div class="form-section">
                            <div class="form-section-title">Your Review (Optional)</div>
                            <div class="form-group">
                                <label for="review">Share your experience with this customer</label>
                                <textarea 
                                    id="review" 
                                    name="review" 
                                    placeholder="Tell other providers about your experience..."></textarea>
                            </div>
                        </div>

                        <!-- Rating Criteria -->
                        <div class="form-section">
                            <div class="form-section-title">Customer Behavior</div>
                            <div class="checkbox-group">
                                <div class="checkbox-item">
                                    <input type="checkbox" id="punctuality" name="punctuality" value="1">
                                    <label for="punctuality">Punctual & Reliable</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="communication" name="communication" value="1">
                                    <label for="communication">Good Communication</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="cleanliness" name="cleanliness" value="1">
                                    <label for="cleanliness">Respectful of Property</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="customer_behavior" name="customer_behavior" value="1">
                                    <label for="customer_behavior">Professional Behavior</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="left_clean" name="left_clean" value="1">
                                    <label for="left_clean">Left Property Clean</label>
                                </div>
                                <div class="checkbox-item">
                                    <input type="checkbox" id="vehicle_condition" name="vehicle_condition" value="1">
                                    <label for="vehicle_condition">No Vehicle Damage</label>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <a href="{{ route('provider.bookings.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-check mr-2"></i>Submit Rating
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Star rating display
    const starRadios = document.querySelectorAll('input[name="rating"]');
    const ratingDisplay = document.getElementById('ratingDisplay');
    const displayStars = document.getElementById('displayStars');
    const ratingLabel = document.getElementById('ratingLabel');

    const ratingLabels = {
        5: { text: 'Excellent', emoji: '⭐⭐⭐⭐⭐' },
        4: { text: 'Very Good', emoji: '⭐⭐⭐⭐' },
        3: { text: 'Good', emoji: '⭐⭐⭐' },
        2: { text: 'Fair', emoji: '⭐⭐' },
        1: { text: 'Poor', emoji: '⭐' }
    };

    starRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const rating = this.value;
            displayStars.textContent = ratingLabels[rating].emoji;
            ratingLabel.textContent = ratingLabels[rating].text;
            ratingDisplay.style.display = 'block';
        });
    });
</script>

@endsection
