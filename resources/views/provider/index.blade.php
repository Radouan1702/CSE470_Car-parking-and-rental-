<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Provider Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($provider)
                        <!-- Quick Actions -->
                        @if($provider->verification_status === 'approved' && in_array($provider->provider_type, ['parking', 'both']))
                            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <h3 class="text-lg font-semibold mb-3 text-blue-800">Quick Actions</h3>
                                <div class="flex gap-3">
                                    <a href="{{ route('parking.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                                        </svg>
                                        Manage Parking Listings
                                    </a>
                                    <a href="{{ route('parking.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Add New Parking
                                    </a>
                                </div>
                            </div>
                        @endif

                        <h3 class="text-lg font-semibold mb-4">Provider Information</h3>
                        
                        <div class="mb-4">
                            <strong>Provider Type:</strong> 
                            <span class="capitalize">{{ $provider->provider_type }}</span>
                        </div>

                        <div class="mb-4">
                            <strong>Verification Status:</strong>
                            <span class="px-2 py-1 rounded text-sm
                                @if($provider->verification_status === 'approved') bg-green-100 text-green-800
                                @elseif($provider->verification_status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($provider->verification_status) }}
                            </span>
                        </div>

                        @if($provider->verification_notes)
                            <div class="mb-4">
                                <strong>Verification Notes:</strong>
                                <p class="mt-1 text-gray-600">{{ $provider->verification_notes }}</p>
                            </div>
                        @endif

                        @if($provider->verification_status === 'pending')
                            <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded">
                                <p class="text-yellow-800">
                                    <strong>Note:</strong> Your provider account is pending verification. You will be able to list services once approved by an administrator.
                                </p>
                            </div>
                        @elseif($provider->verification_status === 'approved')
                            <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded">
                                <p class="text-green-800">
                                    <strong>Congratulations!</strong> Your provider account is approved. You can now list your services.
                                </p>
                            </div>
                        @elseif($provider->verification_status === 'rejected')
                            <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded">
                                <p class="text-red-800">
                                    <strong>Notice:</strong> Your provider application has been rejected. Please contact support for more information.
                                </p>
                            </div>
                        @endif

                        <!-- Update Provider Form -->
                        <form method="POST" action="{{ route('provider.update') }}" class="mt-6">
                            @csrf
                            @method('PATCH')

                            <div class="mb-4">
                                <label for="provider_type" class="block text-sm font-medium text-gray-700">Provider Type</label>
                                <select id="provider_type" name="provider_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="parking" {{ $provider->provider_type === 'parking' ? 'selected' : '' }}>Parking Space Provider</option>
                                    <option value="vehicle" {{ $provider->provider_type === 'vehicle' ? 'selected' : '' }}>Vehicle Rental Provider</option>
                                    <option value="both" {{ $provider->provider_type === 'both' ? 'selected' : '' }}>Both</option>
                                </select>
                            </div>

                            <div class="flex items-center justify-between">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Update Provider Info
                                </button>

                                <form method="POST" action="{{ route('provider.destroy') }}" onsubmit="return confirm('Are you sure you want to delete your provider account?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Delete Provider Account
                                    </button>
                                </form>
                            </div>
                        </form>
                    @else
                        <div class="text-center">
                            <p class="mb-4">You don't have a provider account yet.</p>
                            <a href="{{ route('provider.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Become a Provider
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
