@extends('layouts.user')

@section('title', 'TDFX - Transaction Details')
@section('page-title', 'Transaction Details')

@section('content')
<div class="space-y-6">
    <!-- Transaction Header -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center space-x-4">
                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-exchange-alt text-3xl text-blue-600"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 break-all">{{ $transaction->trx_id }}</h2>
                        <p class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</p>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium 
                        @if($transaction->status === 'completed') bg-green-100 text-green-800
                        @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($transaction->status === 'failed') bg-red-100 text-red-800
                        @elseif($transaction->status === 'cancelled') bg-gray-100 text-gray-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ ucfirst($transaction->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Transaction Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Transaction Overview -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Transaction Overview</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Amount</dt>
                                <dd class="mt-1 text-lg font-semibold {{ $transaction->amount >= 0 ? 'text-tdfx-green-600' : 'text-red-600' }}">
                                    {{ $transaction->amount >= 0 ? '+' : '' }}${{ number_format(abs($transaction->amount), 2) }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Currency</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $transaction->currency }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Type</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">
                                    @if($transaction->fee > 0)
                                        ${{ number_format($transaction->fee, 2) }}
                                    @else
                                        $0.00
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Wallet Type</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($transaction->wallet_type ?? 'N/A') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Reference Type</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($transaction->reference_type ?? 'N/A') }}</dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Balance Information -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Balance Information</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Balance Before</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($transaction->balance_before, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Balance After</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($transaction->balance_after, 2) }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Net Change</dt>
                                <dd class="mt-1 text-lg font-semibold {{ ($transaction->balance_after - $transaction->balance_before) >= 0 ? 'text-tdfx-green-600' : 'text-red-600' }}">
                                    {{ ($transaction->balance_after - $transaction->balance_before) >= 0 ? '+' : '' }}${{ number_format($transaction->balance_after - $transaction->balance_before, 2) }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Description</dt>
                                <dd class="mt-1 text-sm text-gray-900 break-words">{{ $transaction->description }}</dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metadata Information -->
            @if($transaction->metadata)
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Additional Information</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($transaction->metadata, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Transaction Actions Sidebar -->
        <div class="space-y-6">
            <!-- Transaction Actions -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Actions</h3>
                    
                    <div class="space-y-3">
                        @if($transaction->status === 'pending')
                            <div class="text-center p-3 bg-yellow-50 rounded-lg">
                                <i class="fas fa-clock text-yellow-600 text-lg mb-2"></i>
                                <p class="text-sm text-yellow-800">Transaction is pending</p>
                            </div>
                        @elseif($transaction->status === 'completed')
                            <div class="text-center p-3 bg-green-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-lg mb-2"></i>
                                <p class="text-sm text-green-800">Transaction completed successfully</p>
                            </div>
                        @elseif($transaction->status === 'failed')
                            <div class="text-center p-3 bg-red-50 rounded-lg">
                                <i class="fas fa-times-circle text-red-600 text-lg mb-2"></i>
                                <p class="text-sm text-red-800">Transaction failed</p>
                            </div>
                        @endif
                        
                        <a href="{{ route('user.transactions.index') }}" class="block w-full text-center bg-tdfx-green-600 text-white py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                            <i class="fas fa-list mr-2"></i>View All Transactions
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Stats</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Transaction ID:</span>
                            <span class="text-sm font-medium text-gray-900">{{ Str::limit($transaction->trx_id, 12) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Type:</span>
                            <span class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Status:</span>
                            <span class="text-sm font-medium text-gray-900">{{ ucfirst($transaction->status) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Date:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $transaction->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Time:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $transaction->created_at->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Information -->
            @if($transaction->reference_type && $transaction->reference_id)
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Related {{ ucfirst($transaction->reference_type) }}</h3>
                    <div class="text-center">
                        <a href="#" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-tdfx-green-600 bg-tdfx-green-100 hover:bg-tdfx-green-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                            <i class="fas fa-external-link-alt mr-2"></i>View Details
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Back to Transactions -->
    <div class="text-center">
        <a href="{{ route('user.transactions.index') }}" class="inline-flex items-center px-3 sm:px-4 py-2 border border-gray-300 text-xs sm:text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
            <i class="fas fa-arrow-left mr-2"></i>Back to Transactions
        </a>
    </div>
</div>
@endsection
