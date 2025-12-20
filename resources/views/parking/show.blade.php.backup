<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $parking->title }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('parking.edit', $parking) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
                <a href="{{ route('parking.availability', $parking) }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                    Manage Availability
                </a>
                <a href="{{ route('parking.requests', $parking) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                    View Requests
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Parking Details -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            @if($parking->photo_path)
                                <img src="{{ asset('storage/' . $parking->photo_path) }}" alt="{{ $parking->title }}" class="w-full h-64 object-cover rounded-lg mb-4">
                            @endif

                            <div class="mb-4">
                                <h3 class="text-lg font-semibold mb-2">Description</h3>
                                <p class="text-gray-700">{{ $parking->description ?: 'No description provided.' }}</p>
                            </div>

                            <div class="mb-4">
                                <h3 class="text-lg font-semibold mb-2">Address</h3>
                                <p class="text-gray-700">{{ $parking->full_address }}</p>
                            </div>

                            <div>
                                <h3 class="text-lg font-semibold mb-2">Status</h3>
                                <span class="px-3 py-1 rounded {{ $parking->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($parking->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Delete Parking -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-red-600 mb-2">Danger Zone</h3>
                            <p class="text-sm text-gray-600 mb-4">Once you delete this parking listing, all of its data will be permanently deleted.</p>
                            <form method="POST" action="{{ route('parking.destroy', $parking) }}" onsubmit="return confirm('Are you sure you want to delete this parking listing? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Delete Parking Listing
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Pricing -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Hourly Pricing</h3>
                            @if($parking->pricing->count() > 0)
                                <div class="space-y-3">
                                    @foreach($parking->pricing as $price)
                                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                                            <span class="font-medium capitalize">{{ $price->car_type }} Car</span>
                                            <span class="text-lg font-bold text-blue-600">${{ number_format($price->hourly_rate, 2) }}/hr</span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-gray-500 text-sm">No pricing set.</p>
                            @endif
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Statistics</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Total Requests</span>
                                    <span class="font-bold">{{ $parking->requests->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Pending</span>
                                    <span class="font-bold text-yellow-600">{{ $parking->requests->where('status', 'pending')->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Accepted</span>
                                    <span class="font-bold text-green-600">{{ $parking->requests->where('status', 'accepted')->count() }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Rejected</span>
                                    <span class="font-bold text-red-600">{{ $parking->requests->where('status', 'rejected')->count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Slots -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold mb-4">Upcoming Availability</h3>
                            @if($parking->availability->count() > 0)
                                <div class="space-y-2 max-h-64 overflow-y-auto">
                                    @foreach($parking->availability->take(5) as $slot)
                                        <div class="text-sm p-2 bg-gray-50 rounded">
                                            <div class="font-medium">{{ \Carbon\Carbon::parse($slot->date)->format('M d, Y') }}</div>
                                            <div class="text-gray-600">{{ $slot->start_time }} - {{ $slot->end_time }}</div>
                                        </div>
                                    @endforeach
                                </div>
                                @if($parking->availability->count() > 5)
                                    <a href="{{ route('parking.availability', $parking) }}" class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">
                                        View all {{ $parking->availability->count() }} slots →
                                    </a>
                                @endif
                            @else
                                <p class="text-gray-500 text-sm">No availability slots set.</p>
                                <a href="{{ route('parking.availability', $parking) }}" class="text-blue-600 hover:text-blue-800 text-sm mt-2 inline-block">
                                    Add availability →
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
