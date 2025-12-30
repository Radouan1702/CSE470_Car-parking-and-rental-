@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.platform-fees.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
            <h1 class="text-4xl font-bold text-gray-900">⚙️ Platform Fee Details</h1>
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
        <!-- Fee Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-8 mb-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-gray-600 mb-2">Commission Percentage</p>
                        <h2 class="text-5xl font-bold text-gray-900">{{ $platformFee->commission_percentage }}%</h2>
                    </div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold 
                        {{ $platformFee->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $platformFee->is_active ? '✓ Active' : '✗ Inactive' }}
                    </span>
                </div>

                <div class="border-t pt-6">
                    <div class="mb-6">
                        <p class="text-sm text-gray-600 mb-2">Description</p>
                        <p class="text-gray-900">{{ $platformFee->description ?? 'Platform commission for all transactions' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600 mb-2">Effective From</p>
                            <p class="text-gray-900 font-semibold">
                                {{ $platformFee->effective_from ? $platformFee->effective_from->format('F d, Y H:i') : 'Immediately' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 mb-2">Effective Until</p>
                            <p class="text-gray-900 font-semibold">
                                {{ $platformFee->effective_until ? $platformFee->effective_until->format('F d, Y') : 'No end date' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t">
                        <p class="text-sm text-gray-600 mb-2">Created By</p>
                        <p class="text-gray-900">{{ $platformFee->createdByAdmin?->name ?? 'System' }} <span class="text-gray-500">on {{ $platformFee->created_at->format('F d, Y') }}</span></p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">⚙️ Actions</h3>

                <div class="space-y-4">
                    @if(!$platformFee->is_active)
                        <form action="{{ route('admin.platform-fees.activate', $platformFee) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition" onclick="return confirm('Activate this fee immediately?')">
                                ✓ Activate Immediately
                            </button>
                        </form>
                    @else
                        <div class="w-full bg-gray-300 text-white px-4 py-2 rounded-lg cursor-not-allowed text-center">
                            Currently Active
                        </div>
                    @endif

                    <a href="{{ route('admin.platform-fees.edit', $platformFee) }}" class="w-full block text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        ✏️ Edit Fee
                    </a>

                    @if(!$platformFee->is_active)
                        <form action="{{ route('admin.platform-fees.destroy', $platformFee) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition" onclick="return confirm('Delete this fee?')">
                                🗑️ Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Card -->
        <div>
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-bold text-blue-900 mb-4">ℹ️ How Platform Fees Work</h3>
                <ul class="space-y-2 text-sm text-blue-800">
                    <li>✓ This percentage is deducted from each transaction</li>
                    <li>✓ Applied to all parking bookings and rentals</li>
                    <li>✓ Only one active fee at a time</li>
                    <li>✓ Future fees can be scheduled in advance</li>
                    <li>✓ Historical records are kept for audit purposes</li>
                </ul>
            </div>

            <!-- Example Calculation -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">💡 Example</h3>
                <p class="text-sm text-gray-600 mb-4">If a booking costs $100:</p>
                <div class="bg-gray-50 p-4 rounded-lg space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Booking Total:</span>
                        <span class="font-semibold">$100.00</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between text-red-600">
                        <span>Platform Fee ({{ $platformFee->commission_percentage }}%):</span>
                        <span class="font-semibold">-${{ number_format(100 * ($platformFee->commission_percentage / 100), 2) }}</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between text-green-600 font-bold">
                        <span>Provider Receives:</span>
                        <span>${{ number_format(100 * (1 - $platformFee->commission_percentage / 100), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
