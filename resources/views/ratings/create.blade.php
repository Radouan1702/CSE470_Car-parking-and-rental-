@extends('layouts.carbook')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Rate Your Experience</h1>
        <p class="text-gray-600 mb-6">Please rate your experience with <strong>{{ $ratee->name }}</strong></p>

        <form action="{{ route('ratings.store', ['bookingId' => $bookingId, 'bookingType' => $bookingType]) }}" method="POST">
            @csrf

            <!-- Star Rating -->
            <div class="mb-6">
                <label class="block text-lg font-semibold text-gray-900 mb-3">Overall Rating</label>
                <div class="flex gap-2" id="star-rating">
                    @for($i = 1; $i <= 5; $i++)
                        <button type="button" class="star-btn text-4xl cursor-pointer transition-transform hover:scale-110"
                            data-rating="{{ $i }}" onclick="setRating({{ $i }})">
                            ☆
                        </button>
                    @endfor
                </div>
                <input type="hidden" id="rating-input" name="rating" value="">
                @error('rating')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Detailed Feedback (Parking) -->
            @if($bookingType === 'parking')
            <div class="mb-6 bg-blue-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Feedback Details</h3>
                
                <div class="space-y-3">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="on_time" class="w-5 h-5 text-blue-600" {{ old('on_time') ? 'checked' : '' }}>
                        <span class="ml-3 text-gray-700">Provider was available on time</span>
                    </label>
                    
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="cleanliness" class="w-5 h-5 text-blue-600" {{ old('cleanliness') ? 'checked' : '' }}>
                        <span class="ml-3 text-gray-700">Parking space was clean</span>
                    </label>
                    
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="condition" class="w-5 h-5 text-blue-600" {{ old('condition') ? 'checked' : '' }}>
                        <span class="ml-3 text-gray-700">Parking space was in good condition</span>
                    </label>
                    
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="communication" class="w-5 h-5 text-blue-600" {{ old('communication') ? 'checked' : '' }}>
                        <span class="ml-3 text-gray-700">Communication was clear</span>
                    </label>
                </div>
            </div>
            @endif

            <!-- Review Text -->
            <div class="mb-6">
                <label for="review" class="block text-lg font-semibold text-gray-900 mb-2">Your Review (Optional)</label>
                <textarea id="review" name="review" rows="4" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Share your experience...">{{ old('review') }}</textarea>
                @error('review')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition">
                    Submit Rating
                </button>
                <a href="{{ route('bookings.show', ['booking' => $bookingId]) }}" 
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-3 px-4 rounded-lg text-center transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function setRating(value) {
    document.getElementById('rating-input').value = value;
    
    // Update star display
    document.querySelectorAll('.star-btn').forEach((btn, index) => {
        if (index < value) {
            btn.textContent = '★';
            btn.classList.add('text-yellow-400');
        } else {
            btn.textContent = '☆';
            btn.classList.remove('text-yellow-400');
        }
    });
}

// Initialize rating display if value already set
document.addEventListener('DOMContentLoaded', function() {
    const rating = document.getElementById('rating-input').value;
    if (rating) {
        setRating(rating);
    }
});
</script>
@endsection
