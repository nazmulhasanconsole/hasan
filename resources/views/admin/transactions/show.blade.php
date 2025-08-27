@extends('layouts.admin')

@section('title', 'TDFX - Transaction Details')
@section('page-title', 'Transaction Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Transaction #{{ $transaction->trx_id }}</h3>
                    <p class="mt-1 text-sm text-gray-500">Transaction ID: {{ $transaction->id }} | Type: {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.transactions.edit', $transaction) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Transaction Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Transaction Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Transaction ID</label>
                            <p class="mt-1 text-sm text-gray-900 font-mono">{{ $transaction->trx_id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Type</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($transaction->type === 'deposit') bg-green-100 text-green-800
                                @elseif($transaction->type === 'withdrawal') bg-red-100 text-red-800
                                @elseif($transaction->type === 'investment') bg-blue-100 text-blue-800
                                @elseif($transaction->type === 'profit') bg-yellow-100 text-yellow-800
                                @elseif($transaction->type === 'referral') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Amount</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900 @if($transaction->amount < 0) text-red-600 @else text-green-600 @endif">
                                ${{ number_format(abs($transaction->amount), 2) }}
                                @if($transaction->amount < 0) (Debit) @else (Credit) @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Fee</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($transaction->fee, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Net Amount</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($transaction->net_amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($transaction->status === 'completed') bg-green-100 text-green-800
                                @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($transaction->status === 'failed') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Currency</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->currency }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->created_at->format('M d, Y H:i:s') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Updated Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->updated_at->format('M d, Y H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description and Details -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Description & Details</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Description</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->description }}</p>
                        </div>
                        
                        @if($transaction->gateway)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Payment Gateway</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->gateway }}</p>
                        </div>
                        @endif

                        @if($transaction->processed_at)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Processed At</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->processed_at->format('M d, Y H:i:s') }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Reference Information -->
            @if($transaction->reference_type && $transaction->reference_id)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Reference Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Reference Type</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->reference_type }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Reference ID</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->reference_id }}</p>
                        </div>
                        @if($transaction->reference_type === 'Investment')
                        <div class="md:col-span-2">
                            <a href="{{ route('admin.investments.show', $transaction->reference_id) }}" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                <i class="fas fa-external-link-alt mr-2"></i>View Related Investment
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Wallet Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Wallet Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Wallet Type</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($transaction->wallet_type === 'main') bg-blue-100 text-blue-800
                                @elseif($transaction->wallet_type === 'profit') bg-green-100 text-green-800
                                @elseif($transaction->wallet_type === 'referral') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($transaction->wallet_type) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Balance Before</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($transaction->balance_before, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Balance After</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($transaction->balance_after, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">User Information</h4>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->user->email }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">User ID</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $transaction->user->id }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Current Balance</label>
                            <p class="mt-1 text-sm text-gray-900">${{ number_format($transaction->user->main_wallet, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metadata -->
            @if($transaction->metadata && count($transaction->metadata) > 0)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Additional Data</h4>
                    <div class="space-y-3">
                        @foreach($transaction->metadata as $key => $value)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">{{ ucfirst(str_replace('_', ' ', $key)) }}</label>
                            <p class="mt-1 text-sm text-gray-900">
                                @if(is_array($value))
                                    <pre class="text-xs bg-gray-50 p-2 rounded">{{ json_encode($value, JSON_PRETTY_PRINT) }}</pre>
                                @else
                                    {{ $value }}
                                @endif
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h4>
                    <div class="space-y-3">
                        @if($transaction->status === 'pending')
                            <form action="{{ route('admin.transactions.approve', $transaction) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                    <i class="fas fa-check mr-2"></i>Approve Transaction
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.transactions.reject', $transaction) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-times mr-2"></i>Reject Transaction
                                </button>
                            </form>
                        @endif

                        @if($transaction->status !== 'completed')
                            <form action="{{ route('admin.transactions.destroy', $transaction) }}" method="POST" class="w-full" onsubmit="return confirm('Are you sure you want to delete this transaction?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                    <i class="fas fa-trash mr-2"></i>Delete Transaction
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
