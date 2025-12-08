<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Parking Listings') }}
            </h2>
            <a href="{{ route('parking.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Add New Parking
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($parkingListings->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($parkingListings as $parking)
                                <div class="border rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                                    @if($parking->photo_path)
                                        <img src="{{ asset('storage/' . $parking->photo_path) }}" alt="{{ $parking->title }}" class="w-full h-48 object-cover">
                                    @else
                                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-400">No Image</span>
                                        </div>
                                    @endif
                                    
                                    <div class="p-4">
                                        <div class="flex justify-between items-start mb-2">
                                            <h3 class="text-lg font-semibold">{{ $parking->title }}</h3>
                                            <span class="px-2 py-1 text-xs rounded {{ $parking->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ ucfirst($parking->status) }}
                                            </span>
                                        </div>
                                        
                                        <p class="text-sm text-gray-600 mb-2">
                                            <i class="fas fa-map-marker-alt"></i> {{ Str::limit($parking->full_address, 50) }}
                                        </p>
                                        
                                        <p class="text-sm text-gray-500 mb-4">
                                            {{ $parking->requests_count }} booking(s)
                                        </p>
                                        
                                        <div class="flex gap-2">
                                            <a href="{{ route('parking.show', $parking) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 px-3 rounded text-sm">
                                                View
                                            </a>
                                            <a href="{{ route('parking.edit', $parking) }}" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white text-center py-2 px-3 rounded text-sm">
                                                Edit
                                            </a>
                                            <a href="{{ route('parking.availability', $parking) }}" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-center py-2 px-3 rounded text-sm">
                                                Availability
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $parkingListings->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No parking listings</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new parking listing.</p>
                            <div class="mt-6">
                                <a href="{{ route('parking.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    + Add New Parking
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
