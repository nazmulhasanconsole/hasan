@extends('layouts.admin')

@section('title', 'TDFX - Referrals Overview')
@section('page-title', 'Referrals Overview')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Referral Overview</h3>
                    <p class="mt-1 text-sm text-gray-500">Aggregated data per user.</p>
                </div>
                <a href="{{ route('admin.referrals.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-link mr-2"></i> Referral Links
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            @include('admin.referrals.partials.overview-table', ['referrals' => $referrals])
        </div>
    </div>
</div>
@endsection


