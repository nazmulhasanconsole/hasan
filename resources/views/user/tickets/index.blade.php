@extends('layouts.user')

@section('title', 'TDFX - Support Tickets')
@section('page-title', 'Support Tickets')

@section('content')
<div class="space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-sm text-gray-500">Total Tickets</div>
            <div class="text-2xl font-bold text-gray-900">{{ (int)($totalTickets ?? 0) }}</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-sm text-gray-500">Open</div>
            <div class="text-2xl font-bold text-green-600">{{ (int)($openTickets ?? 0) }}</div>
        </div>
        <div class="bg-white shadow rounded-lg p-4">
            <div class="text-sm text-gray-500">Closed</div>
            <div class="text-2xl font-bold text-gray-900">{{ (int)($closedTickets ?? 0) }}</div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Your Tickets</h3>
                <a href="{{ Route::has('user.tickets.create') ? route('user.tickets.create') : '#' }}" class="btn-primary text-xs">New Ticket</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Ticket ID</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Subject</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-600">Status</th>
                            <th class="px-3 py-2 text-right font-medium text-gray-600">Updated</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($tickets as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 font-medium text-gray-900">{{ $t->ticket_id }}</td>
                            <td class="px-3 py-2">{{ $t->subject }}</td>
                            <td class="px-3 py-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $t->status === 'open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                            <td class="px-3 py-2 text-right">{{ optional($t->updated_at)->diffForHumans() }}</td>
                            <td class="px-3 py-2 text-right">
                                <a href="{{ Route::has('user.tickets.show') ? route('user.tickets.show', $t) : '#' }}" class="text-tdfx-green-600 hover:text-tdfx-green-700">View</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-3 py-6 text-center text-gray-500">No tickets yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if(is_object($tickets) && method_exists($tickets, 'hasPages') && $tickets->hasPages())
                <div class="mt-4">{{ $tickets->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection


