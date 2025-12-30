@extends('layouts.carbook')

@push('styles')
<style>
    .payment-card {
        background: #fff;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
        position: relative;
    }

    .payment-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #01d28e;
    }

    .payment-card.default {
        border-color: #01d28e;
        background: linear-gradient(135deg, #f8fff9 0%, #ffffff 100%);
    }

    .default-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #01d28e;
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
    }

    .payment-icon {
        font-size: 32px;
        color: #01d28e;
        margin-right: 15px;
    }

    .payment-info h5 {
        margin: 0 0 5px 0;
        color: #333;
        font-weight: 600;
    }

    .payment-info p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    .payment-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
    }

    .btn-payment {
        padding: 8px 16px;
        border-radius: 5px;
        font-size: 13px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-set-default {
        background: #e3f2fd;
        color: #1565c0;
    }

    .btn-set-default:hover {
        background: #1565c0;
        color: white;
    }

    .btn-edit-payment {
        background: #fff3e0;
        color: #f57f17;
    }

    .btn-edit-payment:hover {
        background: #f57f17;
        color: white;
    }

    .btn-delete-payment {
        background: #ffebee;
        color: #c62828;
    }

    .btn-delete-payment:hover {
        background: #c62828;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: #f5f5f5;
        border-radius: 10px;
    }

    .empty-state i {
        font-size: 64px;
        color: #ccc;
        margin-bottom: 20px;
    }

    .empty-state p {
        color: #666;
        font-size: 16px;
        margin-bottom: 20px;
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
                    <span class="mr-2"><a href="{{ route('profile.edit') }}">Profile <i class="ion-ios-arrow-forward"></i></a></span>
                    <span>Payment Methods <i class="ion-ios-arrow-forward"></i></span>
                </p>
                <h1 class="mb-3 bread">Payment Methods</h1>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row mb-4">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-wallet mr-2" style="color: #01d28e;"></i>Saved Payment Methods</h3>
                <a href="{{ route('payment-methods.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Add New Payment Method
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @forelse($paymentMethods as $method)
                    <div class="payment-card {{ $method->is_default ? 'default' : '' }}">
                        @if($method->is_default)
                            <span class="default-badge">Default</span>
                        @endif

                        <div class="d-flex align-items-start">
                            <div class="payment-icon">
                                <i class="{{ $method->getIconClass() }}"></i>
                            </div>
                            <div class="payment-info flex-grow-1">
                                <h5>{{ $method->provider ?? ucfirst(str_replace('_', ' ', $method->type)) }}</h5>
                                <p><strong>Account Holder:</strong> {{ $method->account_name }}</p>
                                <p><strong>Number:</strong> {{ $method->getMaskedAccountAttribute() }}</p>
                                
                                @if($method->type === 'credit_card' || $method->type === 'debit_card')
                                    <p><strong>Expires:</strong> {{ $method->expiry_month }}/{{ $method->expiry_year }}</p>
                                @endif

                                @if($method->type === 'mobile_banking')
                                    <p><strong>Mobile:</strong> {{ $method->mobile_number }}</p>
                                @endif

                                <div class="payment-actions">
                                    @unless($method->is_default)
                                        <form action="{{ route('payment-methods.set-default', $method) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-payment btn-set-default">
                                                <i class="fas fa-star mr-1"></i>Set as Default
                                            </button>
                                        </form>
                                    @endunless

                                    <a href="{{ route('payment-methods.edit', $method) }}" class="btn-payment btn-edit-payment">
                                        <i class="fas fa-edit mr-1"></i>Edit
                                    </a>

                                    <form action="{{ route('payment-methods.destroy', $method) }}" method="POST" 
                                          style="display: inline;"
                                          onsubmit="return confirm('Are you sure you want to delete this payment method?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-payment btn-delete-payment">
                                            <i class="fas fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-credit-card"></i>
                        <p>You haven't added any payment methods yet.</p>
                        <a href="{{ route('payment-methods.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus mr-2"></i>Add Your First Payment Method
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

@endsection
