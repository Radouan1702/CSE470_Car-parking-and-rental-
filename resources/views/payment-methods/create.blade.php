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

    .payment-type-selector {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }

    .payment-type-card {
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
    }

    .payment-type-card:hover {
        border-color: #01d28e;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .payment-type-card.active {
        border-color: #01d28e;
        background: linear-gradient(135deg, #f8fff9 0%, #ffffff 100%);
    }

    .payment-type-card input[type="radio"] {
        display: none;
    }

    .payment-type-card i {
        font-size: 36px;
        color: #01d28e;
        margin-bottom: 10px;
    }

    .payment-type-card label {
        display: block;
        font-weight: 600;
        color: #333;
        margin: 0;
        cursor: pointer;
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

    .conditional-fields {
        display: none;
    }

    .conditional-fields.active {
        display: block;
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
                    <span>Add New <i class="ion-ios-arrow-forward"></i></span>
                </p>
                <h1 class="mb-3 bread">Add Payment Method</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="payment-form-container">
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

                    <h2 style="margin-bottom: 10px;">Add New Payment Method</h2>
                    <p style="color: #666; margin-bottom: 30px;">Choose your preferred payment method</p>

                    <form action="{{ route('payment-methods.store') }}" method="POST">
                        @csrf

                        <!-- Payment Type Selection -->
                        <div class="form-section">
                            <div class="form-section-title">Payment Type</div>
                            <div class="payment-type-selector">
                                <div class="payment-type-card" data-type="credit_card">
                                    <input type="radio" name="type" value="credit_card" id="credit_card" required>
                                    <i class="fas fa-credit-card"></i>
                                    <label for="credit_card">Credit Card</label>
                                </div>
                                <div class="payment-type-card" data-type="debit_card">
                                    <input type="radio" name="type" value="debit_card" id="debit_card">
                                    <i class="fas fa-credit-card"></i>
                                    <label for="debit_card">Debit Card</label>
                                </div>
                                <div class="payment-type-card" data-type="mobile_banking">
                                    <input type="radio" name="type" value="mobile_banking" id="mobile_banking">
                                    <i class="fas fa-mobile-alt"></i>
                                    <label for="mobile_banking">Mobile Banking</label>
                                </div>
                                <div class="payment-type-card" data-type="paypal">
                                    <input type="radio" name="type" value="paypal" id="paypal">
                                    <i class="fab fa-paypal"></i>
                                    <label for="paypal">PayPal</label>
                                </div>
                            </div>
                        </div>

                        <!-- Card Details (Credit/Debit Card) -->
                        <div id="card-fields" class="conditional-fields">
                            <div class="form-section">
                                <div class="form-section-title">Card Details</div>
                                
                                <div class="form-group">
                                    <label for="provider_card">Card Provider</label>
                                    <select id="provider_card" name="provider" class="provider-field">
                                        <option value="">Select Provider</option>
                                        <option value="Visa">Visa</option>
                                        <option value="Mastercard">Mastercard</option>
                                        <option value="American Express">American Express</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="account_name">Cardholder Name *</label>
                                    <input type="text" id="account_name" name="account_name" 
                                           placeholder="John Doe" value="{{ old('account_name') }}">
                                </div>

                                <div class="form-group">
                                    <label for="account_number">Card Number *</label>
                                    <input type="text" id="account_number" name="account_number" 
                                           placeholder="1234 5678 9012 3456" maxlength="19" value="{{ old('account_number') }}">
                                </div>

                                <div class="form-group">
                                    <label for="card_last_four">Last 4 Digits *</label>
                                    <input type="text" id="card_last_four" name="card_last_four" 
                                           placeholder="3456" maxlength="4" value="{{ old('card_last_four') }}">
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="expiry_month">Expiry Month *</label>
                                        <input type="text" id="expiry_month" name="expiry_month" 
                                               placeholder="MM" maxlength="2" value="{{ old('expiry_month') }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="expiry_year">Expiry Year *</label>
                                        <input type="text" id="expiry_year" name="expiry_year" 
                                               placeholder="YYYY" maxlength="4" value="{{ old('expiry_year') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mobile Banking Details -->
                        <div id="mobile-fields" class="conditional-fields">
                            <div class="form-section">
                                <div class="form-section-title">Mobile Banking Details</div>
                                
                                <div class="form-group">
                                    <label for="provider_mobile">Service Provider</label>
                                    <select id="provider_mobile" name="provider" class="provider-field">
                                        <option value="">Select Provider</option>
                                        <option value="bKash">bKash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket</option>
                                        <option value="Upay">Upay</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="account_name_mobile">Account Holder Name *</label>
                                    <input type="text" id="account_name_mobile" name="account_name" 
                                           placeholder="John Doe" value="{{ old('account_name') }}">
                                </div>

                                <div class="form-group">
                                    <label for="mobile_number">Mobile Number *</label>
                                    <input type="text" id="mobile_number" name="mobile_number" 
                                           placeholder="+8801XXXXXXXXX" value="{{ old('mobile_number') }}">
                                </div>

                                <div class="form-group">
                                    <label for="account_number_mobile">Account Number (if different from mobile)</label>
                                    <input type="text" id="account_number_mobile" name="account_number" 
                                           placeholder="Account Number" value="{{ old('account_number') }}">
                                </div>
                            </div>
                        </div>

                        <!-- PayPal Details -->
                        <div id="paypal-fields" class="conditional-fields">
                            <div class="form-section">
                                <div class="form-section-title">PayPal Details</div>
                                
                                <div class="form-group">
                                    <label for="account_name_paypal">Account Holder Name *</label>
                                    <input type="text" id="account_name_paypal" name="account_name" 
                                           placeholder="John Doe" value="{{ old('account_name') }}">
                                </div>

                                <div class="form-group">
                                    <label for="account_number_paypal">PayPal Email *</label>
                                    <input type="email" id="account_number_paypal" name="account_number" 
                                           placeholder="john@example.com" value="{{ old('account_number') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Default Option -->
                        <div class="form-section">
                            <div class="form-group">
                                <label style="display: flex; align-items: center; cursor: pointer;">
                                    <input type="checkbox" name="is_default" value="1" 
                                           style="width: auto; margin-right: 10px;" {{ old('is_default') ? 'checked' : '' }}>
                                    Set as default payment method
                                </label>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <a href="{{ route('payment-methods.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-save mr-2"></i>Save Payment Method
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeCards = document.querySelectorAll('.payment-type-card');
        const cardFields = document.getElementById('card-fields');
        const mobileFields = document.getElementById('mobile-fields');
        const paypalFields = document.getElementById('paypal-fields');

        typeCards.forEach(card => {
            card.addEventListener('click', function() {
                const type = this.dataset.type;
                const radio = this.querySelector('input[type="radio"]');
                
                // Update active state
                typeCards.forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                radio.checked = true;

                // Show/hide conditional fields
                cardFields.classList.remove('active');
                mobileFields.classList.remove('active');
                paypalFields.classList.remove('active');

                // Disable all conditional fields first
                cardFields.querySelectorAll('input, select').forEach(field => {
                    if (field.name !== 'type') {
                        field.disabled = true;
                        field.removeAttribute('required');
                    }
                });
                mobileFields.querySelectorAll('input, select').forEach(field => {
                    if (field.name !== 'type') {
                        field.disabled = true;
                        field.removeAttribute('required');
                    }
                });
                paypalFields.querySelectorAll('input, select').forEach(field => {
                    if (field.name !== 'type') {
                        field.disabled = true;
                        field.removeAttribute('required');
                    }
                });

                // Enable and show relevant fields
                if (type === 'credit_card' || type === 'debit_card') {
                    cardFields.classList.add('active');
                    cardFields.querySelectorAll('input, select').forEach(field => {
                        field.disabled = false;
                    });
                } else if (type === 'mobile_banking') {
                    mobileFields.classList.add('active');
                    mobileFields.querySelectorAll('input, select').forEach(field => {
                        field.disabled = false;
                    });
                } else if (type === 'paypal') {
                    paypalFields.classList.add('active');
                    paypalFields.querySelectorAll('input, select').forEach(field => {
                        field.disabled = false;
                    });
                }
            });
        });

        // Auto-format card number
        const cardNumberInput = document.getElementById('account_number');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, '');
                let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                e.target.value = formattedValue;
            });
        }
    });
</script>

@endsection
