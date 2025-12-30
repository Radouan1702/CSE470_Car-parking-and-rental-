@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
            <h1 class="text-4xl font-bold text-gray-900">👤 User Details</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- User Info Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-8">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-gray-600">{{ $user->email }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold 
                        {{ $user->role?->name === 'admin' ? 'bg-red-100 text-red-800' : ($user->role?->name === 'provider' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800') }}">
                        {{ ucfirst($user->role?->name ?? 'N/A') }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $user->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="text-lg font-semibold">
                            <span class="px-3 py-1 rounded-full text-sm font-semibold 
                                {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Verified</p>
                        <p class="text-lg font-semibold">
                            {{ $user->is_verified ? '✓ Yes' : '✗ No' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Suspended</p>
                        <p class="text-lg font-semibold">
                            {{ $user->is_suspended ? '🚫 Yes' : '✓ No' }}
                        </p>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="text-sm text-gray-600 mb-2">Address</p>
                    <p class="text-gray-900">{{ $user->address ?? 'Not provided' }}</p>
                </div>

                @if($user->verification_notes)
                    <div class="mb-8 p-4 bg-blue-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Verification Notes</p>
                        <p class="text-gray-900">{{ $user->verification_notes }}</p>
                    </div>
                @endif

                @if($user->suspension_reason && $user->is_suspended)
                    <div class="mb-8 p-4 bg-red-50 rounded-lg">
                        <p class="text-sm text-gray-600 mb-2">Suspension Reason</p>
                        <p class="text-gray-900">{{ $user->suspension_reason }}</p>
                    </div>
                @endif

                <div class="mb-8">
                    <p class="text-sm text-gray-600 mb-2">Joined</p>
                    <p class="text-gray-900">{{ $user->created_at->format('F d, Y \a\t H:i') }}</p>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-8 mt-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">⚙️ Actions</h3>

                <div class="space-y-4">
                    @if(!$user->is_verified && !$user->isAdmin())
                        <button type="button" onclick="document.getElementById('verifyModal').classList.remove('hidden')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            ✓ Verify User
                        </button>
                    @endif

                    @if(!$user->is_suspended && !$user->isAdmin())
                        <button type="button" onclick="document.getElementById('suspendModal').classList.remove('hidden')" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                            🚫 Suspend User
                        </button>
                    @endif

                    @if($user->is_suspended && !$user->isAdmin())
                        <form action="{{ route('admin.users.unsuspend', $user) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition" onclick="return confirm('Unsuspend this user?')">
                                ↩️ Unsuspend User
                            </button>
                        </form>
                    @endif

                    @if(!$user->isAdmin())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition" onclick="return confirm('Delete this user? This cannot be undone.')">
                                🗑️ Delete User
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div>
            <!-- Statistics -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📊 Statistics</h3>
                <div class="space-y-3">
                    @if($user->isProvider() && $user->provider)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Provider Status:</span>
                            <span class="px-2 py-1 rounded text-xs font-semibold 
                                {{ $user->provider->isApproved() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ ucfirst($user->provider->verification_status) }}
                            </span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Disputes:</span>
                        <span class="font-semibold text-gray-900">{{ $user->disputes->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Parking Requests:</span>
                        <span class="font-semibold text-gray-900">{{ $user->parkingRequests->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Disputes -->
            @if($user->disputes->count() > 0)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">⚖️ Recent Disputes</h3>
                    <div class="space-y-3">
                        @foreach($user->disputes->take(5) as $dispute)
                            <div class="flex items-start justify-between p-3 bg-gray-50 rounded">
                                <div class="flex-1">
                                    <p class="font-semibold text-sm text-gray-900">{{ Str::limit($dispute->title, 20) }}</p>
                                    <p class="text-xs text-gray-600">{{ ucfirst($dispute->status) }}</p>
                                </div>
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $dispute->status === 'open' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ Str::upper(substr($dispute->status, 0, 1)) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Verify Modal -->
    <div id="verifyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Verify User</h3>
            <form action="{{ route('admin.users.verify', $user) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Verification notes..."></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('verifyModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Verify
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Suspend Modal -->
    <div id="suspendModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Suspend User</h3>
            <form action="{{ route('admin.users.suspend', $user) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Suspension Reason</label>
                    <textarea name="reason" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Why is this user being suspended?"></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('suspendModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Suspend
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
