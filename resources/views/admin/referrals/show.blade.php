@extends('layouts.admin')

@section('title', 'TDFX - Referral Details')
@section('page-title', 'Referral Details')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Link Information</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Referrer</dt>
                            <dd class="text-sm text-gray-900">{{ $referral->referrer?->name }} (ID: {{ $referral->referrer_id }})</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Referred User</dt>
                            <dd class="text-sm text-gray-900">{{ $referral->referredUser?->name }} (ID: {{ $referral->referred_id }})</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="text-sm text-gray-900">{{ ucfirst($referral->status) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Level</dt>
                            <dd class="text-sm text-gray-900">{{ $referral->level ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Metrics</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Total Earned</dt>
                            <dd class="text-sm text-gray-900">${{ number_format((float)($referral->total_earned ?? 0), 2) }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Activated At</dt>
                            <dd class="text-sm text-gray-900">{{ optional($referral->activated_at)->format('M d, Y H:i') ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created</dt>
                            <dd class="text-sm text-gray-900">{{ optional($referral->created_at)->format('M d, Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Updated</dt>
                            <dd class="text-sm text-gray-900">{{ optional($referral->updated_at)->format('M d, Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.referrals.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Back</a>
                <a href="{{ route('admin.referrals.edit', $referral) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">Edit</a>
                <form method="POST" action="{{ route('admin.referrals.destroy', $referral) }}" class="inline" onsubmit="return confirm('Delete this referral link?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
