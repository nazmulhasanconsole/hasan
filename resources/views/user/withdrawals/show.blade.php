@extends('layouts.user')

@section('title', 'TDFX - Withdrawal Details')
@section('page-title', 'Withdrawal Details')

@section('content')
<div class="space-y-6">
    <!-- Withdrawal Header -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center space-x-4">
                    <div class="h-16 w-16 rounded-full bg-red-100 flex items-center justify-center">
                        <i class="fas fa-arrow-up text-3xl text-red-600"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 break-all">{{ $withdrawal->trx_id }}</h2>
                        <p class="text-gray-600">Withdrawal Request</p>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium 
                        @if($withdrawal->status === 'completed') bg-green-100 text-green-800
                        @elseif($withdrawal->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($withdrawal->status === 'processing') bg-blue-100 text-blue-800
                        @elseif($withdrawal->status === 'rejected') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($withdrawal->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawal Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Withdrawal Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Withdrawal Overview -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Withdrawal Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Amount</dt>
                                <dd class="mt-1 text-lg font-semibold text-red-600">${{ number_format($withdrawal->amount, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Currency</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $withdrawal->currency }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $withdrawal->payment_method)) }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Payment Gateway</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ strtoupper($withdrawal->gateway) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">From Wallet</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($withdrawal->from_wallet) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">
                                    @if($withdrawal->fee > 0)
                                        ${{ number_format($withdrawal->fee, 2) }}
                                    @else
                                        $0.00
                                    @endif
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Payment Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Created At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $withdrawal->created_at->format('M d, Y H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $withdrawal->updated_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @if($withdrawal->processed_at)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Processed At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $withdrawal->processed_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @endif
                        </div>
                        <div class="space-y-4">
                            @if($withdrawal->admin_notes)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Admin Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $withdrawal->admin_notes }}</dd>
                            </div>
                            @endif
                            @if($withdrawal->rejection_reason)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Rejection Reason</dt>
                                <dd class="mt-1 text-sm text-red-600">{{ $withdrawal->rejection_reason }}</dd>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Additional Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Reference</dt>
                                <dd class="mt-1 text-sm text-gray-900 break-all">{{ $withdrawal->reference ?? 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900 break-words">{{ $withdrawal->user_notes ?? 'No notes' }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Net Amount</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">
                                    ${{ number_format($withdrawal->amount - $withdrawal->fee, 2) }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Deducted</dt>
                                <dd class="mt-1 text-lg font-semibold text-red-600">
                                    ${{ number_format($withdrawal->amount, 2) }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Withdrawal Actions Sidebar -->
        <div class="space-y-6">
            <!-- Withdrawal Actions -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Actions</h3>
                    
                    <div class="space-y-3">
                        @if($withdrawal->status === 'pending')
                            <div class="text-center p-3 bg-yellow-50 rounded-lg">
                                <i class="fas fa-clock text-yellow-600 text-lg mb-2"></i>
                                <p class="text-sm text-yellow-800">Withdrawal is pending review</p>
                            </div>
                            
                            <form action="{{ route('user.withdrawals.cancel', $withdrawal) }}" method="POST" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors" onclick="return confirm('Are you sure you want to cancel this withdrawal?')">
                                    <i class="fas fa-times mr-2"></i>Cancel Withdrawal
                                </button>
                            </form>
                        @elseif($withdrawal->status === 'completed')
                            <div class="text-center p-3 bg-green-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-lg mb-2"></i>
                                <p class="text-sm text-green-800">Withdrawal completed successfully</p>
                            </div>
                        @elseif($withdrawal->status === 'rejected')
                            <div class="text-center p-3 bg-red-50 rounded-lg">
                                <i class="fas fa-times-circle text-red-600 text-lg mb-2"></i>
                                <p class="text-sm text-red-800">Withdrawal was rejected</p>
                            </div>
                        @endif
                        
                        <a href="{{ route('user.withdrawals.create') }}" class="block w-full text-center bg-tdfx-green-600 text-white py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                            <i class="fas fa-plus mr-2"></i>New Withdrawal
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
                            <span class="text-sm text-gray-500">Amount:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($withdrawal->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Fee:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($withdrawal->fee, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Net Amount:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($withdrawal->amount - $withdrawal->fee, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Method:</span>
                            <span class="text-sm font-medium text-gray-900">{{ ucfirst(str_replace('_', ' ', $withdrawal->payment_method)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Status:</span>
                            <span class="text-sm font-medium text-gray-900">{{ ucfirst($withdrawal->status) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Date:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $withdrawal->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Time:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $withdrawal->created_at->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Withdrawal Instructions -->
            @if($withdrawal->status === 'pending')
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Next Steps</h3>
                    <div class="text-sm text-gray-600 space-y-2">
                        <p>• Your withdrawal is currently under review</p>
                        <p>• Admin will verify your request</p>
                        <p>• You'll receive an email once processed</p>
                        <p>• Funds will be sent to your payment method</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Back to Withdrawals -->
    <div class="text-center">
        <a href="{{ route('user.withdrawals.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
            <i class="fas fa-arrow-left mr-2"></i>Back to Withdrawals
        </a>
    </div>
</div>
@endsection
