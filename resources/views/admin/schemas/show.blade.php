@extends('layouts.admin')

@section('title', 'TDFX - Schema Details')
@section('page-title', 'Schema Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $schema->name }}</h3>
                    <p class="mt-1 text-sm text-gray-500">Schema ID: {{ $schema->id }} | Category: {{ ucfirst($schema->category) }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.schemas.edit', $schema) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.schemas.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Schema Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Information -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Schema Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $schema->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Category</label>
                            <p class="mt-1 text-sm text-gray-900">{{ ucfirst($schema->category) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Risk Level</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($schema->risk_level === 'low') bg-green-100 text-green-800
                                @elseif($schema->risk_level === 'medium') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($schema->risk_level) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Status</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($schema->status === 'active') bg-green-100 text-green-800
                                @elseif($schema->status === 'inactive') bg-gray-100 text-gray-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($schema->status) }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Featured</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($schema->featured) bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $schema->featured ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $schema->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Investment Parameters -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Investment Parameters</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Minimum Amount</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($schema->min_amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Maximum Amount</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($schema->max_amount, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Daily Profit Rate</label>
                            <p class="mt-1 text-2xl font-semibold text-tdfx-green-600">{{ $schema->daily_profit_rate ?? 'N/A' }}%</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Duration</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $schema->duration_days ?? 'N/A' }} days</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Capital Return</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($schema->capital_return) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $schema->capital_return ? 'Yes' : 'No' }}
                            </span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Profit Withdrawal</label>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($schema->profit_withdrawal) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ $schema->profit_withdrawal ? 'Allowed' : 'Not Allowed' }}
                            </span>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-500">Closed Weekdays (No Profit)</label>
                            @php($daysMap=['sun'=>'Sun','mon'=>'Mon','tue'=>'Tue','wed'=>'Wed','thu'=>'Thu','fri'=>'Fri','sat'=>'Sat'])
                            @php($cw = collect($schema->closed_weekdays ?? []))
                            <p class="mt-1 text-sm text-gray-900">
                                @if($cw->isEmpty())
                                    None
                                @else
                                    {{ $cw->map(fn($d)=>$daysMap[$d] ?? strtoupper($d))->implode(', ') }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Description</h4>
                    <p class="text-sm text-gray-700">{{ $schema->description }}</p>
                </div>
            </div>

            <!-- Terms and Conditions -->
            @if($schema->terms_conditions)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Terms and Conditions</h4>
                    <div class="prose prose-sm max-w-none">
                        <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $schema->terms_conditions }}</p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Investments -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Recent Investments</h4>
                    @if($schema->investments->count() > 0)
                        <div class="space-y-3">
                            @foreach($schema->investments->take(10) as $investment)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $investment->user->name ?? 'Unknown User' }}</p>
                                    <p class="text-xs text-gray-500">Status: {{ ucfirst($investment->status) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">${{ number_format($investment->amount, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $investment->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">No investments yet</p>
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
                        <form action="{{ route('admin.schemas.toggle-status', $schema) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                @if($schema->status === 'active')
                                    <i class="fas fa-pause mr-2"></i>Deactivate
                                @else
                                    <i class="fas fa-play mr-2"></i>Activate
                                @endif
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.schemas.toggle-featured', $schema) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                                @if($schema->featured)
                                    <i class="fas fa-star mr-2"></i>Unfeature
                                @else
                                    <i class="fas fa-star mr-2"></i>Mark as Featured
                                @endif
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Statistics</h4>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Investments</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['total_investments'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Active Investments</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ $statistics['active_investments'] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Amount</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_amount'], 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Total Profit Generated</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">${{ number_format($statistics['total_profit_generated'] ?? 0, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Completion Rate</label>
                            <p class="mt-1 text-2xl font-semibold text-gray-900">{{ number_format($statistics['completion_rate'], 1) }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Schema Image -->
            @if($schema->image)
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Schema Image</h4>
                    <img src="{{ Storage::url($schema->image) }}" alt="{{ $schema->name }}" class="w-full h-48 object-cover rounded-lg">
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
