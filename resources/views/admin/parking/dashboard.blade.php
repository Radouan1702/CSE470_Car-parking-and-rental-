@extends('layouts.carbook')
@section('title', 'Admin Dashboard')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
              <span>Admin Dashboard <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">Admin Dashboard</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Total Users</h6>
                                <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                                <small>{{ $stats['verified_users'] }} Verified</small>
                            </div>
                            <div>
                                <i class="fas fa-users fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Disputes</h6>
                                <h2 class="mb-0">{{ $stats['total_disputes'] }}</h2>
                                <small>{{ $stats['open_disputes'] }} Open</small>
                            </div>
                            <div>
                                <i class="fas fa-balance-scale fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Pending Listings</h6>
                                <h2 class="mb-0">{{ $stats['pending_listings'] }}</h2>
                                <small>{{ $stats['listings_with_complaints'] }} With Complaints</small>
                            </div>
                            <div>
                                <i class="fas fa-list fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Commission</h6>
                                <h2 class="mb-0">{{ $stats['current_commission_percentage'] }}%</h2>
                                <small>Platform Fee</small>
                            </div>
                            <div>
                                <i class="fas fa-percentage fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Original Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Total Parking</h6>
                                <h2 class="mb-0">{{ $stats['total_parkings'] }}</h2>
                                <small>{{ $stats['active_parkings'] }} Active</small>
                            </div>
                            <div>
                                <i class="fas fa-parking fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Providers</h6>
                                <h2 class="mb-0">{{ $stats['total_providers'] }}</h2>
                                <small>{{ $stats['approved_providers'] }} Approved</small>
                            </div>
                            <div>
                                <i class="fas fa-users fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Pending Requests</h6>
                                <h2 class="mb-0">{{ $stats['pending_requests'] }}</h2>
                                <small>Out of {{ $stats['total_requests'] }} total</small>
                            </div>
                            <div>
                                <i class="fas fa-clock fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-2">Total Revenue</h6>
                                <h2 class="mb-0">${{ number_format($stats['total_revenue'], 2) }}</h2>
                                <small>${{ number_format($stats['monthly_revenue'], 2) }} this month</small>
                            </div>
                            <div>
                                <i class="fas fa-dollar-sign fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-bolt mr-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="btn-group-vertical w-100" role="group">
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">👥 User Management</h6>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary btn-sm mr-2">
                                    <i class="fas fa-users mr-2"></i>Manage Users
                                </a>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">🅿️ Listing Management</h6>
                                <a href="{{ route('admin.listings.index') }}" class="btn btn-outline-primary btn-sm mr-2">
                                    <i class="fas fa-parking mr-2"></i>Manage Listings
                                </a>
                                <a href="{{ route('admin.parking.index') }}" class="btn btn-outline-primary btn-sm mr-2">
                                    <i class="fas fa-list mr-2"></i>Parking Listings
                                </a>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">⚖️ Dispute Resolution</h6>
                                <a href="{{ route('admin.disputes.index') }}" class="btn btn-outline-warning btn-sm mr-2">
                                    <i class="fas fa-balance-scale mr-2"></i>View Disputes
                                </a>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-2">⚙️ Platform Settings</h6>
                                <a href="{{ route('admin.platform-fees.index') }}" class="btn btn-outline-info btn-sm mr-2">
                                    <i class="fas fa-cog mr-2"></i>Platform Fees
                                </a>
                                <a href="{{ route('admin.providers.index') }}" class="btn btn-outline-success btn-sm mr-2">
                                    <i class="fas fa-user-check mr-2"></i>Manage Providers
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Provider Approvals -->
        @if($stats['pending_providers'] > 0)
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Action Required:</strong> You have {{ $stats['pending_providers'] }} provider(s) waiting for approval.
                    <a href="{{ route('admin.providers.index') }}" class="btn btn-sm btn-warning ml-2">Review Now</a>
                </div>
            </div>
        </div>
        @endif

        <div class="row">
            <!-- Recent Booking Requests -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Recent Booking Requests</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>User</th>
                                        <th>Parking</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentRequests as $request)
                                        <tr>
                                            <td>
                                                <small>{{ $request->user->name ?? 'N/A' }}</small>
                                            </td>
                                            <td>
                                                <small>{{ Str::limit($request->parking->title, 20) }}</small>
                                            </td>
                                            <td>
                                                <small>{{ $request->created_at->format('M d, Y') }}</small>
                                            </td>
                                            <td>
                                                @if($request->status === 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($request->status === 'accepted')
                                                    <span class="badge badge-success">Accepted</span>
                                                @elseif($request->status === 'rejected')
                                                    <span class="badge badge-danger">Rejected</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ ucfirst($request->status) }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>${{ number_format($request->total_fare, 2) }}</strong>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">
                                                No booking requests yet
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('admin.parking.requests') }}" class="btn btn-sm btn-primary">
                            View All Requests <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Disputes -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-balance-scale mr-2"></i>Recent Disputes</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($recentDisputes ?? [] as $dispute)
                                <a href="{{ route('admin.disputes.show', $dispute) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ Str::limit($dispute->title, 25) }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-user mr-1"></i>{{ $dispute->user->name ?? 'N/A' }}
                                            </small><br>
                                            <small class="text-muted">
                                                <i class="fas fa-tag mr-1"></i>{{ ucfirst($dispute->category) }}
                                            </small>
                                        </div>
                                        <div class="text-right">
                                            @if($dispute->status === 'open')
                                                <span class="badge badge-danger">Open</span>
                                            @elseif($dispute->status === 'under_review')
                                                <span class="badge badge-warning">Review</span>
                                            @elseif($dispute->status === 'resolved')
                                                <span class="badge badge-success">Resolved</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($dispute->status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    No disputes yet
                                </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('admin.disputes.index') }}" class="btn btn-sm btn-danger">
                            View All Disputes <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <!-- Parking Listings -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-parking mr-2"></i>Recent Parking Listings</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($recentParkings as $parking)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">{{ Str::limit($parking->title, 30) }}</h6>
                                            <small class="text-muted">
                                                <i class="fas fa-user mr-1"></i>{{ $parking->provider->user->name ?? 'N/A' }}
                                            </small><br>
                                            <small class="text-muted">
                                                <i class="fas fa-clock mr-1"></i>{{ $parking->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        <div>
                                            @if($parking->status === 'active')
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">{{ ucfirst($parking->status) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    No parking listings yet
                                </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('admin.listings.index') }}" class="btn btn-sm btn-success">
                            View All Listings <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Platform Info -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-cog mr-2"></i>Platform Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Suspended Users</h6>
                                <h3 class="text-danger">{{ $stats['suspended_users'] }}</h3>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Current Commission</h6>
                                <h3 class="text-info">{{ $stats['current_commission_percentage'] }}%</h3>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Pending Providers</h6>
                                <h4 class="text-warning">{{ $stats['pending_providers'] }}</h4>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Open Disputes</h6>
                                <h4 class="text-danger">{{ $stats['open_disputes'] }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('admin.platform-fees.index') }}" class="btn btn-sm btn-info">
                            Manage Settings <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Statistics -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line mr-2"></i>System Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h4 class="text-primary">{{ $stats['total_requests'] }}</h4>
                                <p class="text-muted mb-0">Total Requests</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-success">{{ $stats['accepted_requests'] }}</h4>
                                <p class="text-muted mb-0">Accepted</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-warning">{{ $stats['pending_requests'] }}</h4>
                                <p class="text-muted mb-0">Pending</p>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-info">${{ number_format($stats['monthly_revenue'], 2) }}</h4>
                                <p class="text-muted mb-0">Monthly Revenue</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.opacity-50 {
    opacity: 0.5;
}
.card {
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border: none;
}
</style>
@endsection
