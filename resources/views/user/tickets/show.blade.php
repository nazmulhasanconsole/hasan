@extends('layouts.user')

@section('title', 'TDFX - Ticket '.$ticket->ticket_id)
@section('page-title', 'Ticket #'.$ticket->ticket_id)

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">{{ $ticket->subject }}</h3>
                    <p class="text-sm text-gray-500">Created {{ $ticket->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-1 rounded text-xs font-medium bg-gray-100">Status: {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</span>
                    <span class="px-2 py-1 rounded text-xs font-medium bg-gray-100">Priority: {{ ucfirst($ticket->priority) }}</span>
                    <span class="px-2 py-1 rounded text-xs font-medium bg-gray-100">Category: {{ ucfirst($ticket->category) }}</span>
                </div>
            </div>

            <div class="mt-4 prose max-w-none">
                <p class="whitespace-pre-line">{{ $ticket->message }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h4 class="text-base font-semibold text-gray-900">Replies</h4>
            <div class="mt-4 space-y-4">
                @forelse($ticket->replies as $reply)
                    <div class="border rounded p-3 {{ $reply->is_admin_reply ? 'bg-indigo-50/40' : 'bg-gray-50' }}">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700">
                                {{ $reply->is_admin_reply ? ($reply->staff?->name ?? 'Admin') : ($reply->user?->name ?? 'You') }}
                            </div>
                            <div class="text-xs text-gray-500">{{ $reply->created_at->format('Y-m-d H:i') }}</div>
                        </div>
                        <div class="mt-2 text-gray-800 whitespace-pre-line">{{ $reply->message }}</div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No replies yet.</p>
                @endforelse
            </div>

            @if($ticket->status !== 'closed')
            <form action="{{ route('user.tickets.reply', $ticket) }}" method="POST" class="mt-6 space-y-3">
                @csrf
                <label class="form-label text-sm font-medium text-gray-700">Add a reply</label>
                <textarea name="message" rows="4" class="form-textarea w-full" required placeholder="Write your message..."></textarea>
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('user.tickets.index') }}" class="btn-secondary">Back</a>
                    <button type="submit" class="btn-primary">Send Reply</button>
                </div>
            </form>
            @else
                <div class="mt-6 flex items-center justify-between">
                    <span class="text-sm text-gray-500">This ticket is closed.</span>
                    <form action="{{ route('user.tickets.reopen', $ticket) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn-secondary">Reopen</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection


