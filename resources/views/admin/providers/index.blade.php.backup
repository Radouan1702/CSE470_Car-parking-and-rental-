<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Providers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">All Providers</h3>

                    @if($providers->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Provider Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($providers as $provider)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $provider->id }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $provider->user->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $provider->user->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">{{ $provider->provider_type }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if($provider->verification_status === 'approved') bg-green-100 text-green-800
                                                    @elseif($provider->verification_status === 'pending') bg-yellow-100 text-yellow-800
                                                    @else bg-red-100 text-red-800
                                                    @endif">
                                                    {{ ucfirst($provider->verification_status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $provider->created_at->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                @if($provider->verification_status === 'pending')
                                                    <form method="POST" action="{{ route('admin.providers.approve', $provider) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-green-600 hover:text-green-900 mr-3" onclick="return confirm('Approve this provider?')">
                                                            Approve
                                                        </button>
                                                    </form>
                                                    
                                                    <button onclick="showRejectModal({{ $provider->id }})" class="text-red-600 hover:text-red-900">
                                                        Reject
                                                    </button>
                                                @elseif($provider->verification_status === 'approved')
                                                    <span class="text-gray-400">Approved</span>
                                                @else
                                                    <form method="POST" action="{{ route('admin.providers.approve', $provider) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" class="text-green-600 hover:text-green-900" onclick="return confirm('Re-approve this provider?')">
                                                            Re-approve
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Reject Modal -->
                                        <tr id="reject-modal-{{ $provider->id }}" style="display: none;">
                                            <td colspan="7" class="px-6 py-4 bg-gray-50">
                                                <form method="POST" action="{{ route('admin.providers.reject', $provider) }}">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason (Required)</label>
                                                        <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                                                    </div>
                                                    <div class="flex gap-2">
                                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                            Confirm Rejection
                                                        </button>
                                                        <button type="button" onclick="hideRejectModal({{ $provider->id }})" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                            Cancel
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $providers->links() }}
                        </div>
                    @else
                        <p class="text-gray-600">No providers found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function showRejectModal(providerId) {
            document.getElementById('reject-modal-' + providerId).style.display = 'table-row';
        }

        function hideRejectModal(providerId) {
            document.getElementById('reject-modal-' + providerId).style.display = 'none';
        }
    </script>
</x-app-layout>
