@extends('layouts.admin')

@section('title', 'TDFX - Payment Gateway Details')
@section('page-title', 'Payment Gateway Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    @if($gateway->logo)
                        <div class="flex-shrink-0 h-16 w-16 mr-4">
                            <img class="h-16 w-16 rounded-lg object-cover" src="{{ asset('storage/' . $gateway->logo) }}" alt="{{ $gateway->name }} logo">
                        </div>
                    @else
                        <div class="flex-shrink-0 h-16 w-16 mr-4">
                            <div class="h-16 w-16 rounded-lg bg-tdfx-green-100 flex items-center justify-center">
                                <i class="fas fa-credit-card text-tdfx-green-600 text-2xl"></i>
                            </div>
                        </div>
                    @endif
                    <div>
                        <h3 class="text-2xl leading-6 font-medium text-gray-900">{{ $gateway->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500">Gateway Code: {{ $gateway->code }}</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.gateways.edit', $gateway) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-edit mr-2"></i>Edit Gateway
                    </a>
                    <a href="{{ route('admin.gateways.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Gateways
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Gateway Information -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Basic Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Status and Type -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Gateway Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                                @if($gateway->status === 'active') bg-green-100 text-green-800
                                @elseif($gateway->status === 'inactive') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($gateway->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Type</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                                @if($gateway->type === 'deposit') bg-blue-100 text-blue-800
                                @elseif($gateway->type === 'withdrawal') bg-purple-100 text-purple-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ ucfirst($gateway->type) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Active</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                                @if($gateway->is_active) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $gateway->is_active ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $gateway->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            @if($gateway->description)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Description</h4>
                    <p class="text-gray-700">{{ $gateway->description }}</p>
                </div>
            </div>
            @endif

            <!-- Amount Limits -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Amount Limits</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Minimum Amount</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($gateway->min_amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Maximum Amount</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($gateway->max_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fee Structure -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Fee Structure</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Fee Type</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($gateway->fee_type) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Fee Amount</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                @if($gateway->fee_type === 'percentage')
                                    {{ $gateway->fee_percentage }}%
                                @elseif($gateway->fee_type === 'fixed')
                                    ${{ number_format($gateway->fee_fixed, 2) }}
                                @elseif($gateway->fee_type === 'both')
                                    {{ $gateway->fee_percentage }}% + ${{ number_format($gateway->fee_fixed, 2) }}
                                @else
                                    No fees
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Supported Currencies -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Supported Currencies</h4>
                    <div class="flex flex-wrap gap-2">
                        @foreach($gateway->supported_currencies as $currency)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $currency }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Configuration -->
            @if($gateway->config)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Configuration</h4>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <pre class="text-sm text-gray-700 overflow-x-auto">{{ json_encode($gateway->config, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h4>
                    <div class="space-y-3">
                        <form action="{{ route('admin.gateways.toggle-status', $gateway) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white {{ $gateway->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                <i class="fas fa-{{ $gateway->is_active ? 'pause' : 'play' }} mr-2"></i>
                                {{ $gateway->is_active ? 'Deactivate' : 'Activate' }} Gateway
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.gateways.destroy', $gateway) }}" method="POST" class="w-full" onsubmit="return confirm('Are you sure you want to delete this payment gateway? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <i class="fas fa-trash mr-2"></i>Delete Gateway
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Usage Statistics</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Deposits</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['deposits'] ?? 0 }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Withdrawals</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['withdrawals'] ?? 0 }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Volume</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_volume'] ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Last Updated -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Last Updated</h4>
                    <p class="text-sm text-gray-500">{{ $gateway->updated_at->format('M d, Y H:i') }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $gateway->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
