<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Parking Listing') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('parking.update', $parking) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="block text-sm font-medium text-gray-700">Parking Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $parking->title) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $parking->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Full Address -->
                        <div class="mb-4">
                            <label for="full_address" class="block text-sm font-medium text-gray-700">Full Address *</label>
                            <textarea name="full_address" id="full_address" rows="2" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('full_address', $parking->full_address) }}</textarea>
                            @error('full_address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Current Photo -->
                        @if($parking->photo_path)
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Photo</label>
                                <img src="{{ asset('storage/' . $parking->photo_path) }}" alt="{{ $parking->title }}" class="w-48 h-32 object-cover rounded">
                            </div>
                        @endif

                        <!-- Photo -->
                        <div class="mb-4">
                            <label for="photo" class="block text-sm font-medium text-gray-700">Change Photo</label>
                            <input type="file" name="photo" id="photo" accept="image/*"
                                class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-md file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100">
                            <p class="mt-1 text-sm text-gray-500">JPG, JPEG or PNG. Max 2MB.</p>
                            @error('photo')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pricing Section -->
                        <div class="mb-6 p-4 border rounded-lg bg-gray-50">
                            <h3 class="text-lg font-semibold mb-4">Hourly Pricing by Car Size</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                @php
                                    $pricingMap = $parking->pricing->keyBy('car_type');
                                @endphp

                                <!-- Small Car -->
                                <div>
                                    <label for="price_small" class="block text-sm font-medium text-gray-700">Small Car ($/hr) *</label>
                                    <input type="number" name="price_small" id="price_small" step="0.01" min="0" 
                                        value="{{ old('price_small', $pricingMap->get('small')->hourly_rate ?? '') }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('price_small')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Medium Car -->
                                <div>
                                    <label for="price_medium" class="block text-sm font-medium text-gray-700">Medium Car ($/hr) *</label>
                                    <input type="number" name="price_medium" id="price_medium" step="0.01" min="0" 
                                        value="{{ old('price_medium', $pricingMap->get('medium')->hourly_rate ?? '') }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('price_medium')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Large Car -->
                                <div>
                                    <label for="price_large" class="block text-sm font-medium text-gray-700">Large Car ($/hr) *</label>
                                    <input type="number" name="price_large" id="price_large" step="0.01" min="0" 
                                        value="{{ old('price_large', $pricingMap->get('large')->hourly_rate ?? '') }}" required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    @error('price_large')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" id="status" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="active" {{ old('status', $parking->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $parking->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-between mt-6">
                            <a href="{{ route('parking.show', $parking) }}" class="text-gray-600 hover:text-gray-900">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                                Update Parking Listing
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
