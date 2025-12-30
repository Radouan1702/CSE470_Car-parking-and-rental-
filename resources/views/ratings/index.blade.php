@extends('layouts.app')

@section('title', 'Ratings')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">
                <i class="fas fa-star text-warning mr-2"></i>Ratings & Reviews
            </h1>
            <small class="text-muted">Your ratings and reviews from bookings</small>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Total Ratings Given</h6>
                    <h3 class="mb-0 text-warning">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Average Rating</h6>
                    <h3 class="mb-0">
                        <i class="fas fa-star text-warning"></i>
                        {{ number_format($stats['average'], 1) }}/5.0
                    </h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-1">Helpful Ratings</h6>
                    <h3 class="mb-0 text-success">{{ $stats['helpful_count'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Ratings List -->
    <div class="row">
        @forelse ($ratings as $rating)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h6 class="card-title mb-1">{{ $rating->reviewee->name }}</h6>
                                <small class="text-muted">{{ $rating->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="badge" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
                                {{ number_format($rating->overall_rating, 1) }} ★
                            </span>
                        </div>

                        <!-- Review Text -->
                        @if ($rating->review_text)
                            <p class="card-text mb-3">{{ Str::limit($rating->review_text, 150) }}</p>
                        @endif

                        <!-- Rating Criteria -->
                        <div class="mb-3">
                            @if ($rating->communication)
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">Communication</small>
                                    <small>
                                        @for ($i = 0; $i < $rating->communication; $i++)
                                            <i class="fas fa-star text-warning"></i>
                                        @endfor
                                        @for ($i = $rating->communication; $i < 5; $i++)
                                            <i class="far fa-star text-warning"></i>
                                        @endfor
                                    </small>
                                </div>
                            @endif
                            @if ($rating->punctuality)
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Punctuality</small>
                                    <small>
                                        @for ($i = 0; $i < $rating->punctuality; $i++)
                                            <i class="fas fa-star text-warning"></i>
                                        @endfor
                                        @for ($i = $rating->punctuality; $i < 5; $i++)
                                            <i class="far fa-star text-warning"></i>
                                        @endfor
                                    </small>
                                </div>
                            @endif
                        </div>

                        <!-- Tags -->
                        @if ($rating->positive_tags)
                            <div class="mb-2">
                                @foreach ($rating->positive_tags as $tag)
                                    <span class="badge bg-success me-1">{{ $tag }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if ($rating->is_flagged)
                            <div class="alert alert-warning alert-sm py-1 px-2 mb-3">
                                <i class="fas fa-flag mr-1"></i><small>Flagged for review</small>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-light">
                        <a href="{{ route('ratings.show', $rating) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye mr-1"></i>View Full
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-2"></i>
                    No ratings yet. Complete bookings to leave ratings!
                </div>
            </div>
        @endforelse
    </div>

    @if ($ratings->hasPages())
        <div class="mt-4">
            {{ $ratings->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection
