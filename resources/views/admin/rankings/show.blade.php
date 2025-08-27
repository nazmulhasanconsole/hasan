@extends('layouts.admin')

@section('title', 'TDFX - Ranking Details')
@section('page-title', 'Ranking Details')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Name</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Badge</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->badge ?: 'No badge' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Level</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->level }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $ranking->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($ranking->status) }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>
                
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Requirements</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Min Profit Required</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->min_profit_required ? number_format($ranking->min_profit_required, 8) : 'Not set' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Left Volume Required</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->left_volume_required ? number_format($ranking->left_volume_required, 8) : 'Not set' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Right Volume Required</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->right_volume_required ? number_format($ranking->right_volume_required, 8) : 'Not set' }}</dd>
                        </div>
                    </dl>
                </div>
                
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Bonus Configuration</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Bonus Mode</dt>
                            <dd class="text-sm text-gray-900">
                                @switch($ranking->bonus_mode)
                                    @case('fixed_amount')
                                        Fixed Amount
                                        @break
                                    @case('fixed_salary')
                                        Fixed Salary (Monthly)
                                        @break
                                    @case('profit_share')
                                        Company Profit Share
                                        @break
                                    @default
                                        {{ $ranking->bonus_mode }}
                                @endswitch
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Bonus Type</dt>
                            <dd class="text-sm text-gray-900">{{ ucfirst($ranking->bonus_type) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Bonus Amount</dt>
                            <dd class="text-sm text-gray-900">{{ number_format($ranking->bonus_amount, 2) }}</dd>
                        </div>
                        @if($ranking->salary_months)
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Salary Months</dt>
                            <dd class="text-sm text-gray-900">{{ $ranking->salary_months }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>
                
                @if($ranking->description)
                <div class="md:col-span-2">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Description</h3>
                    <p class="text-sm text-gray-900">{{ $ranking->description }}</p>
                </div>
                @endif
            </div>
            
            <div class="mt-8 flex justify-between items-center">
                <div class="flex space-x-3">
                    <a href="{{ route('admin.rankings.leaderboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-trophy mr-2"></i> Leaderboard
                    </a>
                    <a href="{{ route('admin.rankings.badges') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-medal mr-2"></i> Badges
                    </a>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.rankings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Back to Rankings</a>
                    <a href="{{ route('admin.rankings.edit', $ranking) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">Edit Ranking</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
