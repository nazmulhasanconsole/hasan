@extends('layouts.admin')

@section('title', 'TDFX - Customer Details')
@section('page-title', 'Customer Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $customer->name }}</h3>
                    <p class="mt-1 text-sm text-gray-500">Customer ID: {{ $customer->id }} | Username: @{{ $customer->username }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.customers.edit', $customer) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customer Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Full Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Username</label>
                            <p class="mt-1 text-sm text-gray-900">@{{ $customer->username }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Phone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->phone ?: 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Country</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->country ?: 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">City</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->city ?: 'Not provided' }}</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-500">Address</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->address ?: 'Not provided' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Status -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Account Status</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($customer->status === 'active') bg-green-100 text-green-800
                                @elseif($customer->status === 'suspended') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($customer->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">KYC Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($customer->kyc_status === 'approved') bg-green-100 text-green-800
                                @elseif($customer->kyc_status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($customer->kyc_status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Two-Factor</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($customer->two_factor_enabled) bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $customer->two_factor_enabled ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email Verified</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($customer->email_verified_at) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $customer->email_verified_at ? 'Verified' : 'Not Verified' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Referral Code</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->referral_code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Joined</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $customer->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Recent Activity</h4>
                    
                    <!-- Recent Transactions -->
                    <div class="mb-6">
                        <h5 class="text-md font-medium text-gray-700 mb-3">Recent Transactions</h5>
                        @if($customer->transactions->count() > 0)
                            <div class="space-y-2">
                                @foreach($customer->transactions->take(5) as $transaction)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $transaction->type }}</p>
                                        <p class="text-xs text-gray-500">{{ $transaction->description }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($transaction->amount, 2) }}</p>
                                        <p class="text-xs text-gray-500">{{ $transaction->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No transactions yet</p>
                        @endif
                    </div>

                    <!-- Recent Investments -->
                    <div>
                        <h5 class="text-md font-medium text-gray-700 mb-3">Recent Investments</h5>
                        @if($customer->investments->count() > 0)
                            <div class="space-y-2">
                                @foreach($customer->investments->take(5) as $investment)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $investment->schema->name ?? 'Unknown Schema' }}</p>
                                        <p class="text-xs text-gray-500">Status: {{ ucfirst($investment->status) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-medium text-gray-900">${{ number_format($investment->amount, 2) }}</p>
                                        <p class="text-xs text-gray-500">{{ $investment->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No investments yet</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h4>
                    <div class="space-y-3">
                        <form action="{{ route('admin.customers.login-as', $customer) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login As Customer
                            </button>
                        </form>
                        
                        <button type="button" onclick="openMessageModal()" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                            <i class="fas fa-envelope mr-2"></i>Send Message
                        </button>
                        
                        <button type="button" onclick="openBalanceModal()" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                            <i class="fas fa-wallet mr-2"></i>Update Balance
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Statistics</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Invested</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_invested'], 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Active Investments</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['active_investments'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Deposits</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_deposits'], 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Withdrawals</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_withdrawals'], 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Referral Earnings</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['referral_earnings'], 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wallet Balances -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Wallet Balances</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Main Wallet</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($customer->main_wallet, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Profit Wallet</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($customer->profit_wallet, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Referral Wallet</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($customer->referral_wallet, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Message Modal -->
<div id="messageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Send Message to {{ $customer->name }}</h3>
            <form action="{{ route('admin.customers.send-message', $customer) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="subject" class="block text-sm font-medium text-gray-700">Subject</label>
                    <input type="text" name="subject" id="subject" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                </div>
                <div class="mb-4">
                    <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                    <textarea name="message" id="message" rows="4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeMessageModal()" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Balance Update Modal -->
<div id="balanceModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Update Balance for {{ $customer->name }}</h3>
            <form action="{{ route('admin.customers.update-balance', $customer) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="wallet_type" class="block text-sm font-medium text-gray-700">Wallet Type</label>
                    <select name="wallet_type" id="wallet_type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                        <option value="main_wallet">Main Wallet</option>
                        <option value="profit_wallet">Profit Wallet</option>
                        <option value="referral_wallet">Referral Wallet</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                    <input type="number" name="amount" id="amount" step="0.01" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter amount">
                </div>
                <div class="mb-4">
                    <label for="operation" class="block text-sm font-medium text-gray-700">Operation</label>
                    <select name="operation" id="operation" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                        <option value="add">Add</option>
                        <option value="subtract">Subtract</option>
                        <option value="set">Set to</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label for="reason" class="block text-sm font-medium text-gray-700">Reason</label>
                    <textarea name="reason" id="reason" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter reason for balance update"></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeBalanceModal()" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">
                        Update Balance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openMessageModal() {
    document.getElementById('messageModal').classList.remove('hidden');
}

function closeMessageModal() {
    document.getElementById('messageModal').classList.add('hidden');
}

function openBalanceModal() {
    document.getElementById('balanceModal').classList.remove('hidden');
}

function closeBalanceModal() {
    document.getElementById('balanceModal').classList.add('hidden');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const messageModal = document.getElementById('messageModal');
    const balanceModal = document.getElementById('balanceModal');
    
    if (event.target === messageModal) {
        closeMessageModal();
    }
    if (event.target === balanceModal) {
        closeBalanceModal();
    }
}
</script>
@endpush
