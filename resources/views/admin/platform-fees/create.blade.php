@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.platform-fees.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
            <h1 class="text-4xl font-bold text-gray-900">➕ Create New Platform Fee</h1>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6">
            <p class="font-semibold mb-2">Please fix the following errors:</p>
            <ul class="list-disc pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow p-8">
            <form action="{{ route('admin.platform-fees.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="commission_percentage" class="block text-sm font-medium text-gray-700 mb-2">Commission Percentage (%)</label>
                    <div class="relative">
                        <input 
                            type="number" 
                            id="commission_percentage" 
                            name="commission_percentage" 
                            step="0.01" 
                            min="0" 
                            max="100" 
                            value="{{ old('commission_percentage') }}"
                            required
                            class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="e.g., 10">
                        <span class="absolute right-4 top-2 text-gray-600">%</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-2">Enter a value between 0 and 100</p>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Brief description of this fee structure...">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="effective_from" class="block text-sm font-medium text-gray-700 mb-2">Effective From (Optional)</label>
                    <input 
                        type="date" 
                        id="effective_from" 
                        name="effective_from"
                        value="{{ old('effective_from') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-sm text-gray-600 mt-2">Leave empty to activate immediately. Or select a future date to schedule this fee in advance.</p>
                </div>

                @if($currentFee)
                    <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-gray-700">
                            <strong>Current Fee:</strong> {{ $currentFee->commission_percentage }}%
                            <br><strong>Effective from:</strong> {{ $currentFee->effective_from ? $currentFee->effective_from->format('F d, Y') : 'Now' }}
                        </p>
                        <p class="text-sm text-gray-600 mt-2">If you activate this fee now, the current fee will be deactivated.</p>
                    </div>
                @endif

                <div class="pt-6 border-t flex gap-4">
                    <a href="{{ route('admin.platform-fees.index') }}" class="flex-1 text-center px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="flex-1 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                        ✓ Create Fee
                    </button>
                </div>
            </form>
        </div>

        <!-- Info Card -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mt-8">
            <h3 class="text-lg font-bold text-blue-900 mb-4">ℹ️ Fee Structure Tips</h3>
            <ul class="space-y-2 text-sm text-blue-800">
                <li><strong>✓ Activate Immediately:</strong> Leave the "Effective From" date empty to make this fee active right away</li>
                <li><strong>✓ Schedule in Advance:</strong> Select a future date to schedule this fee to take effect at that time</li>
                <li><strong>✓ One Active Fee:</strong> Only one fee can be active at a time; creating a new active fee will deactivate others</li>
                <li><strong>✓ Audit Trail:</strong> All fees are kept in the system for historical records and audit purposes</li>
                <li><strong>✓ Example:</strong> A 10% fee on a $100 booking means the provider receives $90</li>
            </ul>
        </div>
    </div>
</div>
@endsection
