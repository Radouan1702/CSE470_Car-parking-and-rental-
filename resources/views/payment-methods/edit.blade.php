@extends('layouts.carbook')

@push('styles')
<style>
    .payment-form-container {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin: 40px auto;
        max-width: 700px;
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
        margin-bottom: 20px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .payment-info-display {
        background: linear-gradient(135deg, #f8fff9 0%, #ffffff 100%);
        border: 2px solid #01d28e;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }

    .payment-info-item {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .payment-info-item:last-child {
        border-bottom: none;
    }

    .payment-info-label {
        color: #666;
        font-weight: 500;
        font-size: 14px;
    }

    .payment-info-value {
        color: #333;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
        font-size: 14px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #01d28e;
        box-shadow: 0 0 5px rgba(1, 210, 142, 0.2);
    }

    .form-group input:disabled {
        background: #f5f5f5;
        cursor: not-allowed;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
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
        font-weight: 600;
        transition: all 0.3s ease;
        flex: 1;
        text-decoration: none;
        text-align: center;
    }

    .btn-secondary:hover {
        background: #e0e0e0;
        text-decoration: none;
        color: #333;
    }

    .security-notice {
        background: #fff3cd;
        border: 1px solid #ffc107;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 20px;
        color: #856404;
        font-size: 14px;
    }

    .security-notice i {
        margin-right: 10px;
        color: #ffc107;
    }
</style>
@endpush

@section('content')

<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
            <div class="col-md-9 ftco-animate pb-5">
                <p class="breadcrumbs">
                    <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span>
                    <span class="mr-2"><a href="{{ route('payment-methods.index') }}">Payment Methods <i class="ion-ios-arrow-forward"></i></a></span>
                    <span>Edit <i class="ion-ios-arrow-forward"></i></span>
                </p>
                <h1 class="mb-3 bread">Edit Payment Method</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="payment-form-container">
                    <div class="security-notice">
                        <i class="fas fa-shield-alt"></i>
                        <strong>Security Note:</strong> For your security, payment account numbers and card details cannot be modified. If you need to update these details, please add a new payment method.
                    </div>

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

                    <h2 style="margin-bottom: 10px;">Edit Payment Method</h2>
                    <p style="color: #666; margin-bottom: 30px;">Update your payment information</p>

                    <!-- Payment Type Display (Non-editable) -->
                    <div class="payment-info-display">
                        <div class="payment-info-item">
                            <span class="payment-info-label">
                                <i class="{{ $paymentMethod->getIconClass() }} mr-2"></i> Payment Type
                            </span>
                            <span class="payment-info-value">{{ $paymentMethod->getDisplayName() }}</span>
                        </div>
                        <div class="payment-info-item">
                            <span class="payment-info-label">Account Number</span>
                            <span class="payment-info-value">{{ $paymentMethod->masked_account }}</span>
                        </div>
                        @if($paymentMethod->provider)
                        <div class="payment-info-item">
                            <span class="payment-info-label">Provider</span>
                            <span class="payment-info-value">{{ $paymentMethod->provider }}</span>
                        </div>
                        @endif
                    </div>

                    <form action="{{ route('payment-methods.update', $paymentMethod) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <!-- Editable Fields -->
                        <div class="form-section">
                            <div class="form-section-title">Editable Information</div>
                            
                            <div class="form-group">
                                <label for="account_name">Account Holder Name *</label>
                                <input type="text" id="account_name" name="account_name" 
                                       value="{{ old('account_name', $paymentMethod->account_name) }}" 
                                       placeholder="Enter account holder name" required>
                            </div>

                            @if(in_array($paymentMethod->type, ['credit_card', 'debit_card']))
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="expiry_month">Expiry Month *</label>
                                    <input type="text" id="expiry_month" name="expiry_month" 
                                           value="{{ old('expiry_month', $paymentMethod->expiry_month) }}" 
                                           placeholder="MM" maxlength="2" required>
                                </div>
                                <div class="form-group">
                                    <label for="expiry_year">Expiry Year *</label>
                                    <input type="text" id="expiry_year" name="expiry_year" 
                                           value="{{ old('expiry_year', $paymentMethod->expiry_year) }}" 
                                           placeholder="YYYY" maxlength="4" required>
                                </div>
                            </div>
                            @endif

                            <div class="form-group">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="checkbox" name="is_default" value="1" 
                                           style="width: auto; margin-right: 10px;" 
                                           {{ old('is_default', $paymentMethod->is_default) ? 'checked' : '' }}>
                                    Set as default payment method
                                </label>
                            </div>
                        </div>

                        <!-- Non-Editable Fields (Displayed for reference) -->
                        <div class="form-section">
                            <div class="form-section-title">Payment Details (Non-editable)</div>
                            
                            @if($paymentMethod->type === 'mobile_banking' && $paymentMethod->mobile_number)
                            <div class="form-group">
                                <label for="mobile_number_display">Mobile Number</label>
                                <input type="text" id="mobile_number_display" 
                                       value="{{ $paymentMethod->mobile_number }}" disabled>
                            </div>
                            @endif

                            @if(in_array($paymentMethod->type, ['credit_card', 'debit_card']))
                            <div class="form-group">
                                <label for="card_last_four_display">Card Last 4 Digits</label>
                                <input type="text" id="card_last_four_display" 
                                       value="{{ $paymentMethod->card_last_four }}" disabled>
                            </div>
                            @endif

                            @if($paymentMethod->type === 'paypal')
                            <div class="form-group">
                                <label for="paypal_email_display">PayPal Email</label>
                                <input type="text" id="paypal_email_display" 
                                       value="{{ $paymentMethod->account_number }}" disabled>
                            </div>
                            @endif
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <a href="{{ route('payment-methods.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save mr-2"></i>Update Payment Method
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
