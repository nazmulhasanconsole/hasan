@extends('layouts.admin')

@section('title', 'TDFX - Edit Transaction')
@section('page-title', 'Edit Transaction')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Transaction</h3>
                    <p class="mt-1 text-sm text-gray-500">Transaction ID: {{ $transaction->id }} | Transaction ID: {{ $transaction->trx_id }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.transactions.show', $transaction) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-eye mr-2"></i>View
                    </a>
                    <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Transaction Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.transactions.update', $transaction) }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h4>
                        
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="amount" id="amount" value="{{ old('amount', $transaction->amount) }}" step="0.01" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="fee" class="block text-sm font-medium text-gray-700">Fee</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="fee" id="fee" value="{{ old('fee', $transaction->fee) }}" step="0.01" min="0" class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('fee')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ old('status', $transaction->status) == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="cancelled" {{ old('status', $transaction->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Type *</label>
                            <select name="type" id="type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="deposit" {{ old('type', $transaction->type) == 'deposit' ? 'selected' : '' }}>Deposit</option>
                                <option value="withdrawal" {{ old('type', $transaction->type) == 'withdrawal' ? 'selected' : '' }}>Withdrawal</option>
                                <option value="investment" {{ old('type', $transaction->type) == 'investment' ? 'selected' : '' }}>Investment</option>
                                <option value="investment_cancelled" {{ old('type', $transaction->type) == 'investment_cancelled' ? 'selected' : '' }}>Investment Cancelled</option>
                                <option value="admin_adjustment" {{ old('type', $transaction->type) == 'admin_adjustment' ? 'selected' : '' }}>Admin Adjustment</option>
                                <option value="profit" {{ old('type', $transaction->type) == 'profit' ? 'selected' : '' }}>Profit</option>
                                <option value="referral" {{ old('type', $transaction->type) == 'referral' ? 'selected' : '' }}>Referral</option>
                                <option value="transfer" {{ old('type', $transaction->type) == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                <option value="bonus" {{ old('type', $transaction->type) == 'bonus' ? 'selected' : '' }}>Bonus</option>
                                <option value="refund" {{ old('type', $transaction->type) == 'refund' ? 'selected' : '' }}>Refund</option>
                                <option value="fee" {{ old('type', $transaction->type) == 'fee' ? 'selected' : '' }}>Fee</option>
                                <option value="wallet_exchange" {{ old('type', $transaction->type) == 'wallet_exchange' ? 'selected' : '' }}>Wallet Exchange</option>
                                <option value="user_transfer" {{ old('type', $transaction->type) == 'user_transfer' ? 'selected' : '' }}>User Transfer</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="currency" class="block text-sm font-medium text-gray-700">Currency *</label>
                            <select name="currency" id="currency" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="USD" {{ old('currency', $transaction->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                                <option value="EUR" {{ old('currency', $transaction->currency) == 'EUR' ? 'selected' : '' }}>EUR</option>
                                <option value="GBP" {{ old('currency', $transaction->currency) == 'GBP' ? 'selected' : '' }}>GBP</option>
                                <option value="BTC" {{ old('currency', $transaction->currency) == 'BTC' ? 'selected' : '' }}>BTC</option>
                                <option value="ETH" {{ old('currency', $transaction->currency) == 'ETH' ? 'selected' : '' }}>ETH</option>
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
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter transaction description">{{ old('description', $transaction->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="gateway" class="block text-sm font-medium text-gray-700">Payment Gateway</label>
                            <input type="text" name="gateway" id="gateway" value="{{ old('gateway', $transaction->gateway) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., Stripe, PayPal">
                            @error('gateway')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wallet_type" class="block text-sm font-medium text-gray-700">Wallet Type</label>
                            <select name="wallet_type" id="wallet_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="main" {{ old('wallet_type', $transaction->wallet_type) == 'main' ? 'selected' : '' }}>Main Wallet</option>
                                <option value="profit" {{ old('wallet_type', $transaction->wallet_type) == 'profit' ? 'selected' : '' }}>Profit Wallet</option>
                                <option value="referral" {{ old('wallet_type', $transaction->wallet_type) == 'referral' ? 'selected' : '' }}>Referral Wallet</option>
                            </select>
                            @error('wallet_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reference_type" class="block text-sm font-medium text-gray-700">Reference Type</label>
                            <input type="text" name="reference_type" id="reference_type" value="{{ old('reference_type', $transaction->reference_type) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., Investment, Deposit">
                            @error('reference_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reference_id" class="block text-sm font-medium text-gray-700">Reference ID</label>
                            <input type="number" name="reference_id" id="reference_id" value="{{ old('reference_id', $transaction->reference_id) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., 123">
                            @error('reference_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Balance Information -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Balance Information</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="balance_before" class="block text-sm font-medium text-gray-700">Balance Before</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="balance_before" id="balance_before" value="{{ old('balance_before', $transaction->balance_before) }}" step="0.01" class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('balance_before')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="balance_after" class="block text-sm font-medium text-gray-700">Balance After</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="balance_after" id="balance_after" value="{{ old('balance_after', $transaction->balance_after) }}" step="0.01" class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('balance_after')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Transaction Details -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Transaction Details</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Transaction ID</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono">{{ $transaction->trx_id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">User</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->user->name }} ({{ $transaction->user->email }})</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->created_at->format('M d, Y H:i:s') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Updated Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->updated_at->format('M d, Y H:i:s') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Net Amount</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($transaction->net_amount, 2) }}</p>
                        </div>

                        @if($transaction->processed_at)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Processed At</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->processed_at->format('M d, Y H:i:s') }}</p>
                        </div>
                        @endif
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
                                <p>Editing transaction details may affect system integrity. Ensure all balance calculations are accurate before saving changes.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.transactions.show', $transaction) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-save mr-2"></i>Update Transaction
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
    const amountField = document.getElementById('amount');
    const feeField = document.getElementById('fee');
    
    // Auto-calculate net amount when amount or fee changes
    function updateNetAmount() {
        const amount = parseFloat(amountField.value) || 0;
        const fee = parseFloat(feeField.value) || 0;
        const netAmount = amount - fee;
        
        // You could display this somewhere if needed
        console.log('Net Amount:', netAmount);
    }
    
    amountField.addEventListener('input', updateNetAmount);
    feeField.addEventListener('input', updateNetAmount);
    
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
});
</script>
@endpush
