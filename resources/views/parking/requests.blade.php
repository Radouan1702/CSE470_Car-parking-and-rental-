@extends('layouts.carbook')
@section('title', 'Booking Requests - ' . $parking->title)

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('parking.index') }}">My Parking <i class="ion-ios-arrow-forward"></i></a></span> <span>Booking Requests <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Booking Requests</h1>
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

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h3>Requests for: {{ $parking->title }}</h3>
                    <a href="{{ route('parking.show', $parking) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Parking
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @if($requests->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>User</th>
                                    <th>Car Type</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($requests as $request)
                                    <tr>
                                        <td>
                                            {{ $request->user->name }}<br>
                                            <small class="text-muted">{{ $request->user->email }}</small>
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ ucfirst($request->car_type) }}</span>
                                        </td>
                                        <td>{{ $request->start_date->format('M d, Y H:i') }}</td>
                                        <td>{{ $request->end_date->format('M d, Y H:i') }}</td>
                                        <td><strong>TK {{ number_format($request->total_price, 2) }}</strong></td>
                                        <td>
                                            @if($request->status === 'pending')
                                                <span class="badge badge-warning">Pending</span>
                                            @elseif($request->status === 'accepted')
                                                <span class="badge badge-success">Accepted</span>
                                            @elseif($request->status === 'rejected')
                                                <span class="badge badge-danger">Rejected</span>
                                            @elseif($request->status === 'cancelled')
                                                <span class="badge badge-secondary">Cancelled</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($request->status === 'pending')
                                                <form method="POST" action="{{ route('parking.requests.accept', [$parking, $request]) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Accept this booking request?')">
                                                        <i class="fas fa-check"></i> Accept
                                                    </button>
                                                </form>
                                                
                                                <form method="POST" action="{{ route('parking.requests.reject', [$parking, $request]) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Reject this booking request?')">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted">No action available</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            {{ $requests->links() }}
                        </div>
                    </div>
                @else
                    <div class="card text-center py-5">
                        <div class="card-body">
                            <i class="fas fa-inbox fa-5x text-muted mb-4"></i>
                            <h3>No Booking Requests</h3>
                            <p class="text-muted">This parking space doesn't have any booking requests yet.</p>
                            <a href="{{ route('parking.show', $parking) }}" class="btn btn-primary mt-3">
                                <i class="fas fa-arrow-left mr-2"></i>Back to Parking Details
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
