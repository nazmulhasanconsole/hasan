@extends('layouts.user')

@section('title', 'TDFX - My Wallet')
@section('page-title', 'My Wallet')

@section('content')
<div class="space-y-6">
    <!-- Wallet Balances -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-wallet text-3xl text-blue-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Main Wallet</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($mainWallet, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-chart-line text-3xl text-tdfx-green-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Profit Wallet</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($profitWallet, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-3xl text-purple-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Referral Wallet</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($referralWallet, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-calculator text-3xl text-tdfx-green-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Balance</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($totalBalance, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wallet Operations -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Wallet Exchange -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Exchange Between Wallets</h3>
                <form action="{{ route('user.wallet.exchange') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="from_wallet" class="block text-sm font-medium text-gray-700">From Wallet</label>
                            <select name="from_wallet" id="from_wallet" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                                <option value="">Select Wallet</option>
                                <option value="main">Main Wallet (${{ number_format($mainWallet, 2) }})</option>
                                <option value="profit">Profit Wallet (${{ number_format($profitWallet, 2) }})</option>
                                <option value="referral">Referral Wallet (${{ number_format($referralWallet, 2) }})</option>
                            </select>
                        </div>

                        <div>
                            <label for="to_wallet" class="block text-sm font-medium text-gray-700">To Wallet</label>
                            <select name="to_wallet" id="to_wallet" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                                <option value="">Select Wallet</option>
                                <option value="main">Main Wallet (${{ number_format($mainWallet, 2) }})</option>
                                <option value="profit">Profit Wallet (${{ number_format($profitWallet, 2) }})</option>
                                <option value="referral">Referral Wallet (${{ number_format($referralWallet, 2) }})</option>
                            </select>
                        </div>

                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                            <div class="mt-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                                <input type="number" name="amount" id="amount" step="0.01" required min="0.01" class="block w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-tdfx-green-600 text-white py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                            <i class="fas fa-exchange-alt mr-2"></i>Exchange Funds
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Wallet Transfer -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Transfer to Another User</h3>
                <form action="{{ route('user.wallet.transfer') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="recipient_username" class="block text-sm font-medium text-gray-700">Recipient Username</label>
                            <input type="text" name="recipient_username" id="recipient_username" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter username">
                        </div>

                        <div>
                            <label for="from_wallet_transfer" class="block text-sm font-medium text-gray-700">From Wallet</label>
                            <select name="from_wallet" id="from_wallet_transfer" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                                <option value="">Select Wallet</option>
                                <option value="main">Main Wallet (${{ number_format($mainWallet, 2) }})</option>
                                <option value="profit">Profit Wallet (${{ number_format($profitWallet, 2) }})</option>
                            </select>
                        </div>

                        <div>
                            <label for="amount_transfer" class="block text-sm font-medium text-gray-700">Amount</label>
                            <div class="mt-1 relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                                <input type="number" name="amount" id="amount_transfer" step="0.01" required min="10" class="block w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Minimum: $10.00</p>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Notes (Optional)</label>
                            <textarea name="notes" id="notes" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Add a note for the recipient"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <i class="fas fa-paper-plane mr-2"></i>Send Money
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Wallet Statistics -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Wallet Statistics</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Total Deposits</div>
                    <div class="text-lg font-semibold text-gray-900">${{ number_format($walletStats['total_deposits'], 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Total Withdrawals</div>
                    <div class="text-lg font-semibold text-gray-900">${{ number_format($walletStats['total_withdrawals'], 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Total Investments</div>
                    <div class="text-lg font-semibold text-gray-900">${{ number_format($walletStats['total_investments'], 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Total Profits</div>
                    <div class="text-lg font-semibold text-tdfx-green-600">${{ number_format($walletStats['total_profits'], 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Referral Bonuses</div>
                    <div class="text-lg font-semibold text-purple-600">${{ number_format($walletStats['total_referral_bonuses'], 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Ranking Bonuses</div>
                    <div class="text-lg font-semibold text-blue-600">${{ number_format($walletStats['total_ranking_bonuses'], 2) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Total Transfers</div>
                    <div class="text-lg font-semibold text-gray-900">{{ number_format($walletStats['total_transfers'] ?? 0) }}</div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="text-sm font-medium text-gray-500">Total Exchanges</div>
                    <div class="text-lg font-semibold text-gray-900">{{ number_format($walletStats['total_exchanges'] ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transfers -->
    @if($recentTransfers->count() > 0)
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Wallet Activity</h3>
                <a href="{{ route('user.wallet.history') }}" class="text-sm text-tdfx-green-600 hover:text-tdfx-green-700">View All</a>
            </div>
            <div class="space-y-3">
                @foreach($recentTransfers as $transfer)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 rounded-full {{ $transfer->type === 'exchange' ? 'bg-blue-100' : 'bg-green-100' }} flex items-center justify-center">
                            <i class="{{ $transfer->type === 'exchange' ? 'fas fa-exchange-alt text-blue-600' : 'fas fa-paper-plane text-green-600' }} text-sm"></i>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900">
                                @if($transfer->type === 'exchange')
                                    Exchange: {{ ucfirst($transfer->from_wallet) }} → {{ ucfirst($transfer->to_wallet) }}
                                @else
                                    Transfer to {{ $transfer->recipient->username ?? 'User' }}
                                @endif
                            </div>
                            <div class="text-sm text-gray-500">{{ $transfer->created_at->format('M d, Y H:i') }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-medium text-gray-900">${{ number_format($transfer->amount, 2) }}</div>
                        <div class="text-xs text-gray-500">{{ ucfirst($transfer->status) }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
// Prevent selecting same wallet for exchange
document.getElementById('from_wallet').addEventListener('change', function() {
    const toWallet = document.getElementById('to_wallet');
    const fromValue = this.value;
    
    // Reset to wallet if same as from wallet
    if (toWallet.value === fromValue) {
        toWallet.value = '';
    }
    
    // Disable same wallet option in to wallet
    Array.from(toWallet.options).forEach(option => {
        if (option.value === fromValue) {
            option.disabled = true;
        } else {
            option.disabled = false;
        }
    });
});

document.getElementById('to_wallet').addEventListener('change', function() {
    const fromWallet = document.getElementById('from_wallet');
    const toValue = this.value;
    
    // Reset from wallet if same as to wallet
    if (fromWallet.value === toValue) {
        fromWallet.value = '';
    }
    
    // Disable same wallet option in from wallet
    Array.from(fromWallet.options).forEach(option => {
        if (option.value === toValue) {
            option.disabled = true;
        } else {
            option.disabled = false;
        }
    });
});
</script>
@endpush
@endsection
