@extends('layouts.user')

@section('title', 'TDFX - User Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Overview Cards (match admin style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-wallet text-blue-600 text-3xl"></i>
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
                        <i class="fas fa-sack-dollar text-tdfx-green-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Invested</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($totalInvested, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-play text-tdfx-green-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Investments</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ is_numeric($activeInvestments) ? (int) $activeInvestments : (method_exists($activeInvestments, 'count') ? $activeInvestments->count() : 0) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check text-blue-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Completed</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ (int) ($completedInvestments ?? 0) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Profit Chart -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Last 7 Days Profit</h3>
                <div class="relative h-64">
                    <canvas id="profitChart" class="w-full h-full block"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Transactions</h3>
                    <a href="{{ Route::has('user.transactions.index') ? route('user.transactions.index') : '#' }}" class="text-sm text-tdfx-green-600 hover:text-tdfx-green-500">View All</a>
                </div>
                @if($recentTransactions->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentTransactions as $transaction)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ ucfirst($transaction->type) }}</p>
                                <p class="text-xs text-gray-500">{{ $transaction->created_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium {{ in_array($transaction->type, ['deposit','profit','referral_bonus','ranking_bonus']) ? 'text-green-600' : 'text-red-600' }}">
                                    {{ in_array($transaction->type, ['deposit','profit','referral_bonus','ranking_bonus']) ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                                </p>
                                <p class="text-xs text-gray-500">{{ ucfirst($transaction->status) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-exchange-alt text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500">No transactions yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- KYC and Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- KYC Status -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">KYC Verification</h3>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            @if($kycStatus === 'approved')
                                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                            @elseif($kycStatus === 'pending')
                                <i class="fas fa-clock text-yellow-500 text-2xl"></i>
                            @elseif($kycStatus === 'rejected')
                                <i class="fas fa-times-circle text-red-500 text-2xl"></i>
                            @else
                                <i class="fas fa-exclamation-circle text-gray-500 text-2xl"></i>
                            @endif
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-gray-900">
                                @if($kycStatus === 'approved')
                                    KYC Verified
                                @elseif($kycStatus === 'pending')
                                    KYC Under Review
                                @elseif($kycStatus === 'rejected')
                                    KYC Rejected
                                @else
                                    KYC Not Submitted
                                @endif
                            </p>
                            <p class="text-sm text-gray-500">
                                @if($kycStatus === 'approved')
                                    Your account is fully verified
                                @elseif($kycStatus === 'pending')
                                    We're reviewing your documents
                                @elseif($kycStatus === 'rejected')
                                    Please resubmit your documents
                                @else
                                    Complete KYC to unlock all features
                                @endif
                            </p>
                        </div>
                    </div>
                    <div>
                        @if($kycStatus === 'pending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Pending</span>
                        @elseif($kycStatus === 'approved')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Verified</span>
                        @elseif($kycStatus === 'rejected')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rejected</span>
                        @else
                            <a href="{{ Route::has('user.kyc.create') ? route('user.kyc.create') : '#' }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">Submit KYC</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="{{ Route::has('user.deposits.create') ? route('user.deposits.create') : '#' }}" class="flex items-center p-3 bg-tdfx-green-50 rounded-lg hover:bg-tdfx-green-100 transition-colors">
                        <i class="fas fa-arrow-down text-tdfx-green-600 mr-3"></i>
                        <span class="text-sm font-medium text-tdfx-green-900">Add Money</span>
                    </a>
                    <a href="{{ Route::has('user.schemas.index') ? route('user.schemas.index') : '#' }}" class="flex items-center p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <i class="fas fa-chart-line text-blue-600 mr-3"></i>
                        <span class="text-sm font-medium text-blue-900">Invest Now</span>
                    </a>
                    <a href="{{ Route::has('user.withdrawals.create') ? route('user.withdrawals.create') : '#' }}" class="flex items-center p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                        <i class="fas fa-arrow-up text-purple-600 mr-3"></i>
                        <span class="text-sm font-medium text-purple-900">Withdraw Funds</span>
                    </a>
                    <a href="{{ Route::has('user.wallet.index') ? route('user.wallet.index') : '#' }}" class="flex items-center p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                        <i class="fas fa-wallet text-orange-600 mr-3"></i>
                        <span class="text-sm font-medium text-orange-900">Wallet</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- User Ranking -->
    @if($userRanking)
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-trophy text-yellow-500 text-3xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-gray-900">{{ $userRanking->name }} Level</h3>
                        <p class="text-sm text-gray-500">{{ $userRanking->description }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-tdfx-green-600">Level {{ $userRanking->level }}</div>
                    <div class="text-sm text-gray-500">Current Rank</div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
// Profit Chart
const profitCtx = document.getElementById('profitChart').getContext('2d');
const profitChart = new Chart(profitCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_keys($last7DaysProfit)) !!},
        datasets: [{
            label: 'Daily Profit',
            data: {!! json_encode(array_values($last7DaysProfit)) !!},
            borderColor: '#22c55e',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        transitions: {active: {animation: {duration: 0}},resize: {animation: {duration: 0}}},
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>
@endpush
@endsection