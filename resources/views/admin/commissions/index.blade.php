@extends('layouts.admin')

@section('title', 'Admin - Commission Schemes')
@section('page-title', 'Commission Schemes')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">All Schemes</h3>
            <a href="{{ route('admin.commissions.create') }}" class="btn-primary">Create</a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Type</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Name</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Level</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Mode</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Value</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-3 py-2"></th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse($schemes as $s)
                    <tr class="odd:bg-white even:bg-gray-50">
                        <td class="px-3 py-2 text-sm font-medium">{{ ucfirst($s->type) }}</td>
                        <td class="px-3 py-2 text-sm">{{ $s->name }}</td>
                        <td class="px-3 py-2 text-sm">{{ $s->level }}</td>
                        <td class="px-3 py-2 text-xs">{{ ucfirst($s->mode) }}</td>
                        <td class="px-3 py-2 text-xs">{{ rtrim(rtrim(number_format($s->value, 2), '0'), '.') }}@if($s->mode==='percentage')%@endif</td>
                        <td class="px-3 py-2 text-xs">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $s->status==='active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ ucfirst($s->status) }}</span>
                        </td>
                        <td class="px-3 py-2 text-right">
                            <div class="flex gap-2 justify-end">
                                <a href="{{ route('admin.commissions.edit', $s) }}" class="btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.commissions.toggle', $s) }}" method="POST">@csrf<button class="btn-secondary btn-sm" type="submit">{{ $s->status==='active' ? 'Deactivate' : 'Activate' }}</button></form>
                                <form action="{{ route('admin.commissions.destroy', $s) }}" method="POST" onsubmit="return confirm('Delete scheme?')">@csrf @method('DELETE')<button class="btn-danger btn-sm" type="submit">Delete</button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-3 py-6 text-center text-gray-500">No schemes found.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $schemes->links() }}</div>
        </div>
    </div>
</div>
@endsection


