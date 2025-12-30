@extends('layouts.app')

@section('title', 'Add Payment Method')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3 mb-1">
                    <i class="fas fa-credit-card text-primary mr-2"></i>Add Payment Method
                </h1>
                <small class="text-muted">Choose a payment method to add to your account</small>
            </div>

            <!-- Method Type Selection -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="card payment-method-card cursor-pointer" onclick="selectMethod('credit_card')">
                        <div class="card-body text-center">
                            <i class="fas fa-credit-card fa-2x text-info mb-2"></i>
                            <h6 class="mb-0">Credit Card</h6>
                            <small class="text-muted">Visa, Mastercard</small>
                        </div>
                    </label>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="card payment-method-card cursor-pointer" onclick="selectMethod('mobile_banking')">
                        <div class="card-body text-center">
                            <i class="fas fa-mobile-alt fa-2x text-success mb-2"></i>
                            <h6 class="mb-0">Mobile Banking</h6>
                            <small class="text-muted">bKash, Nagad, Rocket</small>
                        </div>
                    </label>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <label class="card payment-method-card cursor-pointer" onclick="selectMethod('bank_transfer')">
                        <div class="card-body text-center">
                            <i class="fas fa-university fa-2x text-warning mb-2"></i>
                            <h6 class="mb-0">Bank Transfer</h6>
                            <small class="text-muted">Direct bank account</small>
                        </div>
                    </label>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="card payment-method-card cursor-pointer" onclick="selectMethod('wallet')">
                        <div class="card-body text-center">
                            <i class="fas fa-wallet fa-2x text-secondary mb-2"></i>
                            <h6 class="mb-0">Wallet</h6>
                            <small class="text-muted">Platform wallet</small>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('payment-methods.store') }}" method="POST" class="card shadow-sm">
                @csrf

                <!-- Hidden type field -->
                <input type="hidden" id="method_type" name="type" value="">

                <div class="card-body">
                    <!-- Credit Card Fields -->
                    <div id="credit_card_fields" class="method-fields d-none">
                        <h5 class="mb-3">Credit Card Details</h5>

                        <div class="mb-3">
                            <label for="card_holder_name" class="form-label">Card Holder Name</label>
                            <input type="text" class="form-control @error('card_holder_name') is-invalid @enderror" 
                                   id="card_holder_name" name="card_holder_name" placeholder="John Doe">
                            @error('card_holder_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="card_last_four" class="form-label">Card Number (Last 4)</label>
                                <input type="text" class="form-control @error('card_last_four') is-invalid @enderror" 
                                       id="card_last_four" name="card_last_four" placeholder="1234" maxlength="4">
                                @error('card_last_four') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="card_brand" class="form-label">Card Brand</label>
                                <select class="form-select @error('card_brand') is-invalid @enderror" id="card_brand" name="card_brand">
                                    <option value="">Select Brand</option>
                                    <option value="Visa">Visa</option>
                                    <option value="Mastercard">Mastercard</option>
                                    <option value="Amex">American Express</option>
                                    <option value="Discover">Discover</option>
                                </select>
                                @error('card_brand') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="expiry_month" class="form-label">Expiry Month</label>
                                <select class="form-select @error('expiry_month') is-invalid @enderror" id="expiry_month" name="expiry_month">
                                    <option value="">Month</option>
                                    @for ($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}">{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}</option>
                                    @endfor
                                </select>
                                @error('expiry_month') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="expiry_year" class="form-label">Expiry Year</label>
                                <select class="form-select @error('expiry_year') is-invalid @enderror" id="expiry_year" name="expiry_year">
                                    <option value="">Year</option>
                                    @for ($i = now()->year; $i <= now()->year + 20; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                                @error('expiry_year') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Banking Fields -->
                    <div id="mobile_banking_fields" class="method-fields d-none">
                        <h5 class="mb-3">Mobile Banking Details</h5>

                        <div class="mb-3">
                            <label for="provider" class="form-label">Provider</label>
                            <select class="form-select @error('provider') is-invalid @enderror" id="provider" name="provider">
                                <option value="">Select Provider</option>
                                <option value="bKash">bKash</option>
                                <option value="Nagad">Nagad</option>
                                <option value="Rocket">Rocket</option>
                                <option value="RobiCash">RobiCash</option>
                            </select>
                            @error('provider') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                                   id="phone_number" name="phone_number" placeholder="+1234567890">
                            @error('phone_number') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Bank Transfer Fields -->
                    <div id="bank_transfer_fields" class="method-fields d-none">
                        <h5 class="mb-3">Bank Account Details</h5>

                        <div class="mb-3">
                            <label for="bank_name" class="form-label">Bank Name</label>
                            <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                                   id="bank_name" name="bank_name" placeholder="Example Bank">
                            @error('bank_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="account_holder_name" class="form-label">Account Holder Name</label>
                            <input type="text" class="form-control @error('account_holder_name') is-invalid @enderror" 
                                   id="account_holder_name" name="account_holder_name" placeholder="John Doe">
                            @error('account_holder_name') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="account_number" class="form-label">Account Number</label>
                            <input type="text" class="form-control @error('account_number') is-invalid @enderror" 
                                   id="account_number" name="account_number" placeholder="1234567890">
                            @error('account_number') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Checkbox for Primary -->
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" id="is_primary" name="is_primary" value="1">
                        <label class="form-check-label" for="is_primary">
                            <strong>Set as primary payment method</strong>
                        </label>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card-footer bg-light d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check mr-2"></i>Add Payment Method
                    </button>
                    <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .payment-method-card {
        cursor: pointer;
        border: 2px solid #dee2e6;
        transition: all 0.3s ease;
    }

    .payment-method-card:hover {
        border-color: #0d6efd;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .payment-method-card.selected {
        border-color: #0d6efd;
        background-color: #f0f7ff;
    }
</style>

<script>
    function selectMethod(type) {
        // Hide all fields
        document.querySelectorAll('.method-fields').forEach(el => {
            el.classList.add('d-none');
        });

        // Show selected method fields
        const fieldsId = type + '_fields';
        const fieldsElement = document.getElementById(fieldsId);
        if (fieldsElement) {
            fieldsElement.classList.remove('d-none');
        }

        // Set hidden field value
        document.getElementById('method_type').value = type;

        // Update card selection UI
        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.classList.remove('selected');
        });
        event.currentTarget.classList.add('selected');
    }
</script>
@endsection
