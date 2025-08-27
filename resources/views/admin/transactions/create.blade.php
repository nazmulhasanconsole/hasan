@extends('layouts.admin')

@section('title', 'TDFX - Create Transaction')
@section('page-title', 'Create Transaction')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Create New Transaction</h3>
                    <p class="mt-1 text-sm text-gray-500">Manually create a new transaction for a user.</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Transactions
                </a>
            </div>
        </div>
    </div>

    <!-- Create Transaction Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.transactions.store') }}" class="space-y-6">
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
                            <label for="type" class="block text-sm font-medium text-gray-700">Transaction Type *</label>
                            <select name="type" id="type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="">Choose transaction type</option>
                                <option value="deposit" {{ old('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                                <option value="withdrawal" {{ old('type') == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                                <option value="investment" {{ old('type') == 'investment' ? 'selected' : '' }}>Investment</option>
                                <option value="investment_cancelled" {{ old('type') == 'investment_cancelled' ? 'selected' : '' }}>Investment Cancelled</option>
                                <option value="admin_adjustment" {{ old('type') == 'admin_adjustment' ? 'selected' : '' }}>Admin Adjustment</option>
                                <option value="profit" {{ old('type') == 'profit' ? 'selected' : '' }}>Profit</option>
                                <option value="referral" {{ old('type') == 'referral' ? 'selected' : '' }}>Referral</option>
                                <option value="transfer" {{ old('type') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                <option value="bonus" {{ old('type') == 'bonus' ? 'selected' : '' }}>Bonus</option>
                                <option value="refund" {{ old('type') == 'refund' ? 'selected' : '' }}>Refund</option>
                                <option value="fee" {{ old('type') == 'fee' ? 'selected' : '' }}>Fee</option>
                                <option value="wallet_exchange" {{ old('type') == 'wallet_exchange' ? 'selected' : '' }}>Wallet Exchange</option>
                                <option value="user_transfer" {{ old('type') == 'user_transfer' ? 'selected' : '' }}>User Transfer</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Use negative values for debits (e.g., -100 for withdrawals)</p>
                        </div>

                        <div>
                            <label for="fee" class="block text-sm font-medium text-gray-700">Fee</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="fee" id="fee" value="{{ old('fee', 0) }}" step="0.01" min="0" class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('fee')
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
                            <label for="wallet_type" class="block text-sm font-medium text-gray-700">Wallet Type *</label>
                            <select name="wallet_type" id="wallet_type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="main" {{ old('wallet_type', 'main') == 'main' ? 'selected' : '' }}>Main Wallet</option>
                                <option value="profit" {{ old('wallet_type') == 'profit' ? 'selected' : '' }}>Profit Wallet</option>
                                <option value="referral" {{ old('wallet_type') == 'referral' ? 'selected' : '' }}>Referral Wallet</option>
                            </select>
                            @error('wallet_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                            <textarea name="description" id="description" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter transaction description">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="gateway" class="block text-sm font-medium text-gray-700">Payment Gateway</label>
                            <input type="text" name="gateway" id="gateway" value="{{ old('gateway') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., Stripe, PayPal, Manual">
                            @error('gateway')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Reference Information -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Reference Information (Optional)</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="reference_type" class="block text-sm font-medium text-gray-700">Reference Type</label>
                            <input type="text" name="reference_type" id="reference_type" value="{{ old('reference_type') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., Investment, Deposit, Withdrawal">
                            @error('reference_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reference_id" class="block text-sm font-medium text-gray-700">Reference ID</label>
                            <input type="number" name="reference_id" id="reference_id" value="{{ old('reference_id') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., 123">
                            @error('reference_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Transaction Summary -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Transaction Summary</h4>
                    
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Selected User</label>
                                <p class="mt-1 text-gray-900" id="summary-user">Not selected</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Transaction Type</label>
                                <p class="mt-1 text-gray-900" id="summary-type">Not selected</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Amount</label>
                                <p class="mt-1 text-gray-900" id="summary-amount">$0.00</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Fee</label>
                                    <p class="mt-1 text-gray-900" id="summary-fee">$0.00</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Net Amount</label>
                                    <p class="mt-1 text-lg font-semibold text-gray-900" id="summary-net">$0.00</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Balance Impact:</span>
                                <span class="text-lg font-semibold text-gray-900" id="summary-impact">$0.00</span>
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
                                <p>Creating transactions manually will directly affect user wallet balances. Ensure all details are accurate before proceeding.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-plus mr-2"></i>Create Transaction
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
    const typeSelect = document.getElementById('type');
    const amountField = document.getElementById('amount');
    const feeField = document.getElementById('fee');
    
    // Update summary when any field changes
    userSelect.addEventListener('change', updateSummary);
    typeSelect.addEventListener('change', updateSummary);
    amountField.addEventListener('input', updateSummary);
    feeField.addEventListener('input', updateSummary);
    
    function updateSummary() {
        const selectedUser = userSelect.options[userSelect.selectedIndex];
        const selectedType = typeSelect.options[typeSelect.selectedIndex];
        const amount = parseFloat(amountField.value) || 0;
        const fee = parseFloat(feeField.value) || 0;
        const netAmount = amount - fee;
        
        // Update user
        if (userSelect.value) {
            const userName = selectedUser.text.split(' (')[0];
            document.getElementById('summary-user').textContent = userName;
        } else {
            document.getElementById('summary-user').textContent = 'Not selected';
        }
        
        // Update type
        if (typeSelect.value) {
            const typeText = selectedType.text;
            document.getElementById('summary-type').textContent = typeText;
        } else {
            document.getElementById('summary-type').textContent = 'Not selected';
        }
        
        // Update amounts
        document.getElementById('summary-amount').textContent = '$' + amount.toFixed(2);
        document.getElementById('summary-fee').textContent = '$' + fee.toFixed(2);
        document.getElementById('summary-net').textContent = '$' + netAmount.toFixed(2);
        
        // Update balance impact
        if (userSelect.value && amount !== 0) {
            const impactText = amount > 0 ? '+' + amount.toFixed(2) : amount.toFixed(2);
            const impactElement = document.getElementById('summary-impact');
            impactElement.textContent = '$' + impactText;
            
            // Color code based on impact
            if (amount > 0) {
                impactElement.className = 'text-lg font-semibold text-green-600';
            } else {
                impactElement.className = 'text-lg font-semibold text-red-600';
            }
        } else {
            document.getElementById('summary-impact').textContent = '$0.00';
            document.getElementById('summary-impact').className = 'text-lg font-semibold text-gray-900';
        }
    }
    
    // Validate amount is not zero
    amountField.addEventListener('blur', function() {
        const amount = parseFloat(this.value);
        if (amount === 0) {
            this.setCustomValidity('Amount cannot be zero');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Validate fee is not negative
    feeField.addEventListener('blur', function() {
        const fee = parseFloat(this.value);
        if (fee < 0) {
            this.setCustomValidity('Fee cannot be negative');
        } else {
            this.setCustomValidity('');
        }
    });
    
    // Initialize summary
    updateSummary();
});
</script>
@endpush
