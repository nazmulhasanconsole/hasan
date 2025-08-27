@extends('layouts.user')

@section('title', 'TDFX - My Withdrawals')
@section('page-title', 'My Withdrawals')

@section('content')
<div class="space-y-6">
    <!-- Withdrawal Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Pending Withdrawals</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($pendingWithdrawals, 2) }}</dd>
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
                            <i class="fas fa-times text-red-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Rejected Withdrawals</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($rejectedWithdrawals, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Withdrawals List (cards, responsive) -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center">
                <i class="fas fa-list text-2xl text-tdfx-green-600"></i>
                <div class="ml-3">
                    <h3 class="text-xl font-bold text-gray-900">Withdrawal History</h3>
                    <p class="text-sm text-gray-600">Track your withdrawal transactions</p>
                </div>
            </div>
            <a href="{{ route('user.withdrawals.create') }}" class="btn-primary"><i class="fas fa-plus mr-2"></i>New Withdrawal</a>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($withdrawals->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($withdrawals as $withdrawal)
                    <div class="border rounded-xl p-4 hover:shadow transition">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                                    <i class="fas fa-arrow-up text-red-600"></i>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-semibold text-gray-900">{{ $withdrawal->trx_id }}</div>
                                    <div class="text-xs text-gray-500">{{ strtoupper($withdrawal->gateway) }}</div>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $withdrawal->status === 'completed' ? 'bg-green-100 text-green-800' : ($withdrawal->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">{{ ucfirst($withdrawal->status) }}</span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <div class="text-gray-500">Amount</div>
                                <div class="font-medium text-gray-900">${{ number_format($withdrawal->amount, 2) }} {{ $withdrawal->currency }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Method</div>
                                <div class="font-medium text-gray-900">{{ $withdrawal->payment_method ?? 'N/A' }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Date</div>
                                <div class="font-medium text-gray-900">{{ $withdrawal->created_at->format('M d, Y') }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Time</div>
                                <div class="font-medium text-gray-900">{{ $withdrawal->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('user.withdrawals.show', $withdrawal) }}" class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-sm"><i class="fas fa-eye mr-2"></i>View</a>
                            @if($withdrawal->status === 'pending')
                            <form action="{{ route('user.withdrawals.cancel', $withdrawal) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-gray-600 hover:bg-gray-700 text-sm" onclick="return confirm('Are you sure you want to cancel this withdrawal?')"><i class="fas fa-times mr-2"></i>Cancel</button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-arrow-up text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Withdrawals Yet</h3>
                    <p class="text-gray-500 mb-4">Start withdrawing your profits when you're ready to cash out.</p>
                    <a href="{{ route('user.withdrawals.create') }}" class="btn-primary"><i class="fas fa-plus mr-2"></i>Make First Withdrawal</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($withdrawals->hasPages())
    <div class="card">
        <div class="card-body">
            <div class="flex justify-center">
                {{ $withdrawals->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

