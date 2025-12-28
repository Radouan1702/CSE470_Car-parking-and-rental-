@extends('layouts.carbook')
@section('title', 'Admin - Booking Requests')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> 
              <span class="mr-2"><a href="{{ route('admin.dashboard') }}">Admin Dashboard <i class="ion-ios-arrow-forward"></i></a></span> 
              <span>Booking Requests <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">Manage Booking Requests</h1>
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
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['total'] }}</h2>
                        <p class="mb-0"><i class="fas fa-clipboard-list mr-2"></i>Total Requests</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['pending'] }}</h2>
                        <p class="mb-0"><i class="fas fa-clock mr-2"></i>Pending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['accepted'] }}</h2>
                        <p class="mb-0"><i class="fas fa-check mr-2"></i>Accepted</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">TK {{ number_format($stats['total_revenue'], 2) }}</h2>
                        <p class="mb-0"><i class="fas fa-dollar-sign mr-2"></i>Total Revenue</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-filter mr-2"></i>Filters</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.parking.requests') }}" method="GET">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Date From</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>
                                <div class="col-md-3">
                                    <label>Date To</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>
                                <div class="col-md-3">
                                    <label>&nbsp;</label>
                                    <div>
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-search mr-2"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Requests Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list mr-2"></i>Booking Requests</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>User</th>
                                        <th>Parking Space</th>
                                        <th>Provider</th>
                                        <th>Car Type</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookingRequests as $request)
                                        <tr>
                                            <td><strong>#{{ $request->id }}</strong></td>
                                            <td>
                                                {{ $request->user->name ?? 'N/A' }}<br>
                                                <small class="text-muted">{{ $request->user->email ?? '' }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ Str::limit($request->parking->title, 30) }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($request->parking->full_address, 40) }}</small>
                                            </td>
                                            <td>
                                                {{ $request->parking->provider->user->name ?? 'N/A' }}<br>
                                                <small class="text-muted">{{ $request->parking->provider->user->email ?? '' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-secondary">{{ ucfirst($request->car_type) }}</span>
                                            </td>
                                            <td>
                                                <small>{{ \Carbon\Carbon::parse($request->start_datetime)->format('M d, Y') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($request->start_datetime)->format('h:i A') }}</small>
                                            </td>
                                            <td>
                                                <small>{{ \Carbon\Carbon::parse($request->end_datetime)->format('M d, Y') }}</small><br>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($request->end_datetime)->format('h:i A') }}</small>
                                            </td>
                                            <td>
                                                <strong class="text-success">TK {{ number_format($request->total_fare, 2) }}</strong>
                                            </td>
                                            <td>
                                                @if($request->status === 'pending')
                                                    <span class="badge badge-warning badge-lg">
                                                        <i class="fas fa-clock mr-1"></i>Pending
                                                    </span>
                                                @elseif($request->status === 'accepted')
                                                    <span class="badge badge-success badge-lg">
                                                        <i class="fas fa-check mr-1"></i>Accepted
                                                    </span>
                                                @elseif($request->status === 'rejected')
                                                    <span class="badge badge-danger badge-lg">
                                                        <i class="fas fa-times mr-1"></i>Rejected
                                                    </span>
                                                @elseif($request->status === 'cancelled')
                                                    <span class="badge badge-secondary badge-lg">
                                                        <i class="fas fa-ban mr-1"></i>Cancelled
                                                    </span>
                                                @elseif($request->status === 'completed')
                                                    <span class="badge badge-info badge-lg">
                                                        <i class="fas fa-check-circle mr-1"></i>Completed
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>{{ $request->created_at->format('M d, Y') }}</small><br>
                                                <small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('bookings.show', $request) }}" class="btn btn-info btn-sm" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-5">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                                <h5 class="text-muted">No booking requests found</h5>
                                                <p class="text-muted">There are no booking requests matching your criteria.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if($bookingRequests->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-center">
                                {{ $bookingRequests->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="row mt-4">
            <div class="col-md-12">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.badge-lg {
    font-size: 0.85rem;
    padding: 0.35rem 0.6rem;
}
.table td {
    vertical-align: middle;
}
</style>
@endsection
