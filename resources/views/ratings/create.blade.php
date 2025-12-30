@extends('layouts.app')

@section('title', 'Leave a Rating')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Header -->
            <div class="mb-4">
                <h1 class="h3 mb-1">
                    <i class="fas fa-star text-warning mr-2"></i>Leave a Rating
                </h1>
                <small class="text-muted">Rate your experience with this booking</small>
            </div>

            <!-- Booking Info -->
            <div class="card mb-4 bg-light">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Parking Space</h6>
                            <p class="mb-0"><strong>{{ $booking->parking->title }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-1">Dates</h6>
                            <p class="mb-0">
                                {{ $booking->check_in_date->format('M d') }} - {{ $booking->check_out_date->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rating Form -->
            <form action="{{ route('ratings.store', $booking) }}" method="POST" class="card shadow-sm">
                @csrf

                <div class="card-body">
                    <!-- Overall Rating -->
                    <div class="mb-4">
                        <label class="form-label">
                            <strong>Overall Rating</strong>
                            <span class="text-danger">*</span>
                        </label>
                        <div class="rating-input d-flex gap-2 mb-3">
                            @for ($i = 1; $i <= 5; $i++)
                                <input type="radio" id="overall_{{ $i }}" name="overall_rating" value="{{ $i }}" hidden>
                                <label for="overall_{{ $i }}" class="rating-star" style="cursor: pointer;">
                                    <i class="far fa-star fa-2x text-warning"></i>
                                </label>
                            @endfor
                        </div>
                        @error('overall_rating') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <hr>

                    <!-- Detailed Ratings -->
                    @if ($type === 'provider')
                        <div class="mb-3">
                            <label class="form-label">Cleanliness</label>
                            <div class="rating-input d-flex gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <input type="radio" id="clean_{{ $i }}" name="cleanliness" value="{{ $i }}" hidden>
                                    <label for="clean_{{ $i }}" style="cursor: pointer;">
                                        <i class="far fa-star text-warning"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Condition</label>
                            <div class="rating-input d-flex gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <input type="radio" id="condition_{{ $i }}" name="condition" value="{{ $i }}" hidden>
                                    <label for="condition_{{ $i }}" style="cursor: pointer;">
                                        <i class="far fa-star text-warning"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <div class="rating-input d-flex gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <input type="radio" id="location_{{ $i }}" name="location" value="{{ $i }}" hidden>
                                    <label for="location_{{ $i }}" style="cursor: pointer;">
                                        <i class="far fa-star text-warning"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Communication <span class="text-danger">*</span></label>
                        <div class="rating-input d-flex gap-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <input type="radio" id="comm_{{ $i }}" name="communication" value="{{ $i }}" hidden required>
                                <label for="comm_{{ $i }}" style="cursor: pointer;">
                                    <i class="far fa-star text-warning"></i>
                                </label>
                            @endfor
                        </div>
                        @error('communication') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    @if ($type === 'user')
                        <div class="mb-3">
                            <label class="form-label">Punctuality</label>
                            <div class="rating-input d-flex gap-2">
                                @for ($i = 1; $i <= 5; $i++)
                                    <input type="radio" id="punct_{{ $i }}" name="punctuality" value="{{ $i }}" hidden>
                                    <label for="punct_{{ $i }}" style="cursor: pointer;">
                                        <i class="far fa-star text-warning"></i>
                                    </label>
                                @endfor
                            </div>
                        </div>
                    @endif

                    <hr>

                    <!-- Review Text -->
                    <div class="mb-3">
                        <label for="review_text" class="form-label">Your Review</label>
                        <textarea class="form-control @error('review_text') is-invalid @enderror" 
                                  id="review_text" name="review_text" rows="4" 
                                  placeholder="Share details about your experience..."></textarea>
                        @error('review_text') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tags -->
                    <div class="mb-3">
                        <label class="form-label">Positive Tags (select what applies)</label>
                        <div>
                            @php
                                $positiveTags = ['Clean', 'Spacious', 'Secure', 'Responsive', 'Great Location', 'Good Value'];
                            @endphp
                            @foreach ($positiveTags as $tag)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="pos_{{ $loop->index }}" 
                                           name="positive_tags[]" value="{{ $tag }}">
                                    <label class="form-check-label" for="pos_{{ $loop->index }}">
                                        {{ $tag }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Negative Tags (select what applies)</label>
                        <div>
                            @php
                                $negativeTags = ['Dirty', 'Cramped', 'Unsafe', 'Unresponsive', 'Bad Location', 'Overpriced'];
                            @endphp
                            @foreach ($negativeTags as $tag)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="neg_{{ $loop->index }}" 
                                           name="negative_tags[]" value="{{ $tag }}">
                                    <label class="form-check-label" for="neg_{{ $loop->index }}">
                                        {{ $tag }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="card-footer bg-light d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-star mr-2"></i>Submit Rating
                    </button>
                    <a href="{{ route('booking-history.show', $booking) }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Interactive star rating
    document.querySelectorAll('.rating-input').forEach(container => {
        const stars = container.querySelectorAll('label');
        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                stars.forEach((s, i) => {
                    if (i <= index) {
                        s.querySelector('i').classList.remove('far');
                        s.querySelector('i').classList.add('fas');
                    } else {
                        s.querySelector('i').classList.remove('fas');
                        s.querySelector('i').classList.add('far');
                    }
                });
            });
        });
    });
</script>
@endsection
