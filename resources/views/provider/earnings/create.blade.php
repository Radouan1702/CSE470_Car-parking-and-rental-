@extends('layouts.carbook')

@push('styles')
<style>
    .payout-form-container {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        max-width: 600px;
        margin: 40px auto;
    }

    .balance-display {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 30px;
    }

    .balance-amount {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .balance-label {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.9;
    }

    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 10px;
    }

    .form-control {
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .info-box {
        background: #e7f3ff;
        border-left: 4px solid #1089ff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .info-box i {
        color: #1089ff;
        margin-right: 10px;
    }
</style>
@endpush

@section('content')

<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-end justify-content-start" style="height: 250px;">
            <div class="col-md-9 pb-5">
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('provider.dashboard') }}">Dashboard <i class="ion-ios-arrow-forward"></i></a></span>
                    <span class="mr-2"><a href="{{ route('provider.earnings.index') }}">Earnings <i class="ion-ios-arrow-forward"></i></a></span>
                    <span>Request Payout <i class="ion-ios-arrow-forward"></i></span>
                </p>
                <h1 class="mb-3 bread">Request Payout</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="payout-form-container">
            <div class="balance-display">
                <div class="balance-amount">${{ number_format($availableBalance, 2) }}</div>
                <div class="balance-label">Available Balance</div>
            </div>

            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <strong>Processing Time:</strong> Payouts are typically processed within 3-5 business days.
                Minimum withdrawal amount is $10.00.
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-bottom: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('provider.earnings.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="amount">Payout Amount *</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" style="background: #667eea; color: white; font-weight: 600;">$</span>
                        </div>
                        <input type="number" 
                               class="form-control" 
                               id="amount" 
                               name="amount" 
                               step="0.01" 
                               min="10" 
                               max="{{ $availableBalance }}"
                               value="{{ old('amount', $availableBalance) }}"
                               required>
                    </div>
                    <small class="form-text text-muted">
                        Enter amount between $10.00 and ${{ number_format($availableBalance, 2) }}
                    </small>
                </div>

                <div class="form-group">
                    <label for="notes">Notes (Optional)</label>
                    <textarea class="form-control" 
                              id="notes" 
                              name="notes" 
                              rows="3" 
                              placeholder="Add any notes or payment instructions...">{{ old('notes') }}</textarea>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 30px;">
                    <a href="{{ route('provider.earnings.index') }}" class="btn btn-secondary" style="flex: 1;">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection
