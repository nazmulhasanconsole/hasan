@extends('layouts.admin')

@section('title', 'TDFX - Investment Details')
@section('page-title', 'Investment Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Investment #{{ $investment->trx_id }}</h3>
                    <p class="mt-1 text-sm text-gray-500">Investment ID: {{ $investment->id }} | Status: {{ ucfirst($investment->status) }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.investments.edit', $investment) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.investments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Investment Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Transaction ID</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->trx_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($investment->status === 'active') bg-green-100 text-green-800
                                @elseif($investment->status === 'paused') bg-yellow-100 text-yellow-800
                                @elseif($investment->status === 'completed') bg-blue-100 text-blue-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($investment->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Amount</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($investment->amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Started Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->started_at ? $investment->started_at->format('M d, Y H:i') : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Next Profit Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->next_profit_at ? $investment->next_profit_at->format('M d, Y H:i') : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Capital Returned</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($investment->capital_returned) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $investment->capital_returned ? 'Yes' : 'No' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">User Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User ID</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->user->id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Current Balance</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($investment->user->main_wallet, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schema Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Investment Schema</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Schema Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->schema->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Daily Profit Rate</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->schema->daily_profit_rate ?? 'N/A' }}%</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Duration</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $investment->schema->duration_days ?? 'N/A' }} days</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Schema Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($investment->schema->status === 'active') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($investment->schema->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction History -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Transaction History</h4>
                    @if($investment->transactions->count() > 0)
                        <div class="space-y-3">
                            @foreach($investment->transactions as $transaction)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $transaction->trx_id }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst($transaction->type) }} - {{ $transaction->description }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">${{ number_format($transaction->amount, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $transaction->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No transactions found</p>
                    @endif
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
                        @if($investment->status === 'active')
                            <form action="{{ route('admin.investments.pause', $investment) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                    <i class="fas fa-pause mr-2"></i>Pause Investment
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.investments.cancel', $investment) }}" method="POST" class="w-full" onsubmit="return confirm('Are you sure you want to cancel this investment?')">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-times mr-2"></i>Cancel Investment
                                </button>
                            </form>
                        @elseif($investment->status === 'paused')
                            <form action="{{ route('admin.investments.resume', $investment) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                    <i class="fas fa-play mr-2"></i>Resume Investment
                                </button>
                            </form>
                        @endif

                        @if($investment->status !== 'active')
                            <form action="{{ route('admin.investments.destroy', $investment) }}" method="POST" class="w-full" onsubmit="return confirm('Are you sure you want to delete this investment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-trash mr-2"></i>Delete Investment
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Investment Statistics</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Profit Earned</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_profit_earned'], 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Profits Count</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['total_profits_count'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Transactions</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['total_transactions_count'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Remaining Time</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['remaining_time'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Progress</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format($statistics['progress_percentage'], 1) }}%</p>
                        </div>
                        @if($statistics['is_overdue'])
                        <div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Overdue
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Notes -->
            @if($investment->notes)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Notes</h4>
                    <p class="text-sm text-gray-700">{{ $investment->notes }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
