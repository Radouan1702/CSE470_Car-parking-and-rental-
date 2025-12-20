<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Availability - {{ $parking->title }}
            </h2>
            <a href="{{ route('parking.show', $parking) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Back to Parking
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Add Availability Form -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Add Availability Slot</h3>
                        
                        <form method="POST" action="{{ route('parking.availability.store', $parking) }}">
                            @csrf

                            <div class="mb-4">
                                <label for="date" class="block text-sm font-medium text-gray-700">Date *</label>
                                <input type="date" name="date" id="date" value="{{ old('date', now()->format('Y-m-d')) }}" 
                                    min="{{ now()->format('Y-m-d') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="start_time" class="block text-sm font-medium text-gray-700">Start Time *</label>
                                <input type="time" name="start_time" id="start_time" value="{{ old('start_time', '08:00') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('start_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="end_time" class="block text-sm font-medium text-gray-700">End Time *</label>
                                <input type="time" name="end_time" id="end_time" value="{{ old('end_time', '18:00') }}" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @error('end_time')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add Slot
                            </button>
                        </form>

                        <div class="mt-6 p-4 bg-blue-50 rounded text-sm">
                            <p class="font-semibold text-blue-800 mb-2">💡 Quick Tips:</p>
                            <ul class="text-blue-700 space-y-1 text-xs">
                                <li>• Set multiple slots for different times</li>
                                <li>• End time must be after start time</li>
                                <li>• Overlapping slots will be rejected</li>
                                <li>• You can add slots for future dates</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Calendar View -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-4">Availability Calendar</h3>
                        
                        @if($availability->count() > 0)
                            <div class="space-y-6">
                                @foreach($availability as $date => $slots)
                                    <div class="border rounded-lg p-4">
                                        <h4 class="font-semibold text-lg mb-3 text-blue-600">
                                            {{ \Carbon\Carbon::parse($date)->format('l, F d, Y') }}
                                        </h4>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                            @foreach($slots as $slot)
                                                <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded">
                                                    <div>
                                                        <div class="text-sm font-medium text-green-800">
                                                            {{ \Carbon\Carbon::parse($slot->start_time)->format('g:i A') }}
                                                        </div>
                                                        <div class="text-xs text-green-600">
                                                            to {{ \Carbon\Carbon::parse($slot->end_time)->format('g:i A') }}
                                                        </div>
                                                    </div>
                                                    <form method="POST" action="{{ route('parking.availability.delete', [$parking, $slot]) }}" class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" onclick="return confirm('Delete this availability slot?')" 
                                                            class="text-red-600 hover:text-red-800">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No availability slots</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by adding your first availability slot.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
