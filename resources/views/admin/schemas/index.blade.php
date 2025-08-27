@extends('layouts.admin')

@section('title', 'TDFX - Investment Schema Management')
@section('page-title', 'Investment Schema Management')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Investment Schemas</h3>
                    <p class="mt-1 text-sm text-gray-500">Manage investment plans and their configurations.</p>
                </div>
                <a href="{{ route('admin.schemas.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                    <i class="fas fa-plus mr-2"></i>Add Schema
                </a>
            </div>
        </div>
    </div>

    <!-- Schemas Grid -->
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
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                            @if($schema->status === 'active') bg-green-100 text-green-800
                            @elseif($schema->status === 'inactive') bg-gray-100 text-gray-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($schema->status) }}
                        </span>
                    </div>
                </div>
                
                <p class="text-sm text-gray-600 mb-4">{{ Str::limit($schema->description, 100) }}</p>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Daily Profit:</span>
                        <span class="font-medium text-tdfx-green-600">{{ $schema->daily_profit_rate ?? 'N/A' }}%</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Duration:</span>
                        <span class="font-medium">{{ $schema->duration_days ?? 'N/A' }} days</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Min Amount:</span>
                        <span class="font-medium">${{ number_format($schema->min_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Max Amount:</span>
                        <span class="font-medium">${{ number_format($schema->max_amount, 2) }}</span>
                    </div>
                </div>
                
                <div class="border-t pt-4">
                    <div class="flex justify-between text-sm text-gray-500 mb-2">
                        <span>Total Investments:</span>
                        <span>{{ $schema->investments_count ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-500 mb-2">
                        <span>Active Investments:</span>
                        <span>{{ $schema->active_investments_count ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Total Volume:</span>
                        <span>${{ number_format($schema->investments_sum_amount ?? 0, 2) }}</span>
                    </div>
                </div>
                
                <div class="mt-4 flex space-x-2">
                    <a href="{{ route('admin.schemas.show', $schema) }}" class="flex-1 bg-tdfx-green-600 text-white text-center py-2 px-4 rounded-md hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 text-sm">
                        <i class="fas fa-eye mr-1"></i>View
                    </a>
                    <a href="{{ route('admin.schemas.edit', $schema) }}" class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 text-sm">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </a>
                </div>
                
                <div class="mt-3 flex space-x-2">
                    <form action="{{ route('admin.schemas.toggle-status', $schema) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full bg-gray-600 text-white py-2 px-4 rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 text-sm">
                            @if($schema->status === 'active')
                                <i class="fas fa-pause mr-1"></i>Deactivate
                            @else
                                <i class="fas fa-play mr-1"></i>Activate
                            @endif
                        </button>
                    </form>
                    <form action="{{ route('admin.schemas.toggle-featured', $schema) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full {{ $schema->featured ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-purple-600 hover:bg-purple-700' }} text-white py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500 text-sm">
                            @if($schema->featured)
                                <i class="fas fa-star mr-1"></i>Unfeature
                            @else
                                <i class="fas fa-star mr-1"></i>Feature
                            @endif
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="text-center py-12">
                <i class="fas fa-chart-line text-4xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No investment schemas found</h3>
                <p class="text-gray-500">Get started by creating your first investment schema.</p>
                <div class="mt-6">
                    <a href="{{ route('admin.schemas.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-plus mr-2"></i>Add Schema
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($schemas->hasPages())
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            {{ $schemas->links() }}
        </div>
    </div>
    @endif
</div>
@endsection
