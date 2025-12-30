@extends('layouts.carbook')
@section('title', 'Admin - Parking Listings')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs">
              <span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span>
              <span class="mr-2"><a href="{{ route('admin.dashboard') }}">Admin Dashboard <i class="ion-ios-arrow-forward"></i></a></span>
              <span>Parking Listings <i class="ion-ios-arrow-forward"></i></span>
          </p>
        <h1 class="mb-3 bread">Parking Listings</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['total'] ?? 0 }}</h2>
                        <p class="mb-0"><i class="fas fa-parking mr-2"></i>Total</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['active'] ?? 0 }}</h2>
                        <p class="mb-0"><i class="fas fa-check mr-2"></i>Active</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-secondary text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['inactive'] ?? 0 }}</h2>
                        <p class="mb-0"><i class="fas fa-ban mr-2"></i>Inactive</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <h2 class="mb-2">{{ $stats['pending_requests_count'] ?? ($stats['pending_requests'] ?? 0) }}</h2>
                        <p class="mb-0"><i class="fas fa-clock mr-2"></i>Pending Requests</p>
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
                        <form action="{{ route('admin.parking.index') }}" method="GET">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="">All</option>
                                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-5 mb-3">
                                    <label>Provider (name/email)</label>
                                    <input type="text" name="provider" class="form-control" value="{{ request('provider') }}" placeholder="Search provider...">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search mr-2"></i>Apply</button>
                                </div>
                            </div>
                        </form>
                        <small class="text-muted d-block">
                            Approvals happen via the Listing Management routes so public users only see <strong>Approved</strong> listings.
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Listings table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list mr-2"></i>Listings</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Provider</th>
                                        <th>Status</th>
                                        <th>Approval</th>
                                        <th>Requests</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($parkingListings as $listing)
                                        <tr>
                                            <td><strong>#{{ $listing->id }}</strong></td>
                                            <td>
                                                <strong>{{ \Illuminate\Support\Str::limit($listing->title, 30) }}</strong><br>
                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($listing->full_address, 45) }}</small>
                                            </td>
                                            <td>
                                                {{ $listing->provider->user->name ?? 'N/A' }}<br>
                                                <small class="text-muted">{{ $listing->provider->user->email ?? '' }}</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $listing->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($listing->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @php($appr = $listing->approval_status ?? 'pending')
                                                <span class="badge badge-{{ $appr === 'approved' ? 'success' : ($appr === 'rejected' ? 'danger' : ($appr === 'under_review' ? 'warning' : 'secondary')) }}">
                                                    {{ ucfirst(str_replace('_', ' ', $appr)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">{{ $listing->pending_requests_count ?? 0 }}</span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('parking.show', $listing) }}" class="btn btn-outline-primary" title="View Public">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.listings.show', $listing) }}" class="btn btn-outline-secondary" title="View Admin Details">
                                                        <i class="fas fa-tools"></i>
                                                    </a>
                                                </div>

                                                @if(($listing->approval_status ?? 'pending') !== 'approved')
                                                    <form method="POST" action="{{ route('admin.listings.approve', $listing) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success ml-1" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                                <h5 class="text-muted">No listings found</h5>
                                                <p class="text-muted mb-0">Try adjusting filters.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($parkingListings->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-center">
                                {{ $parkingListings->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.table td { vertical-align: middle; }
</style>
@endsection



