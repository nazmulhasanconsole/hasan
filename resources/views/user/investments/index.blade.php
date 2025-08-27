@extends('layouts.user')

@section('title', 'TDFX - My Investments')
@section('page-title', 'My Investments')

@section('content')
<div class="space-y-6">
    <!-- Investment Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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

        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-play-circle text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Active Investments</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($activeInvestments, 2) }}</dd>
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
                            <i class="fas fa-dollar-sign text-tdfx-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Profit</dt>
                            <dd class="text-2xl font-bold text-gray-900">${{ number_format($totalProfit, 2) }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Investments List (cards, responsive) -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center">
                <i class="fas fa-list text-2xl text-tdfx-green-600"></i>
                <div class="ml-3">
                    <h3 class="text-xl font-bold text-gray-900">Investment History</h3>
                    <p class="text-sm text-gray-600">Track your investment performance</p>
                </div>
            </div>
            <a href="{{ route('user.schemas.index') }}" class="btn-primary"><i class="fas fa-plus mr-2"></i>New Investment</a>
        </div>
        <div class="px-4 py-5 sm:p-6">
            @if($investments->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach($investments as $investment)
                    <div class="border rounded-xl p-4 hover:shadow transition">
                        <div class="flex items-start justify-between">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-tdfx-green-100 flex items-center justify-center">
                                    <i class="fas fa-chart-line text-tdfx-green-600"></i>
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-semibold text-gray-900">{{ $investment->schema->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $investment->trx_id }}</div>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $investment->status === 'active' ? 'bg-green-100 text-green-800' : ($investment->status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-yellow-100 text-yellow-800') }}">{{ ucfirst($investment->status) }}</span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <div class="text-gray-500">Amount</div>
                                <div class="font-medium text-gray-900">${{ number_format($investment->amount, 2) }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Profit</div>
                                <div class="font-medium text-tdfx-green-600">${{ number_format($investment->profit_earned, 2) }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Started</div>
                                <div class="font-medium text-gray-900">{{ $investment->started_at->format('M d, Y') }}</div>
                            </div>
                            <div>
                                <div class="text-gray-500">Days</div>
                                <div class="font-medium text-gray-900">{{ $investment->days_running }}</div>
                            </div>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('user.investments.show', $investment) }}" class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-sm"><i class="fas fa-eye mr-2"></i>View</a>
                            @if($investment->status === 'active')
                            <form action="{{ route('user.investments.cancel', $investment) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-gray-600 hover:bg-gray-700 text-sm" onclick="return confirm('Are you sure you want to cancel this investment?')"><i class="fas fa-times mr-2"></i>Cancel</button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Investments Yet</h3>
                    <p class="text-gray-500 mb-4">Start your investment journey by choosing from our available plans.</p>
                    <a href="{{ route('user.schemas.index') }}" class="btn-primary"><i class="fas fa-plus mr-2"></i>Start Investing</a>
                </div>
            @endif
        </div>
    </div>

    <!-- Pagination -->
    @if($investments->hasPages())
    <div class="card">
        <div class="card-body">
            <div class="flex justify-center">
                {{ $investments->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
