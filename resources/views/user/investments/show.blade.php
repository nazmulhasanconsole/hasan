@extends('layouts.user')

@section('title', 'TDFX - Investment Details')
@section('page-title', 'Investment Details')

@section('content')
<div class="space-y-6">
    <!-- Investment Header -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="h-16 w-16 rounded-full bg-tdfx-green-100 flex items-center justify-center">
                        <i class="fas fa-chart-line text-3xl text-tdfx-green-600"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $investment->schema->name }}</h2>
                        <p class="text-gray-600">Transaction ID: {{ $investment->trx_id }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Status</p>
                    @if($investment->status === 'active')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-play-circle mr-1"></i>Active
                        </span>
                    @elseif($investment->status === 'completed')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-check-circle mr-1"></i>Completed
                        </span>
                    @elseif($investment->status === 'cancelled')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>Cancelled
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                            {{ ucfirst($investment->status) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Investment Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Investment Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Investment Overview -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Investment Overview</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Investment Amount</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($investment->amount, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Profit Rate</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">{{ $investment->schema->profit_percentage }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $investment->schema->duration }} days</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Profit Interval</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">Every {{ $investment->schema->profit_interval }} hours</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Return</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">{{ $investment->schema->total_return_percentage }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Capital Returned</dt>
                                <dd class="mt-1">
                                    @if($investment->capital_returned)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check mr-1"></i>Yes
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            <i class="fas fa-clock mr-1"></i>No
                                        </span>
                                    @endif
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profit Details -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Profit Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Profit Earned</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">${{ number_format($investment->profit_earned, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Profit</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">${{ number_format($investment->total_profit, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Profit Count</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $investment->profit_count }}</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Started At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $investment->started_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @if($investment->next_profit_at)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Next Profit</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $investment->next_profit_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @endif
                            @if($investment->completed_at)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Completed At</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $investment->completed_at->format('M d, Y H:i') }}</dd>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schema Information -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Investment Plan Details</h3>
                    <div class="prose max-w-none">
                        <p class="text-gray-700">{{ $investment->schema->description }}</p>
                        <div class="mt-3 text-sm text-gray-700">
                            <div class="font-medium text-gray-900 mb-1">Closed Weekdays (No Profit):</div>
                            @php($daysMap=['sun'=>'Sun','mon'=>'Mon','tue'=>'Tue','wed'=>'Wed','thu'=>'Thu','fri'=>'Fri','sat'=>'Sat'])
                            @php($cw = collect($investment->schema->closed_weekdays ?? []))
                            <p>{{ $cw->isEmpty() ? 'None' : $cw->map(fn($d)=>$daysMap[$d] ?? strtoupper($d))->implode(', ') }}</p>
                        </div>
                        
                        @if($investment->schema->features)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-2">Key Features:</h4>
                            <ul class="list-disc list-inside space-y-1 text-gray-700">
                                @foreach(json_decode($investment->schema->features) as $feature)
                                <li>{{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        @if($investment->schema->terms)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-2">Terms & Conditions:</h4>
                            <p class="text-gray-700">{{ $investment->schema->terms }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Investment Actions Sidebar -->
        <div class="space-y-6">
            <!-- Investment Actions -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Actions</h3>
                    
                    @if($investment->status === 'active')
                        <div class="space-y-3">
                            <form action="{{ route('user.investments.cancel', $investment) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors" onclick="return confirm('Are you sure you want to cancel this investment? This action cannot be undone.')">
                                    <i class="fas fa-times mr-2"></i>Cancel Investment
                                </button>
                            </form>
                            
                            <a href="{{ route('user.schemas.index') }}" class="block w-full text-center bg-tdfx-green-600 text-white py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                                <i class="fas fa-plus mr-2"></i>New Investment
                            </a>
                        </div>
                    @else
                        <div class="text-center">
                            <a href="{{ route('user.schemas.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                <i class="fas fa-plus mr-2"></i>New Investment
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Stats</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Investment Amount:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($investment->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Profit Rate:</span>
                            <span class="text-sm font-medium text-tdfx-green-600">{{ $investment->schema->profit_percentage }}%</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Duration:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $investment->schema->duration }} days</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Profit Earned:</span>
                            <span class="text-sm font-medium text-tdfx-green-600">${{ number_format($investment->profit_earned, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Investments -->
    <div class="text-center">
        <a href="{{ route('user.investments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
            <i class="fas fa-arrow-left mr-2"></i>Back to Investments
        </a>
    </div>
</div>
@endsection
