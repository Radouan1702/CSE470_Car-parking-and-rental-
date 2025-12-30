@extends('layouts.carbook')
@section('title', 'Manage Availability - ' . $parking->title)

@section('content')
<section class="hero-wrap hero-wrap-2 js-fullheight" style="background-image: url('{{ asset('carbook/images/bg_3.jpg') }}'); height: 250px;" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" style="height: 250px;">
      <div class="col-md-9 ftco-animate pb-5">
          <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('welcome') }}">Home <i class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a href="{{ route('parking.index') }}">My Parking <i class="ion-ios-arrow-forward"></i></a></span> <span>Availability <i class="ion-ios-arrow-forward"></i></span></p>
        <h1 class="mb-3 bread">Manage Availability</h1>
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
                <a href="{{ route('parking.show', $parking) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Parking
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-plus-circle mr-2"></i>Add Availability</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('parking.availability.store', $parking) }}">
                            @csrf

                            <div class="form-group">
                                <label for="date">Date *</label>
                                <input type="date" name="date" id="date" value="{{ old('date') }}" required class="form-control">
                                @error('date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="start_time">Start Time *</label>
                                <input type="time" name="start_time" id="start_time" value="{{ old('start_time') }}" required class="form-control">
                                @error('start_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="end_time">End Time *</label>
                                <input type="time" name="end_time" id="end_time" value="{{ old('end_time') }}" required class="form-control">
                                @error('end_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="is_available">Status *</label>
                                <select name="is_available" id="is_available" required class="form-control">
                                    <option value="1" {{ old('is_available') == '1' ? 'selected' : '' }}>Available</option>
                                    <option value="0" {{ old('is_available') == '0' ? 'selected' : '' }}>Blocked</option>
                                </select>
                                <small class="form-text text-muted">Mark as "Blocked" to prevent bookings for this time slot.</small>
                                @error('is_available')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-plus mr-2"></i>Add Availability
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt mr-2"></i>Current Availability Slots</h5>
                    </div>
                    <div class="card-body">
                        @if($availabilities->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($availabilities as $availability)
                                            <tr>
                                                <td>{{ $availability->date->format('M d, Y') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->start_time)->format('g:i A') }}</td>
                                                <td>{{ \Carbon\Carbon::parse($availability->date->format('Y-m-d') . ' ' . $availability->end_time)->format('g:i A') }}</td>
                                                <td>
                                                    <span class="badge {{ $availability->is_available ? 'badge-success' : 'badge-secondary' }}">
                                                        {{ $availability->is_available ? 'Available' : 'Blocked' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <form method="POST" action="{{ route('parking.availability.delete', [$parking, $availability]) }}" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this availability slot?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                {{ $availabilities->links() }}
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                                <p class="text-muted">No availability slots set yet. Add your first availability slot using the form.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
