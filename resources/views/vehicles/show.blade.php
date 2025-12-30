<?php
@extends('layouts.app')

@section('content')
<div class="container">
    <!-- existing vehicle details markup here -->

    @auth
    <div class="card mt-4" id="request">
        <div class="card-body">
            <h5 class="card-title">Request Rental</h5>

            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

            <form method="POST" action="{{ route('rental.store') }}">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

                <div class="mb-3">
                    <label class="form-label">Start time</label>
                    <input type="datetime-local" name="start_time" class="form-control" required>
                    @error('start_time')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">End time</label>
                    <input type="datetime-local" name="end_time" class="form-control" required>
                    @error('end_time')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Estimated distance (km)</label>
                    <input type="number" name="estimated_distance" class="form-control" min="0">
                    @error('estimated_distance')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary">Request Rental</button>
            </form>
        </div>
    </div>
    @else
        <p class="mt-4">Please <a href="{{ route('login') }}">log in</a> to request a rental.</p>
    @endauth

    <!-- existing vehicle details markup here -->
</div>
@endsection