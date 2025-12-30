@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900">⚙️ Platform Fee Management</h1>
        <a href="{{ route('admin.platform-fees.create') }}" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">+ New Fee Structure</a>
    </div>

    <!-- Current Fee Alert -->
    @if($currentFee)
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-6 rounded-lg mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-bold text-lg">Current Commission: {{ $currentPercentage }}%</p>
                    <p class="text-sm">Effective from {{ $currentFee->effective_from ? $currentFee->effective_from->format('M d, Y') : 'Now' }}</p>
                </div>
                <a href="{{ route('admin.platform-fees.show', $currentFee) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">View Details</a>
            </div>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form action="{{ route('admin.platform-fees.index') }}" method="GET" class="flex gap-4 flex-wrap">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition self-end">
                🔍 Search
            </button>
        </form>
    </div>

    <!-- Platform Fees Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Commission %</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Effective From</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Created By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($platformFees as $fee)
                    <tr class="hover:bg-gray-50 transition {{ $fee->is_active ? 'bg-green-50' : '' }}">
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">
                            <span class="text-2xl">{{ $fee->commission_percentage }}%</span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <p class="text-gray-900">{{ $fee->description ?? 'Platform commission' }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $fee->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $fee->is_active ? '✓ Active' : '✗ Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $fee->effective_from ? $fee->effective_from->format('M d, Y') : 'Now' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $fee->createdByAdmin?->name ?? 'System' }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <a href="{{ route('admin.platform-fees.show', $fee) }}" class="text-blue-600 hover:text-blue-800 font-semibold">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">No platform fees found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $platformFees->links() }}
    </div>
</div>
@endsection
