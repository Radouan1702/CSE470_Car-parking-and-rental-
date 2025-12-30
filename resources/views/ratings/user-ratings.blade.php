@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- User Profile Header -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <div class="flex items-center gap-6">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="{{ $user->name }}" 
                        class="w-24 h-24 rounded-full object-cover border-4 border-blue-500">
                @else
                    <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
                
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-gray-600 mt-2">{{ $user->email }}</p>
                    
                    @if($user->phone)
                        <p class="text-gray-600">{{ $user->phone }}</p>
                    @endif
                    
                    @if($user->address)
                        <p class="text-gray-600">{{ $user->address }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Rating Summary -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Rating Summary</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Average Rating -->
                <div class="text-center">
                    @if($averageRating)
                        <div class="text-6xl font-bold text-yellow-400 mb-2">{{ $averageRating }}</div>
                        <div class="text-yellow-400 text-3xl mb-2">
                            @for($i = 0; $i < 5; $i++)
                                @if($i < floor($averageRating))
                                    ★
                                @elseif($i < $averageRating)
                                    ◔
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                        <p class="text-gray-600">out of 5.0</p>
                    @else
                        <p class="text-gray-600 text-lg">No ratings yet</p>
                    @endif
                </div>

                <!-- Total Ratings -->
                <div class="text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalRatings }}</div>
                    <p class="text-gray-600">{{ $totalRatings === 1 ? 'Rating' : 'Ratings' }}</p>
                </div>
            </div>

            <!-- Rating Distribution -->
            @if($totalRatings > 0)
            <div class="mt-8 pt-8 border-t">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Rating Distribution</h3>
                <div class="space-y-3">
                    @for($rating = 5; $rating >= 1; $rating--)
                        @php
                            $count = $ratingDistribution[$rating] ?? 0;
                            $percentage = $totalRatings > 0 ? ($count / $totalRatings) * 100 : 0;
                        @endphp
                        <div class="flex items-center gap-4">
                            <span class="w-12 text-sm font-semibold text-gray-700">{{ $rating }} ★</span>
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="w-12 text-sm text-gray-600">{{ $count }}</span>
                        </div>
                    @endfor
                </div>
            </div>
            @endif
        </div>

        <!-- Individual Ratings -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Reviews ({{ $totalRatings }})</h2>

            @if($ratings->count() > 0)
                <div class="space-y-6">
                    @foreach($ratings as $rating)
                        <div class="border-b pb-6 last:border-b-0">
                            <!-- Rater Info -->
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $rating->rater->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $rating->created_at->format('M d, Y') }}</p>
                                </div>
                                
                                <!-- Rating Stars -->
                                <div class="flex items-center gap-2">
                                    <span class="text-2xl text-yellow-400">
                                        @for($i = 0; $i < 5; $i++)
                                            @if($i < $rating->rating)
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </span>
                                    <span class="font-semibold text-gray-900">{{ $rating->rating }}.0</span>
                                </div>
                            </div>

                            <!-- Rating Label -->
                            <p class="text-sm text-blue-600 font-medium mb-3">{{ $rating->getRatingLabel() }}</p>

                            <!-- Review Text -->
                            @if($rating->review)
                                <p class="text-gray-700 mb-3">{{ $rating->review }}</p>
                            @endif

                            <!-- Detailed Feedback -->
                            @if($rating->isParking())
                                <div class="bg-gray-50 p-4 rounded-lg mb-3">
                                    <p class="text-sm font-semibold text-gray-900 mb-2">Feedback:</p>
                                    <ul class="space-y-1 text-sm text-gray-700">
                                        @if(!is_null($rating->on_time))
                                            <li>✓ Availability: {{ $rating->on_time ? 'On time' : 'Late' }}</li>
                                        @endif
                                        @if(!is_null($rating->cleanliness))
                                            <li>✓ Cleanliness: {{ $rating->cleanliness ? 'Very clean' : 'Not clean' }}</li>
                                        @endif
                                        @if(!is_null($rating->condition))
                                            <li>✓ Condition: {{ $rating->condition ? 'Good condition' : 'Poor condition' }}</li>
                                        @endif
                                        @if(!is_null($rating->communication))
                                            <li>✓ Communication: {{ $rating->communication ? 'Clear' : 'Not clear' }}</li>
                                        @endif
                                    </ul>
                                </div>
                            @endif

                            <!-- Actions (only for rater) -->
                            @if(auth()->check() && auth()->id() === $rating->rater_id)
                                <div class="flex gap-2 mt-3">
                                    <a href="{{ route('ratings.edit', $rating) }}" 
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Edit
                                    </a>
                                    <form action="{{ route('ratings.destroy', $rating) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium"
                                            onclick="return confirm('Are you sure?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($ratings->hasPages())
                    <div class="mt-8">
                        {{ $ratings->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-12">
                    <p class="text-gray-600 text-lg">No ratings yet</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
