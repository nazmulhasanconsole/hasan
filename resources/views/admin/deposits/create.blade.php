@extends('layouts.admin')

@section('title', 'TDFX - Create Deposit')
@section('page-title', 'Create Deposit')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Create New Deposit</h3>
                    <p class="mt-1 text-sm text-gray-500">Manually create a new deposit for a user.</p>
                </div>
                <a href="{{ route('admin.deposits.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Deposits
                </a>
            </div>
        </div>
    </div>

    <!-- Create Deposit Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.deposits.store') }}" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h4>
                        
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700">Select User *</label>
                            <select name="user_id" id="user_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="">Choose a user</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }}) - Balance: ${{ number_format($user->main_wallet, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" min="0.01" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="currency" class="block text-sm font-medium text-gray-700">Currency *</label>
                            <select name="currency" id="currency" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="USD" {{ old('currency', 'USD') == 'USD' ? 'selected' : '' }}>USD</option>
                                <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR</option>
                                <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP</option>
                                <option value="BTC" {{ old('currency') == 'BTC' ? 'selected' : '' }}>BTC</option>
                                <option value="ETH" {{ old('currency') == 'ETH' ? 'selected' : '' }}>ETH</option>
                            </select>
                            @error('currency')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method *</label>
                            <select name="payment_method" id="payment_method" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="">Choose payment method</option>
                                <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>Credit Card</option>
                                <option value="paypal" {{ old('payment_method') == 'paypal' ? 'selected' : '' }}>PayPal</option>
                                <option value="stripe" {{ old('payment_method') == 'stripe' ? 'selected' : '' }}>Stripe</option>
                                <option value="crypto" {{ old('payment_method') == 'crypto' ? 'selected' : '' }}>Cryptocurrency</option>
                                <option value="manual" {{ old('payment_method') == 'manual' ? 'selected' : '' }}>Manual/Admin</option>
                            </select>
                            @error('payment_method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Additional Information</h4>
                        
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ old('status', 'completed') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="transaction_id" class="block text-sm font-medium text-gray-700">Transaction ID</label>
                            <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., TXN123456789">
                            @error('transaction_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter deposit description">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Admin Notes</label>
                            <textarea name="notes" id="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Internal notes for admin use">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Deposit Summary -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Deposit Summary</h4>
                    
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Selected User</label>
                                <p class="mt-1 text-gray-900" id="summary-user">Not selected</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Amount</label>
                                <p class="mt-1 text-gray-900" id="summary-amount">$0.00</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Payment Method</label>
                                <p class="mt-1 text-gray-900" id="summary-method">Not selected</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Balance Impact:</span>
                                <span class="text-lg font-semibold text-green-600" id="summary-impact">$0.00</span>
                            </div>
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
                                <p>Creating deposits manually will directly add funds to the user's main wallet. Ensure all details are accurate before proceeding.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.deposits.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-plus mr-2"></i>Create Deposit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('user_id');
    const amountField = document.getElementById('amount');
    const methodSelect = document.getElementById('payment_method');
    
    // Update summary when any field changes
    userSelect.addEventListener('change', updateSummary);
    amountField.addEventListener('input', updateSummary);
    methodSelect.addEventListener('change', updateSummary);
    
    function updateSummary() {
        const selectedUser = userSelect.options[userSelect.selectedIndex];
        const amount = parseFloat(amountField.value) || 0;
        const selectedMethod = methodSelect.options[methodSelect.selectedIndex];
        
        // Update user
        if (userSelect.value) {
            const userName = selectedUser.text.split(' (')[0];
            document.getElementById('summary-user').textContent = userName;
        } else {
            document.getElementById('summary-user').textContent = 'Not selected';
        }
        
        // Update amount
        document.getElementById('summary-amount').textContent = '$' + amount.toFixed(2);
        
        // Update payment method
        if (methodSelect.value) {
            const methodText = selectedMethod.text;
            document.getElementById('summary-method').textContent = methodText;
        } else {
            document.getElementById('summary-method').textContent = 'Not selected';
        }
        
        // Update balance impact
        if (userSelect.value && amount > 0) {
            document.getElementById('summary-impact').textContent = '+$' + amount.toFixed(2);
            document.getElementById('summary-impact').className = 'text-lg font-semibold text-green-600';
        } else {
            document.getElementById('summary-impact').textContent = '$0.00';
            document.getElementById('summary-impact').className = 'text-lg font-semibold text-gray-900';
        }
    }
    
    // Validate amount is positive
    amountField.addEventListener('blur', function() {
        const amount = parseFloat(this.value);
        if (amount <= 0) {
            this.setCustomValidity('Amount must be greater than zero');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Initialize summary
    updateSummary();
});
</script>
@endpush
