@extends('layouts.admin')

@section('title', 'TDFX - Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-blue-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Users</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ number_format($totalUsers) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-chart-line text-tdfx-green-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Investments</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($totalInvestments, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-arrow-down text-tdfx-green-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Deposits</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($totalDeposits, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-arrow-up text-red-600 text-3xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Withdrawals</dt>
                            <dd class="text-lg font-medium text-gray-900">${{ number_format($totalWithdrawals, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics and Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- User Growth Chart -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">User Growth (Last 30 Days)</h3>
                <div class="relative h-64">
                    <canvas id="userGrowthChart" class="w-full h-full block"></canvas>
                </div>
            </div>
        </div>

        <!-- Investment Distribution -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Investment Distribution</h3>
                <div class="relative h-64">
                    <canvas id="investmentChart" class="w-full h-full block"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities and Tasks -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Users -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Recent Users</h3>
                    <a href="{{ Route::has('admin.customers.index') ? route('admin.customers.index') : '#' }}" class="text-sm text-tdfx-green-600 hover:text-tdfx-green-500">View All</a>
                </div>
                @if($recentUsers->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentUsers as $user)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&color=22c55e&background=f0fdf4" alt="">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No recent users</p>
                @endif
            </div>
        </div>

        <!-- Immediate Tasks -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Immediate Tasks</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-clock text-yellow-600"></i>
                            <div>
                                <p class="text-sm font-medium text-yellow-900">Pending Deposits</p>
                                <p class="text-xs text-yellow-700">{{ $pendingDeposits ?? 0 }} deposits awaiting approval</p>
                            </div>
                        </div>
                        <a href="{{ Route::has('admin.deposits.index') ? route('admin.deposits.index') : '#' }}?status=pending" class="text-yellow-600 hover:text-yellow-800">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-arrow-up text-blue-600"></i>
                            <div>
                                <p class="text-sm font-medium text-blue-900">Pending Withdrawals</p>
                                <p class="text-xs text-blue-700">{{ $pendingWithdrawals ?? 0 }} withdrawals awaiting approval</p>
                            </div>
                        </div>
                        <a href="{{ Route::has('admin.withdrawals.index') ? route('admin.withdrawals.index') : '#' }}?status=pending" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg border border-purple-200">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-id-card text-purple-600"></i>
                            <div>
                                <p class="text-sm font-medium text-purple-900">Pending KYC</p>
                                <p class="text-xs text-purple-700">{{ $pendingKyc ?? 0 }} KYC documents for review</p>
                            </div>
                        </div>
                        <a href="{{ Route::has('admin.kyc.index') ? route('admin.kyc.index') : '#' }}?status=pending" class="text-purple-600 hover:text-purple-800">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg border border-red-200">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-headset text-red-600"></i>
                            <div>
                                <p class="text-sm font-medium text-red-900">Open Tickets</p>
                                <p class="text-xs text-red-700">{{ $openTickets ?? 0 }} support tickets need attention</p>
                            </div>
                        </div>
                        <a href="{{ Route::has('admin.support.index') ? route('admin.support.index') : '#' }}?status=open" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">System Status</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="text-3xl font-bold text-green-600">Online</div>
                    <div class="text-sm text-gray-500">System Status</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600">{{ $totalUsers }}</div>
                    <div class="text-sm text-gray-500">Registered Users</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-tdfx-green-600">${{ number_format((float)($totalBalance ?? 0), 2) }}</div>
                    <div class="text-sm text-gray-500">Platform Balance</div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// User Growth Chart
const userGrowthCtx = document.getElementById('userGrowthChart');
if (userGrowthCtx) {
    const userGrowthChart = new Chart(userGrowthCtx.getContext('2d'), {
        type: 'line',
        data: {
            labels: {!! json_encode(array_keys($userGrowthData ?? [])) !!},
            datasets: [{
                label: 'New Users',
                data: {!! json_encode(array_values($userGrowthData ?? [])) !!},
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
                        precision: 0
                    }
                }
            }
        }
    });
}

// Investment Distribution Chart
const investmentCtx = document.getElementById('investmentChart');
if (investmentCtx) {
    const investmentChart = new Chart(investmentCtx.getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($investmentDistribution ?? [])) !!},
            datasets: [{
                data: {!! json_encode(array_values($investmentDistribution ?? [])) !!},
                backgroundColor: [
                    '#22c55e',
                    '#3b82f6',
                    '#f59e0b',
                    '#ef4444',
                    '#8b5cf6'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            animation: false,
            transitions: {active: {animation: {duration: 0}},resize: {animation: {duration: 0}}}
        }
    });
}
</script>
@endpush
@endsection