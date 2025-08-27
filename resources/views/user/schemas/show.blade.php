@extends('layouts.user')

@section('title', 'TDFX - ' . $schema->name)
@section('page-title', $schema->name)

@section('content')
<div class="space-y-6">
    <!-- Schema Header -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    @if($schema->featured)
                    <div class="bg-tdfx-green-600 text-white text-xs font-bold px-3 py-1 rounded-full">
                        <i class="fas fa-star mr-1"></i>Featured
                    </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $schema->name }}</h2>
                        <p class="text-gray-600">{{ $schema->description }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Your Balance</p>
                    <p class="text-2xl font-bold text-tdfx-green-600">${{ number_format($userBalance, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Schema Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Schema Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Investment Details -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Investment Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Investment Range</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">${{ number_format($schema->min_amount, 2) }} - ${{ number_format($schema->max_amount, 2) }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Profit Rate</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">{{ $schema->profit_percentage }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $schema->duration }} days</dd>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Profit Interval</dt>
                                <dd class="mt-1 text-lg font-semibold text-gray-900">Every {{ $schema->profit_interval }} hours</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Return</dt>
                                <dd class="mt-1 text-lg font-semibold text-tdfx-green-600">{{ $schema->total_return_percentage }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Closed Weekdays (No Profit)</dt>
                                @php($daysMap=['sun'=>'Sun','mon'=>'Mon','tue'=>'Tue','wed'=>'Wed','thu'=>'Thu','fri'=>'Fri','sat'=>'Sat'])
                                @php($cw = collect($schema->closed_weekdays ?? []))
                                <dd class="mt-1 text-sm text-gray-900">{{ $cw->isEmpty() ? 'None' : $cw->map(fn($d)=>$daysMap[$d] ?? strtoupper($d))->implode(', ') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Status</dt>
                                <dd class="mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $schema->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($schema->status) }}
                                    </span>
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schema Description -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">About This Plan</h3>
                    <div class="prose max-w-none">
                        <p class="text-gray-700">{{ $schema->description }}</p>
                        
                        @if($schema->features)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-2">Key Features:</h4>
                            <ul class="list-disc list-inside space-y-1 text-gray-700">
                                @foreach(json_decode($schema->features) as $feature)
                                <li>{{ $feature }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        
                        @if($schema->terms)
                        <div class="mt-4">
                            <h4 class="font-medium text-gray-900 mb-2">Terms & Conditions:</h4>
                            <p class="text-gray-700">{{ $schema->terms }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Investment Action Sidebar -->
        <div class="space-y-6">
            <!-- Investment Action -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Invest Now</h3>
                    
                    @if($currentInvestment)
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-blue-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h4 class="text-sm font-medium text-blue-800">Already Invested</h4>
                                    <p class="text-sm text-blue-700 mt-1">You have an active investment in this plan.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <a href="{{ route('user.investments.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                <i class="fas fa-chart-line mr-2"></i>View My Investment
                            </a>
                        </div>
                    @else
                        @if($userBalance >= $schema->min_amount)
                            <form action="{{ route('user.schemas.invest', $schema) }}" method="POST">
                                @csrf
                                <div class="space-y-4">
                                    <div>
                                        <label for="amount" class="block text-sm font-medium text-gray-700">Investment Amount</label>
                                        <div class="mt-1 relative">
                                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">$</span>
                                            <input type="number" name="amount" id="amount" step="0.01" required
                                                min="{{ $schema->min_amount }}" max="{{ $schema->max_amount }}"
                                                value="{{ $schema->min_amount }}"
                                                class="block w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                        </div>
                                        <p class="mt-1 text-xs text-gray-500">Min: ${{ number_format($schema->min_amount, 2) }} | Max: ${{ number_format($schema->max_amount, 2) }}</p>
                                    </div>
                                    
                                    <div class="bg-gray-50 rounded-md p-4">
                                        <h4 class="text-sm font-medium text-gray-900 mb-2">Investment Summary</h4>
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Amount:</span>
                                                <span class="font-medium" id="summaryAmount">${{ number_format($schema->min_amount, 2) }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Duration:</span>
                                                <span class="font-medium">{{ $schema->duration }} days</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500">Total Return:</span>
                                                <span class="font-medium text-tdfx-green-600">{{ $schema->total_return_percentage }}%</span>
                                            </div>
                                            <div class="flex justify-between border-t pt-2">
                                                <span class="text-gray-900 font-medium">Expected Profit:</span>
                                                <span class="text-tdfx-green-600 font-medium" id="summaryProfit">${{ number_format($schema->min_amount * ($schema->total_return_percentage / 100), 2) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="w-full bg-tdfx-green-600 text-white py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 transition-colors">
                                        <i class="fas fa-chart-line mr-2"></i>Invest Now
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="bg-red-50 border border-red-200 rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-triangle text-red-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-red-800">Insufficient Balance</h4>
                                        <p class="text-sm text-red-700 mt-1">You need at least ${{ number_format($schema->min_amount, 2) }} to invest in this plan.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 text-center">
                                <a href="{{ route('user.deposits.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                    <i class="fas fa-arrow-down mr-2"></i>Add Money
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Stats</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Min Investment:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($schema->min_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Max Investment:</span>
                            <span class="text-sm font-medium text-gray-900">${{ number_format($schema->max_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Profit Rate:</span>
                            <span class="text-sm font-medium text-tdfx-green-600">{{ $schema->profit_percentage }}%</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-sm text-gray-500">Duration:</span>
                            <span class="text-sm font-medium text-gray-900">{{ $schema->duration }} days</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Similar Plans -->
    @if($similarSchemas->count() > 0)
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Similar Investment Plans</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($similarSchemas as $similarSchema)
                <div class="border border-gray-200 rounded-lg p-4 hover:border-tdfx-green-300 transition-colors">
                    <h4 class="font-medium text-gray-900 mb-2">{{ $similarSchema->name }}</h4>
                    <p class="text-sm text-gray-500 mb-3">{{ Str::limit($similarSchema->description, 80) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-tdfx-green-600">{{ $similarSchema->profit_percentage }}%</span>
                        <a href="{{ route('user.schemas.show', $similarSchema) }}" class="text-sm text-tdfx-green-600 hover:text-tdfx-green-700">
                            View Details →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
// Update investment summary when amount changes
document.getElementById('amount').addEventListener('input', function() {
    const amount = parseFloat(this.value) || 0;
    const profitPercentage = {{ $schema->total_return_percentage }};
    
    document.getElementById('summaryAmount').textContent = '$' + amount.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    document.getElementById('summaryProfit').textContent = '$' + (amount * (profitPercentage / 100)).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
});
</script>
@endpush
@endsection
