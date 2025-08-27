@extends('layouts.user')

@section('title', 'TDFX - My Transactions')
@section('page-title', 'My Transactions')

@section('content')
<div class="space-y-6">
    <!-- Transaction Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-list text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Transactions</dt>
                            <dd class="text-2xl font-bold text-gray-900">{{ number_format($totalTransactions) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-tdfx-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-arrow-down text-tdfx-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Deposits</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($totalDeposits, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-arrow-up text-red-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Withdrawals</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($totalWithdrawals, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-tdfx-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-chart-line text-tdfx-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Investments</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($totalInvestments, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 border-b border-gray-100">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-filter text-2xl text-tdfx-green-600"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-xl font-bold text-gray-900">Filter Transactions</h3>
                    <p class="text-sm text-gray-600">Refine your transaction history</p>
                </div>
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <form id="filterForm" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="form-group">
                    <label for="type" class="form-label">Type</label>
                    <select name="type" id="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="deposit">Deposit</option>
                        <option value="withdrawal">Withdrawal</option>
                        <option value="investment">Investment</option>
                        <option value="profit">Profit</option>
                        <option value="referral_bonus">Referral Bonus</option>
                        <option value="ranking_bonus">Ranking Bonus</option>
                        <option value="wallet_transfer">Wallet Transfer</option>
                        <option value="wallet_exchange">Wallet Exchange</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="wallet_type" class="form-label">Wallet</label>
                    <select name="wallet_type" id="wallet_type" class="form-select">
                        <option value="">All Wallets</option>
                        <option value="main_wallet">Main Wallet</option>
                        <option value="profit_wallet">Profit Wallet</option>
                        <option value="referral_wallet">Referral Wallet</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="date_range" class="form-label">Date Range</label>
                    <select name="date_range" id="date_range" class="form-select">
                        <option value="">All Time</option>
                        <option value="today">Today</option>
                        <option value="yesterday">Yesterday</option>
                        <option value="last_7_days">Last 7 Days</option>
                        <option value="last_30_days">Last 30 Days</option>
                        <option value="this_month">This Month</option>
                        <option value="last_month">Last Month</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions List (cards, responsive) -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center">
                <i class="fas fa-history text-2xl text-tdfx-green-600"></i>
                <div class="ml-3">
                    <h3 class="text-xl font-bold text-gray-900">Transaction History</h3>
                    <p class="text-sm text-gray-600">Your complete financial activity log</p>
                </div>
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="resetFilters()" class="btn-secondary btn-sm"><i class="fas fa-refresh mr-2"></i>Reset</button>
                <button type="button" onclick="exportTransactions()" class="btn-primary btn-sm"><i class="fas fa-download mr-2"></i>Export</button>
            </div>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @php
                $transactionIconMap = [
                    'deposit' => 'arrow-down',
                    'withdrawal' => 'arrow-up',
                    'investment' => 'briefcase',
                    'profit' => 'chart-line',
                    'referral_bonus' => 'user-plus',
                    'ranking_bonus' => 'trophy',
                    'wallet_transfer' => 'right-left',
                    'wallet_exchange' => 'arrows-rotate',
                ];
                $transactionTypeColorMap = [
                    'deposit' => 'success',
                    'withdrawal' => 'danger',
                    'investment' => 'primary',
                    'profit' => 'success',
                    'referral_bonus' => 'success',
                    'ranking_bonus' => 'success',
                    'wallet_transfer' => 'info',
                    'wallet_exchange' => 'info',
                ];
            @endphp
            @if($transactions->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-[880px] w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50 sticky top-0 z-10">
                            <tr>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Transaction</th>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider hidden sm:table-cell">Wallet</th>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider hidden sm:table-cell">Date</th>
                                <th class="px-3 sm:px-4 py-3 text-left text-[10px] sm:text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @foreach($transactions as $transaction)
                            <tr class="odd:bg-white even:bg-gray-50 hover:bg-gray-50 transition">
                                <td class="px-4 py-3 align-top">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-tdfx-green-100 flex items-center justify-center">
                                                <i class="fas fa-{{ $transactionIconMap[$transaction->type] ?? 'exchange-alt' }} text-tdfx-green-600"></i>
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <div class="text-xs sm:text-sm font-semibold text-gray-900 break-all">{{ $transaction->trx_id }}</div>
                                            <div class="hidden md:block text-xs text-gray-500">{{ Str::limit($transaction->description, 80) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ in_array($transaction->type, ['deposit','profit','referral_bonus','ranking_bonus']) ? 'bg-green-100 text-green-800' : (in_array($transaction->type, ['withdrawal','investment']) ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800') }}">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <i class="fas {{ in_array($transaction->type, ['deposit','profit','referral_bonus','ranking_bonus']) ? 'fa-arrow-up text-tdfx-green-600' : 'fa-arrow-down text-red-600' }} text-xs"></i>
                                        <div class="text-xs sm:text-sm font-medium {{ in_array($transaction->type, ['deposit','profit','referral_bonus','ranking_bonus']) ? 'text-tdfx-green-600' : 'text-red-600' }}">
                                            {{ in_array($transaction->type, ['deposit','profit','referral_bonus','ranking_bonus']) ? '+' : '-' }}${{ number_format(abs($transaction->amount), 2) }}
                                        </div>
                                    </div>
                                    <div class="text-[10px] sm:text-xs text-gray-500">{{ $transaction->currency }}</div>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap hidden sm:table-cell">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->wallet_type)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ $transaction->status === 'completed' ? 'bg-green-100 text-green-800' : ($transaction->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($transaction->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')) }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 align-top whitespace-nowrap hidden sm:table-cell">
                                    <div class="text-xs sm:text-sm text-gray-900">{{ $transaction->created_at->format('M d, Y') }}</div>
                                    <div class="text-[10px] sm:text-xs text-gray-500">{{ $transaction->created_at->format('H:i') }}</div>
                                </td>
                                <td class="px-4 py-3 align-top">
                                    <a href="{{ route('user.transactions.show', $transaction) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-xs">
                                        <i class="fas fa-eye mr-2"></i>View
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-history text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Transactions Found</h3>
                    <p class="text-gray-500 mb-4">No transactions match your current filters.</p>
                    <button type="button" onclick="resetFilters()" class="btn-primary"><i class="fas fa-refresh mr-2"></i>Reset Filters</button>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
    <div class="card">
        <div class="card-body">
            <div class="flex justify-center">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function resetFilters() {
    document.getElementById('filterForm').reset();
    window.location.href = '{{ route("user.transactions.index") }}';
}

function exportTransactions() {
    // Implementation for exporting transactions
    alert('Export functionality will be implemented here');
}

// Auto-submit form when filters change
document.querySelectorAll('#filterForm select').forEach(select => {
    select.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
});
</script>
@endpush
@endsection
