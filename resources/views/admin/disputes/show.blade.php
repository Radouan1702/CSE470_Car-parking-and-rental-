@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.disputes.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
            <h1 class="text-4xl font-bold text-gray-900">⚖️ Dispute Details</h1>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Dispute Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-8 mb-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $dispute->title }}</h2>
                        <p class="text-gray-600">Category: {{ ucfirst($dispute->category) }}</p>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold 
                        {{ $dispute->status === 'open' ? 'bg-red-100 text-red-800' : 
                           ($dispute->status === 'under_review' ? 'bg-yellow-100 text-yellow-800' : 
                           ($dispute->status === 'resolved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) }}">
                        {{ ucfirst($dispute->status) }}
                    </span>
                </div>

                <div class="mb-6">
                    <p class="text-sm text-gray-600 mb-2">Description</p>
                    <p class="text-gray-900">{{ $dispute->description }}</p>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-sm text-gray-600">Amount Claimed</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $dispute->amount_claimed ? '$' . number_format($dispute->amount_claimed, 2) : 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Resolution Type</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $dispute->resolution_type ? ucfirst($dispute->resolution_type) : 'Pending' }}</p>
                    </div>
                </div>

                @if($dispute->resolution_amount)
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <div>
                            <p class="text-sm text-gray-600">Resolution Amount</p>
                            <p class="text-lg font-semibold text-green-600">${{ number_format($dispute->resolution_amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Resolved By</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $dispute->resolvedByAdmin?->name ?? 'N/A' }}</p>
                        </div>
                    </div>
                @endif

                @if($dispute->admin_notes)
                    <div class="p-4 bg-blue-50 rounded-lg mb-6">
                        <p class="text-sm text-gray-600 mb-2">Admin Notes</p>
                        <p class="text-gray-900">{{ $dispute->admin_notes }}</p>
                    </div>
                @endif

                <div>
                    <p class="text-sm text-gray-600 mb-2">Created</p>
                    <p class="text-gray-900">{{ $dispute->created_at->format('F d, Y \a\t H:i') }}</p>
                </div>

                @if($dispute->resolved_at)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600 mb-2">Resolved</p>
                        <p class="text-gray-900">{{ $dispute->resolved_at->format('F d, Y \a\t H:i') }}</p>
                    </div>
                @endif
            </div>

            <!-- Resolution Actions -->
            @if($dispute->status !== 'closed' && $dispute->status !== 'resolved')
                <div class="bg-white rounded-lg shadow p-8 mb-8">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">⚙️ Actions</h3>

                    <div class="space-y-4">
                        @if($dispute->status === 'open')
                            <button type="button" onclick="document.getElementById('reviewModal').classList.remove('hidden')" class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                                🔍 Mark Under Review
                            </button>
                        @endif

                        <button type="button" onclick="document.getElementById('refundModal').classList.remove('hidden')" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            💰 Resolve with Refund
                        </button>

                        <button type="button" onclick="document.getElementById('compensationModal').classList.remove('hidden')" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            🎁 Resolve with Compensation
                        </button>

                        <button type="button" onclick="document.getElementById('noActionModal').classList.remove('hidden')" class="w-full bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                            ❌ Resolve with No Action
                        </button>
                    </div>
                </div>
            @endif

            @if($dispute->status !== 'closed')
                <div class="bg-white rounded-lg shadow p-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Close Dispute</h3>
                    <form action="{{ route('admin.disputes.close', $dispute) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-gray-700 text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition" onclick="return confirm('Close this dispute?')">
                            🔒 Close Dispute
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Right Sidebar -->
        <div>
            <!-- User Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">👤 Complainant</h3>
                <div>
                    <p class="font-semibold text-gray-900">{{ $dispute->user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $dispute->user->email }}</p>
                    <p class="text-sm text-gray-600">{{ $dispute->user->phone ?? 'No phone' }}</p>
                </div>
            </div>

            <!-- Provider Info -->
            @if($dispute->provider)
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">🏢 Provider</h3>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $dispute->provider->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $dispute->provider->user->email }}</p>
                        <p class="text-sm text-gray-600">{{ $dispute->provider->user->phone ?? 'No phone' }}</p>
                    </div>
                </div>
            @endif

            <!-- Status Timeline -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">📅 Timeline</h3>
                <div class="space-y-3">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-6 w-6 rounded-full bg-blue-100">
                                <svg class="h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-semibold text-gray-900">Created</p>
                            <p class="text-sm text-gray-600">{{ $dispute->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($dispute->resolved_at)
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="flex items-center justify-center h-6 w-6 rounded-full bg-green-100">
                                    <svg class="h-4 w-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-semibold text-gray-900">Resolved</p>
                                <p class="text-sm text-gray-600">{{ $dispute->resolved_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->

    <!-- Mark Under Review Modal -->
    <div id="reviewModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Mark Under Review</h3>
            <form action="{{ route('admin.disputes.mark-review', $dispute) }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700 transition">
                    Confirm
                </button>
                <button type="button" onclick="document.getElementById('reviewModal').classList.add('hidden')" class="w-full mt-2 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                    Cancel
                </button>
            </form>
        </div>
    </div>

    <!-- Refund Modal -->
    <div id="refundModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Resolve with Refund</h3>
            <form action="{{ route('admin.disputes.resolve-refund', $dispute) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                    <input type="number" name="amount" step="0.01" value="{{ $dispute->amount_claimed }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('refundModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Resolve
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Compensation Modal -->
    <div id="compensationModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Resolve with Compensation</h3>
            <form action="{{ route('admin.disputes.resolve-compensation', $dispute) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Compensation Amount</label>
                    <input type="number" name="amount" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter amount">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('compensationModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Resolve
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- No Action Modal -->
    <div id="noActionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Resolve with No Action</h3>
            <form action="{{ route('admin.disputes.resolve-no-action', $dispute) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                    <textarea name="notes" rows="4" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Explain why no action is being taken..."></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="document.getElementById('noActionModal').classList.add('hidden')" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit" class="flex-1 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                        Resolve
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
