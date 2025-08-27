@extends('layouts.user')

@section('title', 'TDFX - Investment Plans')
@section('page-title', 'Investment Plans')

@section('content')
<div class="space-y-6">
    <!-- Header + Search (responsive) -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-center">
                <div class="lg:col-span-2">
                    <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Available Investment Plans</h2>
                    <p class="mt-1 text-sm text-gray-600">Choose from our carefully selected investment opportunities</p>
                </div>
                <div class="lg:col-span-1">
                    <div class="flex lg:justify-end">
                        <div class="rounded-xl px-4 py-3 bg-tdfx-green-50 border border-tdfx-green-200 w-full lg:w-auto text-center">
                            <p class="text-xs text-tdfx-green-700">Your Balance</p>
                            <p class="text-xl lg:text-2xl font-extrabold text-tdfx-green-700">${{ number_format($userBalance, 2) }}</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-3">
                    <label for="search" class="sr-only">Search plans</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" id="search" placeholder="Search plans by name, min/max, duration..." class="form-input pl-10 w-full" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Investment Plans Grid (Admin-like style) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($schemas as $schema)
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-medium text-gray-900">{{ $schema->name }}</h4>
                    <div class="flex space-x-2">
                        @if($schema->featured)
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-star mr-1"></i>Featured
                            </span>
                        @endif
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                    </div>
                </div>
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($schema->description, 160) }}</p>

                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Daily Profit:</span>
                        <span class="font-medium text-tdfx-green-600">{{ number_format((float) $schema->profit_percentage, 4) }}%</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Duration:</span>
                        <span class="font-medium">{{ $schema->duration }} days</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Min Amount:</span>
                        <span class="font-medium">${{ number_format($schema->min_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Max Amount:</span>
                        <span class="font-medium">${{ number_format($schema->max_amount, 2) }}</span>
                    </div>
                    <div class="text-sm">
                        <span class="text-gray-500">Closed Weekdays:</span>
                        @php($daysMap=['sun'=>'Sun','mon'=>'Mon','tue'=>'Tue','wed'=>'Wed','thu'=>'Thu','fri'=>'Fri','sat'=>'Sat'])
                        @php($cw = collect($schema->closed_weekdays ?? []))
                        <span class="font-medium">{{ $cw->isEmpty() ? 'None' : $cw->map(fn($d)=>$daysMap[$d] ?? strtoupper($d))->implode(', ') }}</span>
                    </div>
                </div>

                <hr class="my-4" />
                <div class="flex justify-between text-sm text-gray-500 mb-2">
                    <span>Profit Interval:</span>
                    <span>Every {{ $schema->profit_interval }} hrs</span>
                </div>
                <div class="flex justify-between text-sm text-gray-500 mb-4">
                    <span>Total Return:</span>
                    <span>{{ $schema->total_return_percentage }}%</span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('user.schemas.show', $schema) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-sm">
                        <i class="fas fa-eye mr-2"></i>View
                    </a>
                    @if(in_array($schema->id, $userInvestments))
                        <div class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-gray-200 text-gray-700 text-sm">
                            <i class="fas fa-check-circle mr-2"></i>Invested
                        </div>
                    @else
                        <a href="{{ route('user.schemas.show', $schema) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-md text-white bg-blue-600 hover:bg-blue-700 text-sm">
                            <i class="fas fa-shopping-cart mr-2"></i>Buy Now
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="card">
                <div class="card-body text-center py-12">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Investment Plans Available</h3>
                    <p class="text-gray-500 mb-4">There are currently no investment plans available. Please check back later.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(method_exists($schemas, 'hasPages') && $schemas->hasPages())
    <div class="card">
        <div class="card-body">
            <div class="flex justify-center">
                @if(method_exists($schemas, 'links'))
                    {{ $schemas->links() }}
                @endif
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
