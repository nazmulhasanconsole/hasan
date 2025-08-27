@extends('layouts.admin')

@section('title', 'Admin - Referral Tree')
@section('page-title', 'Referral Tree')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Global Referral Tree</h3>
            <p class="text-sm text-gray-500">Root users with no sponsor and their downlines.</p>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            @if(!empty($referralTree))
                <div class="space-y-4">
                    @foreach($referralTree as $root)
                        <div class="border rounded-lg">
                            <div class="px-4 py-3 bg-gray-50 flex items-center justify-between">
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">{{ $root['user']->name }} (ID: {{ $root['user']->id }})</div>
                                    <div class="text-xs text-gray-500">Joined: {{ optional($root['user']->created_at)->format('M d, Y') }}</div>
                                </div>
                                <div class="text-xs text-gray-500">Level 0</div>
                            </div>
                            <div class="p-4">
                                @include('admin.referrals.partials.tree-node', ['nodes' => $root['children'], 'level' => 1])
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10 text-gray-500">No referral data available.</div>
            @endif
        </div>
    </div>
</div>
@endsection


