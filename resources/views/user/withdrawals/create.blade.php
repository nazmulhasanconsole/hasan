@extends('layouts.user')

@section('title', 'TDFX - New Withdrawal')
@section('page-title', 'New Withdrawal')

@section('content')
<div class="space-y-6">
    <!-- Withdrawal Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Create New Withdrawal</h3>
                <a href="{{ route('user.withdrawals.index') }}" class="inline-flex items-center text-sm text-tdfx-green-600 hover:text-tdfx-green-700"><i class="fas fa-history mr-2"></i>Withdrawal History</a>
            </div>
            
            <form action="{{ route('user.withdrawals.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Amount and Currency -->
                    <div class="space-y-4">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Withdrawal Amount</label>
                            <div class="mt-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                                <input type="number" name="amount" id="amount" step="0.01" required min="10" class="block w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00" value="{{ old('amount') }}">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Minimum withdrawal: $10.00</p>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="currency" class="block text-sm font-medium text-gray-700">Currency</label>
                            <select name="currency" id="currency" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                                <option value="">Select Currency</option>
                                <option value="USD" {{ old('currency') == 'USD' ? 'selected' : '' }}>USD - US Dollar</option>
                                <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>EUR - Euro</option>
                                <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>GBP - British Pound</option>
                                <option value="BTC" {{ old('currency') == 'BTC' ? 'selected' : '' }}>BTC - Bitcoin</option>
                                <option value="ETH" {{ old('currency') == 'ETH' ? 'selected' : '' }}>ETH - Ethereum</option>
                            </select>
                            @error('currency')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Payment Method and Gateway -->
                    <div class="space-y-4">
                        <div>
                            <label for="payment_method" class="block text-sm font-medium text-gray-700">Payment Method</label>
                            <input id="payment_method" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm bg-gray-100 text-gray-700 sm:text-sm" value="Auto-selected by Gateway" readonly>
                            <p class="mt-1 text-xs text-gray-500">Choose a Gateway to auto-select the payment method.</p>
                        </div>

                        <div>
                            <label for="payment_gateway_id" class="block text-sm font-medium text-gray-700">Payment Gateway</label>
                            <select name="payment_gateway_id" id="payment_gateway_id" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                                <option value="">Select Gateway</option>
                                @foreach($paymentGateways as $gateway)
                                    <option value="{{ $gateway->id }}" data-code="{{ $gateway->code }}" data-currencies='@json($gateway->supported_currencies)' data-config='@json($gateway->config)' data-fee_percentage="{{ $gateway->fee_percentage }}" data-fee_fixed="{{ $gateway->fee_fixed }}" {{ old('payment_gateway_id') == $gateway->id ? 'selected' : '' }}>
                                        {{ $gateway->name }} ({{ implode(', ', (array) $gateway->supported_currencies) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('payment_gateway_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Wallet Selection -->
                <div class="mt-6">
                    <label for="from_wallet" class="block text-sm font-medium text-gray-700">From Wallet</label>
                    <select name="from_wallet" id="from_wallet" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                        <option value="">Select Wallet</option>
                        <option value="main" {{ old('from_wallet') == 'main' ? 'selected' : '' }}>
                            Main Wallet - ${{ number_format($mainWallet, 2) }}
                        </option>
                        <option value="profit" {{ old('from_wallet') == 'profit' ? 'selected' : '' }}>
                            Profit Wallet - ${{ number_format($profitWallet, 2) }}
                        </option>
                        <option value="referral" {{ old('from_wallet') == 'referral' ? 'selected' : '' }}>
                            Referral Wallet - ${{ number_format($referralWallet, 2) }}
                        </option>
                    </select>
                    @error('from_wallet')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Additional Information -->
                <div class="mt-6 space-y-4">
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700">Reference/Transaction ID (Optional)</label>
                        <input type="text" name="reference" id="reference" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter reference number or transaction ID" value="{{ old('reference') }}">
                        <p class="mt-1 text-xs text-gray-500">If you have a reference number from your payment, please include it here.</p>
                        @error('reference')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-gray-700">Additional Notes (Optional)</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Any additional information about your withdrawal">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Withdrawal Instructions -->
                <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2 bg-gray-50 rounded-lg p-4">
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Withdrawal Instructions</h4>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>• Withdrawals are processed within 1-48 hours.</p>
                            <p>• Ensure your payment details are correct.</p>
                            <p>• You will receive an email confirmation once processed.</p>
                            <p>• Processing times may vary by payment method.</p>
                        </div>
                    </div>
                    <div class="bg-white border rounded-lg p-4">
                        <h5 class="text-sm font-medium text-gray-900 mb-2">Gateway Details</h5>
                        <div id="gatewayDetails" class="text-sm text-gray-700 space-y-2">
                            <p>Select a gateway to see payment information.</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                        <i class="fas fa-arrow-up mr-2"></i>Create Withdrawal Request
                    </button>
                    
                    <a href="{{ route('user.withdrawals.index') }}" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Recent Withdrawals -->
    @if(isset($recentWithdrawals) && $recentWithdrawals->count() > 0)
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Withdrawals</h3>
            <div class="space-y-3">
                @foreach($recentWithdrawals as $withdrawal)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center">
                            <i class="fas fa-arrow-up text-red-600 text-sm"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900">${{ number_format($withdrawal->amount, 2) }} {{ $withdrawal->currency }}</div>
                            <div class="text-sm text-gray-500">{{ $withdrawal->created_at->format('M d, Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                            @if($withdrawal->status === 'completed') bg-green-100 text-green-800
                            @elseif($withdrawal->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($withdrawal->status === 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ ucfirst($withdrawal->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('user.withdrawals.index') }}" class="text-sm text-tdfx-green-600 hover:text-tdfx-green-700">
                    View All Withdrawals →
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
const gatewaySelect = document.getElementById('payment_gateway_id');
const methodDisplay = document.getElementById('payment_method');
const gatewayDetails = document.getElementById('gatewayDetails');
const currencySelect = document.getElementById('currency');

function updateGatewayDetails() {
    const selected = gatewaySelect.options[gatewaySelect.selectedIndex];
    if (!selected || !selected.dataset.code) {
        methodDisplay.value = 'Auto-selected by Gateway';
        gatewayDetails.innerHTML = '<p>Select a gateway to see payment information.</p>';
        return;
    }

    const code = selected.dataset.code;
    const currencies = JSON.parse(selected.dataset.currencies || '[]');
    const config = JSON.parse(selected.dataset.config || '{}');
    const feePct = parseFloat(selected.dataset.fee_percentage || '0');
    const feeFixed = parseFloat(selected.dataset.fee_fixed || '0');

    methodDisplay.value = code;

    // Restrict currency options
    if (currencies.length > 0) {
        for (const opt of Array.from(currencySelect.options)) {
            if (!opt.value) continue;
            opt.disabled = !currencies.includes(opt.value);
        }
        if (!currencies.includes(currencySelect.value)) {
            currencySelect.value = currencies[0] || '';
        }
    }

    let configHtml = '';
    if (config && Object.keys(config).length > 0) {
        if (config.bank_name || config.account_name || config.account_number) {
            configHtml += `<div><div class="text-gray-500">Bank</div><div class="font-medium text-gray-900">${config.bank_name || ''} ${config.account_name ? ' · ' + config.account_name : ''} ${config.account_number ? ' · ' + config.account_number : ''}</div></div>`;
        }
        if (config.wallet_address) {
            configHtml += `<div><div class="text-gray-500">Wallet</div><div class="font-medium break-all text-gray-900">${config.wallet_address}</div></div>`;
        }
        if (config.instructions) {
            configHtml += `<div><div class="text-gray-500">Instructions</div><div class="text-gray-900">${config.instructions}</div></div>`;
        }
    }

    const feeParts = [];
    if (feePct > 0) feeParts.push(`${feePct}%`);
    if (feeFixed > 0) feeParts.push(`+ ${feeFixed}`);

    gatewayDetails.innerHTML = `
        <div class="space-y-2">
            <div><div class="text-gray-500">Method</div><div class="font-medium text-gray-900">${code}</div></div>
            <div><div class="text-gray-500">Supported Currencies</div><div class="font-medium text-gray-900">${currencies.join(', ') || 'N/A'}</div></div>
            <div><div class="text-gray-500">Fees</div><div class="font-medium text-gray-900">${feeParts.join(' ') || '0'}</div></div>
            ${configHtml || ''}
        </div>
    `;
}

gatewaySelect.addEventListener('change', updateGatewayDetails);
document.addEventListener('DOMContentLoaded', updateGatewayDetails);

// Validate amount
document.getElementById('amount').addEventListener('input', function() {
    const amount = parseFloat(this.value);
    const minAmount = 10;
    if (amount < minAmount) {
        this.setCustomValidity(`Minimum withdrawal amount is $${minAmount}`);
    } else {
        this.setCustomValidity('');
    }
});

// Update amount validation based on selected wallet
document.getElementById('from_wallet').addEventListener('change', function() {
    const wallet = this.value;
    const amountInput = document.getElementById('amount');
    let maxAmount = 0;
    if (wallet === 'main') {
        maxAmount = {{ $mainWallet ?? 0 }};
    } else if (wallet === 'profit') {
        maxAmount = {{ $profitWallet ?? 0 }};
    } else if (wallet === 'referral') {
        maxAmount = {{ $referralWallet ?? 0 }};
    }
    if (maxAmount > 0) {
        amountInput.max = maxAmount;
        amountInput.setCustomValidity('');
    }
});
</script>
@endpush
@endsection
