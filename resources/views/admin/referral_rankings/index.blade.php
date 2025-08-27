@extends('layouts.admin')

@section('title', 'Admin - Referral Rankings')
@section('page-title', 'Referral Rankings')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">All Rankings</h3>
            <a href="{{ route('admin.referral-rankings.create') }}" class="btn-primary">Create</a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Level</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Requirements</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Bonus</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse($rankings as $r)
                    <tr class="odd:bg-white even:bg-gray-50">
                        <td class="px-3 py-2 text-sm font-medium">{{ $r->level }}</td>
                        <td class="px-3 py-2 text-sm">{{ $r->name }}</td>
                        <td class="px-3 py-2 text-xs text-gray-700">Active: {{ $r->required_active_referrals }} · Volume: {{ number_format($r->required_volume, 2) }}</td>
                        <td class="px-3 py-2 text-xs">{{ ucfirst($r->bonus_type) }}: {{ rtrim(rtrim(number_format($r->bonus_value, 2), '0'), '.') }}@if($r->bonus_type==='percentage')%@endif</td>
                        <td class="px-3 py-2 text-xs">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $r->status==='active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ ucfirst($r->status) }}</span>
                        </td>
                        <td class="px-3 py-2 text-right">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route('admin.referral-rankings.edit', $r) }}" class="btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.referral-rankings.toggle', $r) }}" method="POST">@csrf<button class="btn-secondary btn-sm" type="submit">{{ $r->status==='active' ? 'Deactivate' : 'Activate' }}</button></form>
                                <form action="{{ route('admin.referral-rankings.destroy', $r) }}" method="POST" onsubmit="return confirm('Delete ranking?')">@csrf @method('DELETE')<button class="btn-danger btn-sm" type="submit">Delete</button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">No rankings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $rankings->links() }}</div>
        </div>
    </div>
</div>
@endsection


