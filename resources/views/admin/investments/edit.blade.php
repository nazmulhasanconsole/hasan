@extends('layouts.admin')

@section('title', 'TDFX - Edit Investment')
@section('page-title', 'Edit Investment')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Investment</h3>
                    <p class="mt-1 text-sm text-gray-500">Investment ID: {{ $investment->id }} | Transaction ID: {{ $investment->trx_id }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.investments.show', $investment) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-eye mr-2"></i>View
                    </a>
                    <a href="{{ route('admin.investments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Investment Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.investments.update', $investment) }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h4>
                        
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Investment Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="amount" id="amount" value="{{ old('amount', $investment->amount) }}" step="0.01" min="1" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="active" {{ old('status', $investment->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="paused" {{ old('status', $investment->status) == 'paused' ? 'selected' : '' }}>Paused</option>
                                <option value="completed" {{ old('status', $investment->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ old('status', $investment->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                            <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter any notes about this investment">{{ old('notes', $investment->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Investment Details -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Investment Details</h4>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Transaction ID</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono">{{ $investment->trx_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">User</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->user->name }} ({{ $investment->user->email }})</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Schema</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->schema->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Started Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->started_at ? $investment->started_at->format('M d, Y H:i') : 'N/A' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Current Profit Earned</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($investment->profit_earned, 2) }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Profit</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($investment->total_profit, 2) }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Profit Count</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->profit_count }}</p>
                        </div>
                    </div>
                </div>

                <!-- Warning Message -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Important Notice</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <p>Changing the investment amount will automatically adjust the user's wallet balance. This action will be logged in the transaction history.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.investments.show', $investment) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-save mr-2"></i>Update Investment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Add any client-side validation or enhancement here
document.addEventListener('DOMContentLoaded', function() {
    // Validate amount is positive
    const amountField = document.getElementById('amount');
    amountField.addEventListener('blur', function() {
        const amount = parseFloat(this.value);
        if (amount <= 0) {
            this.setCustomValidity('Amount must be greater than 0');
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush
