@extends('layouts.app')

@section('title', 'Payment Methods')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h1 class="h3 mb-0">
                <i class="fas fa-credit-card text-primary mr-2"></i>Payment Methods
            </h1>
            <small class="text-muted">Manage your saved payment methods</small>
        </div>
        <div class="col-auto">
            <a href="{{ route('payment-methods.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-2"></i>Add Payment Method
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Payment Methods List -->
    <div class="row">
        @forelse (Auth::user()->paymentMethods as $method)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title mb-1">
                                    @if ($method->type === 'credit_card' || $method->type === 'debit_card')
                                        <i class="fas fa-credit-card text-info mr-2"></i>
                                    @elseif ($method->type === 'mobile_banking')
                                        <i class="fas fa-mobile-alt text-success mr-2"></i>
                                    @elseif ($method->type === 'bank_transfer')
                                        <i class="fas fa-university text-warning mr-2"></i>
                                    @else
                                        <i class="fas fa-wallet text-secondary mr-2"></i>
                                    @endif
                                    {{ $method->getDisplayName() }}
                                </h5>
                                <small class="text-muted">{{ ucfirst($method->type) }}</small>
                            </div>
                            <div>
                                @if ($method->is_primary)
                                    <span class="badge bg-success">Primary</span>
                                @endif
                                @if (!$method->is_active)
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </div>
                        </div>

                        <!-- Method Details -->
                        @if ($method->type === 'credit_card' || $method->type === 'debit_card')
                            <small class="text-muted d-block mb-2">
                                {{ $method->card_brand }} •••• {{ $method->card_last_four }}
                            </small>
                            @if (!$method->isExpired())
                                <small class="text-success">
                                    <i class="fas fa-check-circle mr-1"></i>Expires {{ $method->expiry_month }}/{{ $method->expiry_year }}
                                </small>
                            @else
                                <small class="text-danger">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Expired
                                </small>
                            @endif
                        @elseif ($method->type === 'mobile_banking')
                            <small class="text-muted d-block mb-2">
                                {{ $method->provider }} • {{ $method->phone_number }}
                            </small>
                        @elseif ($method->type === 'bank_transfer')
                            <small class="text-muted d-block mb-2">
                                {{ $method->bank_name }}<br>
                                {{ $method->account_holder_name }}
                            </small>
                        @else
                            <small class="text-muted d-block mb-2">
                                Balance: <strong>${{ number_format($method->wallet_balance, 2) }}</strong>
                            </small>
                        @endif

                        @if ($method->last_used_at)
                            <small class="text-muted d-block mt-2">
                                Last used: {{ $method->last_used_at->diffForHumans() }}
                            </small>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="card-footer bg-light border-top">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('payment-methods.show', $method) }}" class="btn btn-sm btn-outline-primary" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('payment-methods.edit', $method) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if (!$method->is_primary)
                                <form action="{{ route('payment-methods.setPrimary', $method) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" title="Set as Primary">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                            @endif
                            @if ($method->is_active)
                                <form action="{{ route('payment-methods.deactivate', $method) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Deactivate">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('payment-methods.activate', $method) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Activate">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('payment-methods.destroy', $method) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    No payment methods added yet. <a href="{{ route('payment-methods.create') }}">Add one now!</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
