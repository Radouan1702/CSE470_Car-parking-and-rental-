@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.listings.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
            <h1 class="text-4xl font-bold text-gray-900">🅿️ Listing Details</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Listing Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-8 mb-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $listing->title }}</h2>
                        <p class="text-gray-600">📍 {{ $listing->full_address }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold 
                        {{ $listing->approval_status === 'approved' ? 'bg-green-100 text-green-800' : 
                           ($listing->approval_status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800') }}">
                        {{ ucfirst($listing->approval_status) }}
                    </span>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-600 mb-2">Description</p>
                    <p class="text-gray-900">{{ $listing->description }}</p>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="text-lg font-semibold">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                {{ $listing->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($listing->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Complaints</p>
                        <p class="text-lg font-semibold">
                            @if($listing->complaint_count > 0)
                                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">⚠️ {{ $listing->complaint_count }}</span>
                            @else
                                <span class="text-gray-900">0</span>
                            @endif
                        </p>
                    </div>
                </div>

                @if($listing->approval_notes)
                    <div class="p-4 bg-blue-50 rounded-lg mb-6">
                        <p class="text-sm text-gray-600 mb-2">Approval Notes</p>
                        <p class="text-gray-900">{{ $listing->approval_notes }}</p>
                    </div>
                @endif

                @if($listing->photo_path)
                    <div class="mb-6">
                        <p class="text-sm text-gray-600 mb-2">Photo</p>
                        <img src="{{ asset('storage/' . $listing->photo_path) }}" alt="{{ $listing->title }}" class="w-full h-96 object-cover rounded-lg">
                    </div>
                @endif

                <div class="mb-6">
                    <p class="text-sm text-gray-600 mb-2">Provider</p>
                    <div class="flex items-center gap-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $listing->provider->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $listing->provider->user->email }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-600 mb-2">Created</p>
                    <p class="text-gray-900">{{ $listing->created_at->format('F d, Y \a\t H:i') }}</p>
                </div>
            </div>

            <!-- Pricing & Availability -->
            <div class="bg-white rounded-lg shadow p-8 mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">💰 Pricing Rules</h3>
                <div class="space-y-2">
                    @forelse($listing->pricing as $price)
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded">
                            <span class="font-medium text-gray-900">{{ $price->car_type }}</span>
                            <span class="font-bold text-gray-900">${{ number_format($price->hourly_rate, 2) }}/hr</span>
                        </div>
                    @empty
                        <p class="text-gray-500">No pricing rules set.</p>
                    @endforelse
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">⚙️ Actions</h3>

                <div class="space-y-4">
                    @if($listing->approval_status === 'pending')
                        <button type="button" onclick="document.getElementById('approveModal').classList.remove('hidden')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            ✓ Approve Listing
                        </button>
                        <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            ✗ Reject Listing
                        </button>
                    @elseif($listing->approval_status === 'under_review')
                        <button type="button" onclick="document.getElementById('approveModal').classList.remove('hidden')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            ✓ Approve
                        </button>
                        <button type="button" onclick="document.getElementById('rejectModal').classList.remove('hidden')" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            ✗ Reject
                        </button>
                    @else
                        @if($listing->approval_status !== 'approved')
                            <button type="button" onclick="document.getElementById('approveModal').classList.remove('hidden')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                ✓ Approve
                            </button>
                        @endif
                    @endif

                    @if($listing->complaint_count > 0)
                        <form action="{{ route('admin.listings.mark-review', $listing) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                                🔍 Mark Under Review
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.listings.destroy', $listing) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition" onclick="return confirm('Delete this listing? This cannot be undone.')">
                            🗑️ Delete Listing
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div>
            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Statistics</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Requests:</span>
                        <span class="font-semibold text-gray-900">{{ $listing->requests->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Availability Slots:</span>
                        <span class="font-semibold text-gray-900">{{ $listing->availability->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Provider Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">👤 Provider</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            {{ $listing->provider->isApproved() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($listing->provider->verification_status) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <a href="mailto:{{ $listing->provider->user->email }}" class="text-blue-600 hover:text-blue-800">{{ $listing->provider->user->email }}</a>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="text-gray-900">{{ $listing->provider->user->phone ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div id="approveModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Approve Listing</h3>
            <form action="{{ route('admin.listings.approve', $listing) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Approval Notes (Optional)</label>
                    <textarea name="notes" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Additional notes..."></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('approveModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Approve
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Modal -->
    <div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Reject Listing</h3>
            <form action="{{ route('admin.listings.reject', $listing) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason</label>
                    <textarea name="notes" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Why is this listing being rejected?"></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('rejectModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
