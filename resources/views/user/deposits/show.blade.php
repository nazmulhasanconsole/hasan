@extends('layouts.user')

@section('title', 'TDFX - Deposit Details')
@section('page-title', 'Deposit Details')

@section('content')
<div class="space-y-6">
    <!-- Deposit Header -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center space-x-4">
                    <div class="h-16 w-16 rounded-full bg-tdfx-green-100 flex items-center justify-center">
                        <i class="fas fa-arrow-down text-3xl text-tdfx-green-600"></i>
                    </div>
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 break-all">{{ $deposit->trx_id }}</h2>
                        <p class="text-gray-600">Deposit Request</p>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-sm text-gray-500">Status</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs sm:text-sm font-medium 
                        @if($deposit->status === 'completed') bg-green-100 text-green-800
                        @elseif($deposit->status === 'pending') bg-yellow-100 text-yellow-800
                        @elseif($deposit->status === 'processing') bg-blue-100 text-blue-800
                        @elseif($deposit->status === 'rejected') bg-red-100 text-red-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($deposit->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Deposit Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Deposit Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Deposit Overview -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Deposit Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Amount</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">${{ number_format($deposit->amount, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Currency</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $deposit->currency }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Payment Method</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $deposit->payment_method)) }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Payment Gateway</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ strtoupper($deposit->gateway) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Reference</dt>
                                <dd class="mt-1 text-sm text-gray-900 break-all">{{ $deposit->reference ?? 'N/A' }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900 break-words">{{ $deposit->notes ?? 'No notes' }}</dd>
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
                                <dd class="mt-1 text-sm text-gray-900">{{ $deposit->created_at->format('M d, Y H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Updated At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $deposit->updated_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @if($deposit->processed_at)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Processed At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $deposit->processed_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @endif
                        </div>
                        <div class="space-y-4">
                            @if($deposit->admin_notes)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Admin Notes</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $deposit->admin_notes }}</dd>
                            </div>
                            @endif
                            @if($deposit->rejection_reason)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Rejection Reason</dt>
                                <dd class="mt-1 text-sm text-red-600">{{ $deposit->rejection_reason }}</dd>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Proof -->
            @if($deposit->payment_proof)
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Payment Proof</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        @if(str_ends_with(strtolower($deposit->payment_proof), '.pdf'))
                            <div class="text-center">
                                <i class="fas fa-file-pdf text-4xl text-red-600 mb-2"></i>
                                <p class="text-sm text-gray-600">PDF Document</p>
                                <a href="{{ asset('storage/' . $deposit->payment_proof) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 mt-2">
                                    <i class="fas fa-download mr-2"></i>Download PDF
                                </a>
                            </div>
                        @else
                            <div class="text-center">
                                <img src="{{ asset('storage/' . $deposit->payment_proof) }}" alt="Payment Proof" class="mx-auto max-w-full h-auto rounded-lg shadow-sm">
                                <a href="{{ asset('storage/' . $deposit->payment_proof) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 mt-4">
                                    <i class="fas fa-external-link-alt mr-2"></i>View Full Size
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Deposit Actions Sidebar -->
        <div class="space-y-6">
            <!-- Deposit Actions -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Actions</h3>
                    
                    <div class="space-y-3">
                        @if($deposit->status === 'pending')
                            <div class="text-center p-3 bg-yellow-50 rounded-lg">
                                <i class="fas fa-clock text-yellow-600 text-lg mb-2"></i>
                                <p class="text-sm text-yellow-800">Deposit is pending review</p>
                            </div>
                            
                            <form action="{{ route('user.deposits.cancel', $deposit) }}" method="POST" class="mt-3">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors" onclick="return confirm('Are you sure you want to cancel this deposit?')">
                                    <i class="fas fa-times mr-2"></i>Cancel Deposit
                                </button>
                            </form>
                        @elseif($deposit->status === 'completed')
                            <div class="text-center p-3 bg-green-50 rounded-lg">
                                <i class="fas fa-check-circle text-green-600 text-lg mb-2"></i>
                                <p class="text-sm text-green-800">Deposit completed successfully</p>
                            </div>
                        @elseif($deposit->status === 'rejected')
                            <div class="text-center p-3 bg-red-50 rounded-lg">
                                <i class="fas fa-times-circle text-red-600 text-lg mb-2"></i>
                                <p class="text-sm text-red-800">Deposit was rejected</p>
                            </div>
                        @endif
                        
                        <a href="{{ route('user.deposits.create') }}" class="block w-full text-center bg-tdfx-green-600 text-white py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                            <i class="fas fa-plus mr-2"></i>New Deposit
                        </a>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Stats</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between gap-2">
                            <span class="text-sm text-gray-500">Amount:</span>
                            <span class="text-sm font-medium text-gray-900 text-right">${{ number_format($deposit->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-sm text-gray-500">Method:</span>
                            <span class="text-sm font-medium text-gray-900 text-right break-all">{{ ucfirst(str_replace('_', ' ', $deposit->payment_method)) }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-sm text-gray-500">Status:</span>
                            <span class="text-sm font-medium text-gray-900 text-right">{{ ucfirst($deposit->status) }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-sm text-gray-500">Date:</span>
                            <span class="text-sm font-medium text-gray-900 text-right">{{ $deposit->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex justify-between gap-2">
                            <span class="text-sm text-gray-500">Time:</span>
                            <span class="text-sm font-medium text-gray-900 text-right">{{ $deposit->created_at->format('H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Instructions -->
            @if($deposit->status === 'pending')
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Next Steps</h3>
                    <div class="text-sm text-gray-600 space-y-2">
                        <p>• Your deposit is currently under review</p>
                        <p>• Admin will verify your payment</p>
                        <p>• You'll receive an email once processed</p>
                        <p>• Funds will be added to your main wallet</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Back to Deposits -->
    <div class="text-center">
        <a href="{{ route('user.deposits.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
            <i class="fas fa-arrow-left mr-2"></i>Back to Deposits
        </a>
    </div>
</div>
@endsection
