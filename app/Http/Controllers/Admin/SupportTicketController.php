<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function index()
    {
        $query = SupportTicket::with(['user', 'assignedTo']);

        $filters = request()->only(['status', 'priority', 'category', 'user_id', 'assigned_to', 'date_from', 'date_to']);

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('priority')) {
            $query->where('priority', request('priority'));
        }

        if (request('category')) {
            $query->where('category', request('category'));
        }

        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        if (request('assigned_to')) {
            $query->where('assigned_to', request('assigned_to'));
        }

        if (request('date_from')) {
            $query->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $query->whereDate('created_at', '<=', request('date_to'));
        }

        $tickets = $query->orderBy('updated_at', 'desc')->paginate(20);

        $users = User::where('is_admin', false)->get();
        $staff = Staff::where('status', 'active')->get();
        $statuses = ['open', 'in_progress', 'waiting_user', 'resolved', 'closed'];
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $categories = ['general', 'technical', 'billing', 'investment', 'kyc', 'other'];

        return view('admin.tickets.index', compact('tickets', 'users', 'staff', 'statuses', 'priorities', 'categories', 'filters'));
    }

    public function create()
    {
        $users = User::where('is_admin', false)->get();
        $staff = Staff::where('status', 'active')->get();
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $categories = ['general', 'technical', 'billing', 'investment', 'kyc', 'other'];

        return view('admin.tickets.create', compact('users', 'staff', 'priorities', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'category' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,waiting_user,resolved,closed',
            'assigned_to' => 'nullable|exists:staff,id',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $ticket = SupportTicket::create([
            'user_id' => $validated['user_id'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => $validated['status'],
            'assigned_to' => $validated['assigned_to'],
            'admin_notes' => $validated['admin_notes'],
            'ticket_id' => 'TKT' . time() . rand(1000, 9999),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Support ticket created successfully.');
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['user', 'assignedTo', 'replies.user', 'replies.staff']);

        return view('admin.tickets.show', compact('ticket'));
    }

    public function edit(SupportTicket $ticket)
    {
        $users = User::where('is_admin', false)->get();
        $staff = Staff::where('status', 'active')->get();
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $categories = ['general', 'technical', 'billing', 'investment', 'kyc', 'other'];
        $statuses = ['open', 'in_progress', 'waiting_user', 'resolved', 'closed'];

        return view('admin.tickets.edit', compact('ticket', 'users', 'staff', 'priorities', 'categories', 'statuses'));
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,waiting_user,resolved,closed',
            'assigned_to' => 'nullable|exists:staff,id',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.tickets.show', $ticket)
            ->with('success', 'Support ticket updated successfully.');
    }

    public function destroy(SupportTicket $ticket)
    {
        // Delete associated replies
        $ticket->replies()->delete();
        
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Support ticket deleted successfully.');
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:5000',
            'internal' => 'nullable|boolean',
        ]);

        $reply = $ticket->replies()->create([
            'message' => $validated['message'],
            // Persist admin user id to satisfy not-null FK and keep author reference
            'user_id' => Auth::id(),
            'staff_id' => Auth::id(),
            'internal' => $validated['internal'] ?? false,
        ]);

        // Update ticket status based on reply
        $isInternal = (bool)($validated['internal'] ?? false);
        if (!$isInternal) {
            $ticket->update([
                'status' => 'waiting_user',
                'last_reply_at' => now()
            ]);
        } else {
            $ticket->update([
                'status' => 'in_progress',
                'last_reply_at' => now()
            ]);
        }

        return redirect()->back()
            ->with('success', 'Reply added successfully.');
    }

    public function assign(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:staff,id',
        ]);

        $ticket->update([
            'assigned_to' => $validated['assigned_to'],
            'status' => 'in_progress',
            'admin_notes' => 'Assigned to staff on ' . now()->format('Y-m-d H:i:s')
        ]);

        return redirect()->back()
            ->with('success', 'Ticket assigned successfully.');
    }

    public function close(SupportTicket $ticket)
    {
        if ($ticket->status === 'closed') {
            return redirect()->back()
                ->with('error', 'Ticket is already closed.');
        }

        $ticket->update([
            'status' => 'closed',
            'closed_at' => now(),
            'admin_notes' => 'Closed by admin on ' . now()->format('Y-m-d H:i:s')
        ]);

        return redirect()->back()
            ->with('success', 'Ticket closed successfully.');
    }

    public function reopen(SupportTicket $ticket)
    {
        if ($ticket->status !== 'closed') {
            return redirect()->back()
                ->with('error', 'Only closed tickets can be reopened.');
        }

        $ticket->update([
            'status' => 'open',
            'closed_at' => null,
            'admin_notes' => 'Reopened by admin on ' . now()->format('Y-m-d H:i:s')
        ]);

        return redirect()->back()
            ->with('success', 'Ticket reopened successfully.');
    }

    public function changePriority(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $ticket->update([
            'priority' => $validated['priority'],
            'admin_notes' => 'Priority changed to ' . ucfirst($validated['priority']) . ' on ' . now()->format('Y-m-d H:i:s')
        ]);

        return redirect()->back()
            ->with('success', 'Ticket priority updated successfully.');
    }

    public function changeStatus(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,waiting_user,resolved,closed',
        ]);

        $oldStatus = $ticket->status;
        $ticket->update([
            'status' => $validated['status'],
            'admin_notes' => 'Status changed from ' . ucfirst(str_replace('_', ' ', $oldStatus)) . ' to ' . ucfirst(str_replace('_', ' ', $validated['status'])) . ' on ' . now()->format('Y-m-d H:i:s')
        ]);

        // Set closed_at if status is closed
        if ($validated['status'] === 'closed') {
            $ticket->update(['closed_at' => now()]);
        } elseif ($oldStatus === 'closed') {
            $ticket->update(['closed_at' => null]);
        }

        return redirect()->back()
            ->with('success', 'Ticket status updated successfully.');
    }

    public function export(Request $request)
    {
        $tickets = SupportTicket::with(['user', 'assignedTo'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->priority, function ($query, $priority) {
                return $query->where('priority', $priority);
            })
            ->when($request->category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->assigned_to, function ($query, $assignedTo) {
                return $query->where('assigned_to', $assignedTo);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'support_tickets_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($tickets) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Ticket ID',
                'User',
                'Subject',
                'Category',
                'Priority',
                'Status',
                'Assigned To',
                'Created Date',
                'Last Reply',
                'Closed Date'
            ]);

            foreach ($tickets as $ticket) {
                fputcsv($file, [
                    $ticket->ticket_id,
                    $ticket->user->name,
                    $ticket->subject,
                    $ticket->category,
                    $ticket->priority,
                    $ticket->status,
                    $ticket->assignedTo ? $ticket->assignedTo->name : 'Unassigned',
                    $ticket->created_at->format('Y-m-d H:i:s'),
                    $ticket->last_reply_at ? $ticket->last_reply_at->format('Y-m-d H:i:s') : '',
                    $ticket->closed_at ? $ticket->closed_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
