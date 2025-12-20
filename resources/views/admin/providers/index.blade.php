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
                                                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#approveModal{{ $provider->id }}">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#rejectModal{{ $provider->id }}">
                                                            <i class="fas fa-times"></i> Reject
                                                        </button>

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
                                                        <span class="text-muted">{{ ucfirst($provider->verification_status) }}</span>
                                                        @if($provider->verification_notes)
                                                            <button type="button" class="btn btn-sm btn-info" data-toggle="tooltip" title="{{ $provider->verification_notes }}">
                                                                <i class="fas fa-info-circle"></i>
                                                            </button>
                                                        @endif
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
