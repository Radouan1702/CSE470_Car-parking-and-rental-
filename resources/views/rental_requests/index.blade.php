@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Sent Rental Requests</h1>

    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-striped">
        <thead><tr><th>Vehicle</th><th>Start</th><th>End</th><th>Distance (km)</th><th>Est. Fare</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($requests as $r)
                <tr>
                    <td>{{ optional($r->vehicle)->model ?? '—' }}</td>
                    <td>{{ $r->start_time }}</td>
                    <td>{{ $r->end_time }}</td>
                    <td>{{ $r->estimated_distance ?? '—' }}</td>
                    <td>{{ $r->estimated_fare ? '$' . number_format($r->estimated_fare, 2) : '—' }}</td>
                    <td>{{ ucfirst($r->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No requests sent yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection