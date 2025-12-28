@extends('layouts.carbook')
@section('title', 'Manage Providers')

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('admin.dashboard') }}">Admin <i class="ion-ios-arrow-forward"></i></a></span> <span>Manage Providers <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Manage Providers</h1>
      </div>
    </div>
  </div>
</section>

<section class="ftco-section">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-users mr-2"></i>All Providers</h4>
                    </div>
                    <div class="card-body">
                        @if($providers->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Provider Type</th>
                                            <th>Status</th>
                                            <th>Registered</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($providers as $provider)
                                            <tr>
                                                <td>{{ $provider->id }}</td>
                                                <td>{{ $provider->user->name }}</td>
                                                <td>{{ $provider->user->email }}</td>
                                                <td class="text-capitalize">{{ $provider->provider_type }}</td>
                                                <td>
                                                    <span class="badge 
                                                        @if($provider->verification_status === 'approved') badge-success
                                                        @elseif($provider->verification_status === 'pending') badge-warning
                                                        @else badge-danger
                                                        @endif">
                                                        {{ ucfirst($provider->verification_status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $provider->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    @if($provider->verification_status === 'pending')
                                                        <button type="button" class="btn btn-sm btn-info mr-1" data-toggle="modal" data-target="#viewModal{{ $provider->id }}">
                                                            <i class="fas fa-eye"></i> View
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#approveModal{{ $provider->id }}">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#rejectModal{{ $provider->id }}">
                                                            <i class="fas fa-times"></i> Reject
                                                        </button>

                                                        <!-- View Provider Details Modal -->
                                                        <div class="modal fade" id="viewModal{{ $provider->id }}" tabindex="-1" role="dialog">
                                                            <div class="modal-dialog modal-lg" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-info text-white">
                                                                        <h5 class="modal-title"><i class="fas fa-user-circle mr-2"></i>Provider Details</h5>
                                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <h6 class="text-primary"><i class="fas fa-user mr-2"></i>Personal Information</h6>
                                                                                <table class="table table-sm table-borderless">
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">ID:</td>
                                                                                        <td>{{ $provider->id }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Name:</td>
                                                                                        <td>{{ $provider->user->name }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Email:</td>
                                                                                        <td>{{ $provider->user->email }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Phone:</td>
                                                                                        <td>{{ $provider->user->phone ?? 'N/A' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Address:</td>
                                                                                        <td>{{ $provider->user->address ?? 'N/A' }}</td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <h6 class="text-primary"><i class="fas fa-briefcase mr-2"></i>Provider Information</h6>
                                                                                <table class="table table-sm table-borderless">
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Provider Type:</td>
                                                                                        <td class="text-capitalize">{{ $provider->provider_type }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Status:</td>
                                                                                        <td>
                                                                                            <span class="badge 
                                                                                                @if($provider->verification_status === 'approved') badge-success
                                                                                                @elseif($provider->verification_status === 'pending') badge-warning
                                                                                                @else badge-danger
                                                                                                @endif">
                                                                                                {{ ucfirst($provider->verification_status) }}
                                                                                            </span>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Registered:</td>
                                                                                        <td>{{ $provider->created_at->format('M d, Y h:i A') }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Last Updated:</td>
                                                                                        <td>{{ $provider->updated_at->format('M d, Y h:i A') }}</td>
                                                                                    </tr>
                                                                                    @if($provider->verification_notes)
                                                                                        <tr>
                                                                                            <td class="font-weight-bold">Notes:</td>
                                                                                            <td>{{ $provider->verification_notes }}</td>
                                                                                        </tr>
                                                                                    @endif
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                        @if($provider->provider_type === 'parking')
                                                                            <hr>
                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <h6 class="text-primary"><i class="fas fa-parking mr-2"></i>Parking Listings</h6>
                                                                                    @if($provider->parkingListings->count() > 0)
                                                                                        <table class="table table-sm table-striped">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>Name</th>
                                                                                                    <th>Location</th>
                                                                                                    <th>Total Spaces</th>
                                                                                                    <th>Status</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach($provider->parkingListings as $listing)
                                                                                                    <tr>
                                                                                                        <td>{{ $listing->name }}</td>
                                                                                                        <td>{{ $listing->location }}</td>
                                                                                                        <td>{{ $listing->total_spaces }}</td>
                                                                                                        <td>
                                                                                                            <span class="badge badge-{{ $listing->status === 'active' ? 'success' : 'secondary' }}">
                                                                                                                {{ ucfirst($listing->status) }}
                                                                                                            </span>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    @else
                                                                                        <p class="text-muted mb-0">No parking listings yet.</p>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Approve Modal -->
                                                        <div class="modal fade" id="approveModal{{ $provider->id }}" tabindex="-1" role="dialog">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-success text-white">
                                                                        <h5 class="modal-title">Approve Provider</h5>
                                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <form method="POST" action="{{ route('admin.providers.approve', $provider) }}">
                                                                        @csrf
                                                                        <div class="modal-body">
                                                                            <p>Are you sure you want to approve <strong>{{ $provider->user->name }}</strong>?</p>
                                                                            <div class="form-group">
                                                                                <label for="approve_notes{{ $provider->id }}">Notes (Optional)</label>
                                                                                <textarea name="notes" id="approve_notes{{ $provider->id }}" class="form-control" rows="3"></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                            <button type="submit" class="btn btn-success">Approve Provider</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Reject Modal -->
                                                        <div class="modal fade" id="rejectModal{{ $provider->id }}" tabindex="-1" role="dialog">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-danger text-white">
                                                                        <h5 class="modal-title">Reject Provider</h5>
                                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <form method="POST" action="{{ route('admin.providers.reject', $provider) }}">
                                                                        @csrf
                                                                        <div class="modal-body">
                                                                            <p>Are you sure you want to reject <strong>{{ $provider->user->name }}</strong>?</p>
                                                                            <div class="form-group">
                                                                                <label for="reject_notes{{ $provider->id }}">Reason for Rejection *</label>
                                                                                <textarea name="notes" id="reject_notes{{ $provider->id }}" class="form-control" rows="3" required></textarea>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                            <button type="submit" class="btn btn-danger">Reject Provider</button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-info mr-1" data-toggle="modal" data-target="#viewModal{{ $provider->id }}">
                                                            <i class="fas fa-eye"></i> View
                                                        </button>
                                                        <span class="text-muted">{{ ucfirst($provider->verification_status) }}</span>

                                                        <!-- View Provider Details Modal (for approved/rejected) -->
                                                        <div class="modal fade" id="viewModal{{ $provider->id }}" tabindex="-1" role="dialog">
                                                            <div class="modal-dialog modal-lg" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header bg-info text-white">
                                                                        <h5 class="modal-title"><i class="fas fa-user-circle mr-2"></i>Provider Details</h5>
                                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row">
                                                                            <div class="col-md-6">
                                                                                <h6 class="text-primary"><i class="fas fa-user mr-2"></i>Personal Information</h6>
                                                                                <table class="table table-sm table-borderless">
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">ID:</td>
                                                                                        <td>{{ $provider->id }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Name:</td>
                                                                                        <td>{{ $provider->user->name }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Email:</td>
                                                                                        <td>{{ $provider->user->email }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Phone:</td>
                                                                                        <td>{{ $provider->user->phone ?? 'N/A' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Address:</td>
                                                                                        <td>{{ $provider->user->address ?? 'N/A' }}</td>
                                                                                    </tr>
                                                                                </table>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <h6 class="text-primary"><i class="fas fa-briefcase mr-2"></i>Provider Information</h6>
                                                                                <table class="table table-sm table-borderless">
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Provider Type:</td>
                                                                                        <td class="text-capitalize">{{ $provider->provider_type }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Status:</td>
                                                                                        <td>
                                                                                            <span class="badge 
                                                                                                @if($provider->verification_status === 'approved') badge-success
                                                                                                @elseif($provider->verification_status === 'pending') badge-warning
                                                                                                @else badge-danger
                                                                                                @endif">
                                                                                                {{ ucfirst($provider->verification_status) }}
                                                                                            </span>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Registered:</td>
                                                                                        <td>{{ $provider->created_at->format('M d, Y h:i A') }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="font-weight-bold">Last Updated:</td>
                                                                                        <td>{{ $provider->updated_at->format('M d, Y h:i A') }}</td>
                                                                                    </tr>
                                                                                    @if($provider->verification_notes)
                                                                                        <tr>
                                                                                            <td class="font-weight-bold">Notes:</td>
                                                                                            <td>{{ $provider->verification_notes }}</td>
                                                                                        </tr>
                                                                                    @endif
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                        @if($provider->provider_type === 'parking')
                                                                            <hr>
                                                                            <div class="row">
                                                                                <div class="col-md-12">
                                                                                    <h6 class="text-primary"><i class="fas fa-parking mr-2"></i>Parking Listings</h6>
                                                                                    @if($provider->parkingListings->count() > 0)
                                                                                        <table class="table table-sm table-striped">
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>Name</th>
                                                                                                    <th>Location</th>
                                                                                                    <th>Total Spaces</th>
                                                                                                    <th>Status</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>
                                                                                                @foreach($provider->parkingListings as $listing)
                                                                                                    <tr>
                                                                                                        <td>{{ $listing->name }}</td>
                                                                                                        <td>{{ $listing->location }}</td>
                                                                                                        <td>{{ $listing->total_spaces }}</td>
                                                                                                        <td>
                                                                                                            <span class="badge badge-{{ $listing->status === 'active' ? 'success' : 'secondary' }}">
                                                                                                                {{ ucfirst($listing->status) }}
                                                                                                            </span>
                                                                                                        </td>
                                                                                                    </tr>
                                                                                                @endforeach
                                                                                            </tbody>
                                                                                        </table>
                                                                                    @else
                                                                                        <p class="text-muted mb-0">No parking listings yet.</p>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                {{ $providers->links() }}
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-users fa-5x text-muted mb-4"></i>
                                <h3>No Providers Yet</h3>
                                <p class="text-muted">No provider accounts have been created yet.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip()
})
</script>
@endsection
