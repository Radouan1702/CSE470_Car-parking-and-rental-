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

    .booking-card {
        background: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }

    .booking-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 15px;
    }

    .booking-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .status-completed {
        background: #e8f5e9;
        color: #2e7d32;
    }

    .status-active {
        background: #e3f2fd;
        color: #1565c0;
    }

    .status-pending {
        background: #fff3e0;
        color: #f57f17;
    }

    .status-accepted {
        background: #e1f5fe;
        color: #01579b;
    }

    .status-rejected {
        background: #ffebee;
        color: #c62828;
    }

    .booking-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 15px;
    }

    .detail-item {
        font-size: 14px;
    }

    .detail-label {
        color: #666;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .detail-value {
        color: #333;
        font-weight: 600;
    }

    .customer-info {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: #f5f5f5;
        border-radius: 6px;
    }

    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #01d28e;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .booking-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .btn-rate {
        background: #01d28e;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        transition: background 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-rate:hover {
        background: #00c074;
        text-decoration: none;
        color: white;
    }

    .btn-rate:disabled {
        background: #ccc;
        cursor: not-allowed;
    }

    .no-bookings {
        text-align: center;
        padding: 40px 20px;
        background: #f5f5f5;
        border-radius: 8px;
    }

    .no-bookings i {
        font-size: 48px;
        color: #ccc;
        margin-bottom: 15px;
    }

    .no-bookings p {
        color: #666;
        font-size: 16px;
    }

    .btn-tab {
        background: none;
        border: none;
        padding: 12px 20px;
        color: #666;
        font-weight: 500;
        cursor: pointer;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: all 0.3s ease;
    }

    .btn-tab.active {
        color: #01d28e;
        border-bottom-color: #01d28e;
    }

    .btn-tab:hover {
        color: #01d28e;
    }
</style>
@endpush

@section('content')

<section class="provider-header">
    <div class="container">
        <h1><span class="brand-text">Car</span>PR - <span style="color: #ffffff;">My Bookings</span></h1>
        <p style="font-size: 16px; margin: 0;">View and rate your customers</p>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle mr-2"></i>
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-info-circle mr-2"></i>
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-12">
                <!-- Navigation Buttons -->
                <div style="margin-bottom: 30px;">
                    <a href="{{ route('provider.dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                    </a>
                </div>

                <!-- Filter Tabs -->
                <div style="margin-bottom: 30px; border-bottom: 2px solid #e0e0e0;">
                    <button class="btn-tab active" data-status="all">
                        All Bookings ({{ $allCount }})
                    </button>
                    <button class="btn-tab" data-status="pending">
                        Pending ({{ $pendingCount }})
                    </button>
                    <button class="btn-tab" data-status="accepted">
                        Accepted ({{ $acceptedCount }})
                    </button>
                    <button class="btn-tab" data-status="active">
                        Active ({{ $activeCount }})
                    </button>
                    <button class="btn-tab" data-status="completed">
                        Completed ({{ $completedCount }})
                    </button>
                    <button class="btn-tab" data-status="rejected">
                        Cancelled ({{ $cancelledCount }})
                    </button>
                </div>

                <!-- Bookings List -->
                @if($bookings->isEmpty())
                    <div class="no-bookings">
                        <i class="fas fa-inbox"></i>
                        <p>No bookings to display</p>
                    </div>
                @else
                    <div id="bookings-container">
                        @foreach($bookings as $booking)
                            @if($booking->parking && $booking->parking->provider && $booking->parking->provider->user)
                                <div class="booking-card" data-status="{{ $booking->status }}">
                                    <div class="booking-header">
                                        <div>
                                            <h4 style="margin: 0; color: #333;">
                                                Booking #{{ $booking->id }} - {{ $booking->parking->location ?? 'N/A' }}
                                            </h4>
                                        </div>
                                        <span class="booking-status status-{{ $booking->status }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>

                                    <div class="booking-details">
                                        <div class="detail-item">
                                            <div class="detail-label">Customer</div>
                                            <div class="customer-info">
                                                <div class="customer-avatar">
                                                    {{ substr($booking->user->name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <strong>{{ $booking->user->name }}</strong><br>
                                                    <small style="color: #999;">{{ $booking->user->email }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="detail-item">
                                            <div class="detail-label">Booking Period</div>
                                            <div class="detail-value">
                                                {{ \Carbon\Carbon::parse($booking->start_datetime)->format('M d, Y H:i') }} → 
                                                {{ \Carbon\Carbon::parse($booking->end_datetime)->format('M d, Y H:i') }}
                                            </div>
                                        </div>

                                        <div class="detail-item">
                                            <div class="detail-label">Car Type</div>
                                            <div class="detail-value">
                                                {{ ucfirst($booking->car_type) }}
                                            </div>
                                        </div>

                                        <div class="detail-item">
                                            <div class="detail-label">Total Amount</div>
                                            <div class="detail-value" style="color: #01d28e; font-size: 16px;">
                                                ${{ number_format($booking->total_fare ?? $booking->total_amount ?? 0, 2) }}
                                            </div>
                                        </div>

                                        <div class="detail-item">
                                            <div class="detail-label">Payment Status</div>
                                            <div class="detail-value">
                                                <span class="booking-status status-{{ $booking->payment_status ?? 'pending' }}" style="text-transform: capitalize;">
                                                    {{ ucfirst($booking->payment_status ?? 'pending') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="booking-actions">
                                        @php
                                            $hasRated = \App\Models\Rating::where('booking_id', $booking->id)
                                                ->where('booking_type', 'parking')
                                                ->where('rater_id', auth()->id())
                                                ->exists();
                                        @endphp

                                        @php
                                            $canRate = in_array($booking->status, ['accepted', 'active', 'completed']);
                                        @endphp

                                        @if(in_array($booking->status, ['accepted', 'active']) && ($booking->payment_status ?? 'pending') !== 'paid')
                                            <form action="{{ route('parking.requests.complete', ['parking' => $booking->parking_id, 'request' => $booking->id]) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn btn-success" style="padding: 8px 16px;">
                                                    <i class="fas fa-check-circle mr-2"></i>Complete & Charge
                                                </button>
                                            </form>
                                        @elseif(($booking->payment_status ?? 'pending') === 'paid')
                                            <button class="btn btn-light" disabled title="Payment captured">
                                                <i class="fas fa-lock mr-2"></i>Paid
                                            </button>
                                        @endif

                                        @if($canRate && !$hasRated)
                                            <a href="{{ route('provider.ratings.create', ['bookingId' => $booking->id, 'bookingType' => 'parking']) }}" 
                                               class="btn-rate">
                                                <i class="fas fa-star mr-2"></i>Rate Customer
                                            </a>
                                        @elseif($canRate && $hasRated)
                                            <button class="btn-rate" disabled title="You have already rated this customer">
                                                <i class="fas fa-check mr-2"></i>Already Rated
                                            </button>
                                        @else
                                            <button class="btn-rate" disabled title="Rating available after booking is confirmed">
                                                <i class="fas fa-clock mr-2"></i>{{ ucfirst($booking->status) }}
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.btn-tab').forEach(button => {
        button.addEventListener('click', function() {
            const status = this.dataset.status;
            
            document.querySelectorAll('.btn-tab').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            document.querySelectorAll('.booking-card').forEach(card => {
                if (status === 'all' || card.dataset.status === status) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>

@endsection
