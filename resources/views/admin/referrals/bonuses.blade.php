@extends('layouts.admin')

@section('title', 'Admin - Referral Bonuses')
@section('page-title', 'Referral Bonuses')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Bonuses</h3>
            <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <select name="user_id" class="form-select">
                    <option value="">All Users</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" @selected(($filters['user_id'] ?? null) == $u->id)>{{ $u->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="date_from" class="form-input" value="{{ $filters['date_from'] ?? '' }}"/>
                <input type="date" name="date_to" class="form-input" value="{{ $filters['date_to'] ?? '' }}"/>
                <button class="btn-primary">Filter</button>
            </form>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">TXN</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @forelse($bonuses as $b)
                        <tr class="odd:bg-white even:bg-gray-50">
                            <td class="px-3 py-2 text-sm font-medium">{{ $b->trx_id ?? '-' }}</td>
                            <td class="px-3 py-2 text-sm">{{ $b->user->name ?? 'N/A' }}</td>
                            <td class="px-3 py-2 text-sm text-tdfx-green-600">${{ number_format($b->amount ?? 0, 2) }}</td>
                            <td class="px-3 py-2 text-xs text-gray-700">{{ $b->description }}</td>
                            <td class="px-3 py-2 text-xs">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $b->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ ucfirst($b->status) }}</span>
                            </td>
                            <td class="px-3 py-2 text-xs">{{ optional($b->created_at)->format('M d, Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">No bonuses found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $bonuses->links() }}</div>
        </div>
    </div>
</div>
@endsection


