@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <a href="{{ route('admin.platform-fees.show', $platformFee) }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">← Back</a>
            <h1 class="text-4xl font-bold text-gray-900">✏️ Edit Platform Fee</h1>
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
            <form action="{{ route('admin.platform-fees.update', $platformFee) }}" method="POST" class="space-y-6">
                @csrf
                @method('PATCH')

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
                            value="{{ old('commission_percentage', $platformFee->commission_percentage) }}"
                            required
                            class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <span class="absolute right-4 top-2 text-gray-600">%</span>
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $platformFee->description) }}</textarea>
                </div>

                <div class="p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <strong>Note:</strong> Only commission percentage and description can be edited. To change the effective date, create a new fee structure.
                    </p>
                </div>

                <div class="pt-6 border-t flex gap-4">
                    <a href="{{ route('admin.platform-fees.show', $platformFee) }}" class="flex-1 text-center px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium">
                        Cancel
                    </a>
                    <button type="submit" class="flex-1 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                        ✓ Update Fee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
