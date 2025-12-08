<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Become a Provider') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Create Provider Account</h3>

                    <form method="POST" action="{{ route('provider.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="provider_type" class="block text-sm font-medium text-gray-700">Provider Type</label>
                            <select id="provider_type" name="provider_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">Select Provider Type</option>
                                <option value="parking" {{ old('provider_type') === 'parking' ? 'selected' : '' }}>Parking Space Provider</option>
                                <option value="vehicle" {{ old('provider_type') === 'vehicle' ? 'selected' : '' }}>Vehicle Rental Provider</option>
                                <option value="both" {{ old('provider_type') === 'both' ? 'selected' : '' }}>Both</option>
                            </select>
                            @error('provider_type')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded">
                            <p class="text-blue-800 text-sm">
                                <strong>Note:</strong> Your provider account will require verification by an administrator before you can start listing services on the platform.
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Create Provider Account
                            </button>

                            <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-gray-900">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
