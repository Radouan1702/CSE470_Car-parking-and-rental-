@extends('layouts.app')

@section('title', 'Provider Earnings')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-chart-line text-success mr-2"></i>Earnings Dashboard
            </h1>
            <small class="text-muted">Track your income and manage payouts</small>
        </div>
        <a href="{{ route('earnings.payouts.index') }}" class="btn btn-success">
            <i class="fas fa-money-check-alt mr-2"></i>Request Payout
        </a>
    </div>

    <!-- Key Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Earned</h6>
                            <h3 class="mb-0 text-success">${{ number_format($stats['total_earned'], 2) }}</h3>
                        </div>
                        <i class="fas fa-dollar-sign fa-3x opacity-25 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pending Balance</h6>
                            <h3 class="mb-0 text-info">${{ number_format($stats['pending_balance'], 2) }}</h3>
                        </div>
                        <i class="fas fa-wallet fa-3x opacity-25 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">This Month</h6>
                            <h3 class="mb-0 text-warning">${{ number_format($stats['monthly_earnings'], 2) }}</h3>
                        </div>
                        <i class="fas fa-calendar fa-3x opacity-25 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Avg Rating</h6>
                            <h3 class="mb-0">
                                <i class="fas fa-star text-warning"></i>
                                {{ number_format($stats['average_rating'], 1) }}/5
                            </h3>
                        </div>
                        <i class="fas fa-star fa-3x opacity-25 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Transactions -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h6 class="mb-0">
                        <i class="fas fa-receipt mr-2 text-info"></i>Recent Transactions
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Transaction ID</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentTransactions as $txn)
                                    <tr>
                                        <td><small><code>{{ $txn->transaction_id }}</code></small></td>
                                        <td><span class="badge bg-secondary">{{ ucfirst($txn->type) }}</span></td>
                                        <td><strong>${{ number_format($txn->provider_amount, 2) }}</strong></td>
                                        <td><span class="badge bg-{{ $txn->getStatusBadgeClass() }}">{{ ucfirst($txn->status) }}</span></td>
                                        <td><small>{{ $txn->completed_at?->format('M d, Y') }}</small></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No transactions yet
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('earnings.transactions') }}" class="btn btn-sm btn-outline-primary">
                        View All Transactions <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Payouts -->
        <div class="col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-light border-bottom">
                    <h6 class="mb-0">
                        <i class="fas fa-money-check-alt mr-2 text-success"></i>Recent Payouts
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse ($recentPayouts as $payout)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-0">${{ number_format($payout->amount, 2) }}</h6>
                                        <small class="text-muted">{{ $payout->payout_id }}</small>
                                    </div>
                                    <span class="badge bg-{{ $payout->getStatusBadgeClass() }}">
                                        {{ ucfirst($payout->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="p-3 text-center text-muted">
                                No payouts yet
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <a href="{{ route('earnings.payouts.index') }}" class="btn btn-sm btn-outline-success w-100">
                        Manage Payouts <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
