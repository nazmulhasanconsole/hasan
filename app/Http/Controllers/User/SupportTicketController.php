<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportTicket;
use App\Models\TicketReply;

class SupportTicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $tickets = $user->supportTickets()
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        $openTickets = $user->supportTickets()->where('status', 'open')->count();
        $closedTickets = $user->supportTickets()->where('status', 'closed')->count();
        $totalTickets = $user->supportTickets()->count();

        return view('user.tickets.index', compact(
            'tickets',
            'openTickets',
            'closedTickets',
            'totalTickets'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        
        return view('user.tickets.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
            'category' => ['required', 'string', 'in:general,technical,financial,kyc,other'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:2048'],
        ]);

        // Create support ticket
        $ticket = SupportTicket::create([
            'ticket_id' => 'TKT-' . time() . '-' . $user->id,
            'user_id' => $user->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'category' => $request->category,
            'status' => 'open',
        ]);

        return redirect()->route('user.tickets.show', $ticket)
            ->with('success', 'Support ticket created successfully! Our team will respond within 24 hours.');
    }

    public function show(SupportTicket $ticket)
    {
        $user = Auth::user();
        
        if ($ticket->user_id !== $user->id) {
            abort(403);
        }

        $ticket->load(['replies.user']);
        
        return view('user.tickets.show', compact('ticket'));
    }

    public function edit(SupportTicket $ticket)
    {
        $user = Auth::user();
        
        if ($ticket->user_id !== $user->id) {
            abort(403);
        }

        if ($ticket->status !== 'open') {
            return redirect()->route('user.tickets.show', $ticket)
                ->with('info', 'Only open tickets can be edited.');
        }

        return view('user.tickets.edit', compact('ticket'));
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $user = Auth::user();
        
        if ($ticket->user_id !== $user->id) {
            abort(403);
        }

        if ($ticket->status !== 'open') {
            return redirect()->route('user.tickets.show', $ticket)
                ->with('info', 'Only open tickets can be updated.');
        }

        $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
            'priority' => ['required', 'string', 'in:low,medium,high,urgent'],
            'category' => ['required', 'string', 'in:general,technical,financial,kyc,other'],
        ]);

        $ticket->update([
            'subject' => $request->subject,
            'message' => $request->message,
            'priority' => $request->priority,
            'category' => $request->category,
            'updated_at' => now(),
        ]);

        return redirect()->route('user.tickets.show', $ticket)
            ->with('success', 'Support ticket updated successfully!');
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $user = Auth::user();
        
        if ($ticket->user_id !== $user->id) {
            abort(403);
        }

        if ($ticket->status === 'closed') {
            return redirect()->route('user.tickets.show', $ticket)
                ->with('info', 'Cannot reply to closed tickets.');
        }

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        // Create reply
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $request->message,
            'is_admin_reply' => false,
        ]);

        // Update ticket status to open if it was closed
        if ($ticket->status === 'closed') {
            $ticket->update(['status' => 'open']);
        }

        // Update ticket's updated_at timestamp
        $ticket->touch();

        return redirect()->route('user.tickets.show', $ticket)
            ->with('success', 'Reply sent successfully!');
    }

    public function close(SupportTicket $ticket)
    {
        $user = Auth::user();
        
        if ($ticket->user_id !== $user->id) {
            abort(403);
        }

        if ($ticket->status === 'closed') {
            return redirect()->route('user.tickets.show', $ticket)
                ->with('info', 'Ticket is already closed.');
        }

        $ticket->update([
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return redirect()->route('user.tickets.index')
            ->with('success', 'Support ticket closed successfully.');
    }

    public function reopen(SupportTicket $ticket)
    {
        $user = Auth::user();
        
        if ($ticket->user_id !== $user->id) {
            abort(403);
        }

        if ($ticket->status !== 'closed') {
            return redirect()->route('user.tickets.show', $ticket)
                ->with('info', 'Ticket is not closed.');
        }

        $ticket->update([
            'status' => 'open',
            'closed_at' => null,
        ]);

        return redirect()->route('user.tickets.show', $ticket)
            ->with('success', 'Support ticket reopened successfully.');
    }
}
