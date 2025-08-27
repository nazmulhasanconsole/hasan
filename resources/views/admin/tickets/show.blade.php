@extends('layouts.admin')

@section('title', 'Admin - Ticket Details')
@section('page-title', 'Ticket Details')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-start justify-between">
                <div>
                    <div class="text-sm text-gray-500">Ticket ID</div>
                    <div class="text-xl font-semibold text-gray-900">{{ $ticket->ticket_id }}</div>
                    <div class="text-sm text-gray-500 mt-1">User: {{ optional($ticket->user)->name }} (ID: {{ $ticket->user_id }})</div>
                </div>
                <div class="space-x-2">
                    <form action="{{ Route::has('admin.tickets.close') ? route('admin.tickets.close', $ticket) : '#' }}" method="POST" class="inline">
                        @csrf
                        <button class="btn-secondary" type="submit">Close</button>
                    </form>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 sm:grid-cols-4 gap-3">
                <div class="p-3 bg-gray-50 rounded">
                    <div class="text-xs text-gray-500">Status</div>
                    <div class="text-sm font-semibold text-gray-900">{{ ucfirst(str_replace('_',' ', $ticket->status)) }}</div>
                </div>
                <div class="p-3 bg-gray-50 rounded">
                    <div class="text-xs text-gray-500">Priority</div>
                    <div class="text-sm font-semibold text-gray-900">{{ ucfirst($ticket->priority) }}</div>
                </div>
                <div class="p-3 bg-gray-50 rounded">
                    <div class="text-xs text-gray-500">Category</div>
                    <div class="text-sm font-semibold text-gray-900">{{ ucfirst($ticket->category) }}</div>
                </div>
                <div class="p-3 bg-gray-50 rounded">
                    <div class="text-xs text-gray-500">Assigned To</div>
                    <div class="text-sm font-semibold text-gray-900">{{ optional($ticket->assignedTo)->name ?? 'Unassigned' }}</div>
                </div>
            </div>

            <div class="mt-4">
                <div class="text-sm text-gray-500">Subject</div>
                <div class="text-base font-semibold text-gray-900">{{ $ticket->subject }}</div>
                <div class="mt-2 text-sm text-gray-700 whitespace-pre-line">{{ $ticket->message }}</div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Replies</h3>
            <div class="space-y-4">
                @forelse($ticket->replies as $reply)
                <div class="border rounded p-3">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            {{ optional($reply->staff)->name ?? optional($reply->user)->name ?? 'System' }}
                            <span class="text-xs text-gray-400">• {{ optional($reply->created_at)->diffForHumans() }}</span>
                        </div>
                        @if($reply->internal)
                        <span class="text-xs px-2 py-0.5 rounded bg-yellow-100 text-yellow-800">Internal</span>
                        @endif
                    </div>
                    <div class="mt-2 text-sm text-gray-800 whitespace-pre-line">{{ $reply->message }}</div>
                </div>
                @empty
                <div class="text-sm text-gray-500">No replies yet.</div>
                @endforelse
            </div>

            <form action="{{ Route::has('admin.tickets.reply') ? route('admin.tickets.reply', $ticket) : '#' }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="form-label text-sm font-medium text-gray-700">Reply</label>
                    <textarea name="message" rows="4" class="form-textarea w-full" required></textarea>
                </div>
                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center text-sm text-gray-700">
                        <input type="checkbox" name="internal" value="1" class="mr-2"> Internal reply
                    </label>
                    <button class="btn-primary" type="submit">Send Reply</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


