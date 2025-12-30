@extends('layouts.carbook')

@push('styles')
<style>
    .earnings-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        color: white;
    }

    .earnings-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        transition: all 0.3s ease;
    }

    .earnings-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }

    .stat-box {
        text-align: center;
        padding: 25px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .stat-box.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .stat-box.success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        color: white;
    }

    .stat-box.info {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        opacity: 0.9;
    }

    .transaction-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #e0e0e0;
        transition: background 0.3s ease;
    }

    .transaction-item:hover {
        background: #f8f9fa;
    }

    .transaction-item:last-child {
        border-bottom: none;
    }

    .transaction-info h6 {
        margin: 0 0 5px 0;
        font-weight: 600;
        color: #333;
    }

    .transaction-info p {
        margin: 0;
        font-size: 13px;
        color: #666;
    }

    .transaction-amount {
        text-align: right;
    }

    .amount-value {
        font-size: 20px;
        font-weight: 700;
        color: #28a745;
        margin-bottom: 3px;
    }

    .transaction-date {
        font-size: 12px;
        color: #999;
    }

    .payout-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
    }

    .badge-approved {
        background: #d4edda;
        color: #155724;
    }

    .badge-rejected {
        background: #f8d7da;
        color: #721c24;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
    }
</style>
@endpush

@section('content')

<div class="earnings-header">
    <div class="container">
        <h1 style="font-size: 42px; font-weight: 700; margin-bottom: 10px;">
            <i class="fas fa-wallet mr-3"></i>Earnings Dashboard
        </h1>
        <p style="font-size: 18px; margin: 0; opacity: 0.9;">Track your earnings and manage payouts</p>
    </div>
</div>

<section class="ftco-section bg-light">
    <div class="container">
        <!-- Earnings Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-box primary">
                    <div class="stat-value">${{ number_format($totalEarnings, 2) }}</div>
                    <div class="stat-label">Total Earnings (Completed)</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box warning" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);">
                    <div class="stat-value">${{ number_format($pendingEarnings, 2) }}</div>
                    <div class="stat-label">Pending Earnings</div>
                    <small style="opacity: 0.9; font-size: 11px; display: block; margin-top: 5px;">
                        <i class="fas fa-clock mr-1"></i>From accepted bookings
                    </small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box success">
                    <div class="stat-value">${{ number_format($availableBalance, 2) }}</div>
                    <div class="stat-label">Available to Withdraw</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-box info">
                    <div class="stat-value">${{ number_format($totalPaidOut, 2) }}</div>
                    <div class="stat-label">Total Paid Out</div>
                </div>
            </div>
        </div>

        @if($pendingEarnings > 0)
            <div class="alert alert-info mb-4" style="background: #e3f2fd; border-left: 4px solid #2196F3;">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Pending Earnings:</strong> You have <strong>${{ number_format($pendingEarnings, 2) }}</strong> in pending earnings from accepted bookings. 
                These will be added to your available balance once the bookings are completed and payment is captured.
            </div>
        @endif

        <!-- Request Payout Button -->
        @if($availableBalance > 0)
            <div class="text-center mb-4">
                <a href="{{ route('provider.earnings.payout') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-money-bill-wave mr-2"></i>Request Payout
                </a>
            </div>
        @endif

        <div class="row">
            <!-- Transaction History -->
            <div class="col-lg-7 mb-4">
                <div class="earnings-card">
                    <h4 style="margin-bottom: 25px; font-weight: 600;">
                        <i class="fas fa-history mr-2 text-primary"></i>Transaction History
                    </h4>
                    
                    @if($transactions->count() > 0)
                        @foreach($transactions as $transaction)
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <h6>Booking #{{ $transaction->parkingRequest->id }}</h6>
                                    <p>
                                        <i class="fas fa-user mr-1"></i>{{ $transaction->user->name }}<br>
                                        <i class="fas fa-map-marker-alt mr-1"></i>{{ $transaction->parkingRequest->parking->title ?? 'N/A' }}
                                    </p>
                                </div>
                                <div class="transaction-amount">
                                    <div class="amount-value">${{ number_format($transaction->amount, 2) }}</div>
                                    <div class="transaction-date">
                                        {{ $transaction->processed_at ? $transaction->processed_at->format('M d, Y') : 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $transactions->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-receipt"></i>
                            <p>No transactions yet</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Payout Requests -->
            <div class="col-lg-5 mb-4">
                <div class="earnings-card">
                    <h4 style="margin-bottom: 25px; font-weight: 600;">
                        <i class="fas fa-file-invoice-dollar mr-2 text-success"></i>Payout Requests
                    </h4>
                    
                    @if($payoutRequests->count() > 0)
                        @foreach($payoutRequests as $payout)
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <h6>${{ number_format($payout->amount, 2) }}</h6>
                                    <p>
                                        Requested: {{ $payout->created_at->format('M d, Y') }}
                                        @if($payout->processed_at)
                                            <br>Processed: {{ $payout->processed_at->format('M d, Y') }}
                                        @endif
                                    </p>
                                    @if($payout->notes)
                                        <p><small><em>{{ $payout->notes }}</em></small></p>
                                    @endif
                                </div>
                                <div>
                                    @if($payout->status === 'pending')
                                        <span class="payout-badge badge-pending">Pending</span>
                                    @elseif($payout->status === 'approved')
                                        <span class="payout-badge badge-approved">Approved</span>
                                    @else
                                        <span class="payout-badge badge-rejected">Rejected</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $payoutRequests->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-hand-holding-usd"></i>
                            <p>No payout requests</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-4">
            <a href="{{ route('provider.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</section>

@endsection
