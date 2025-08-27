<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with(['role'])
            ->orderBy('name')
            ->paginate(20);

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        $roles = Role::where('status', 'active')->get();

        return view('admin.staff.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:staff',
            'username' => 'required|string|max:255|unique:staff',
            'phone' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|in:active,inactive,suspended',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if (isset($validated['permissions'])) {
            $validated['permissions'] = json_encode($validated['permissions']);
        }

        $staff = Staff::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'phone' => $validated['phone'],
            'role_id' => $validated['role_id'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
            'permissions' => $validated['permissions'] ?? [],
            'notes' => $validated['notes'],
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member created successfully.');
    }

    public function show(Staff $staff)
    {
        $staff->load(['role', 'assignedTickets']);

        $statistics = [
            'total_tickets_assigned' => $staff->assignedTickets->count(),
            'open_tickets' => $staff->assignedTickets->where('status', 'open')->count(),
            'in_progress_tickets' => $staff->assignedTickets->where('status', 'in_progress')->count(),
            'resolved_tickets' => $staff->assignedTickets->where('status', 'resolved')->count(),
        ];

        return view('admin.staff.show', compact('staff', 'statistics'));
    }

    public function edit(Staff $staff)
    {
        $roles = Role::where('status', 'active')->get();

        return view('admin.staff.edit', compact('staff', 'roles'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('staff')->ignore($staff->id)],
            'username' => ['required', 'string', 'max:255', Rule::unique('staff')->ignore($staff->id)],
            'phone' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:active,inactive,suspended',
            'permissions' => 'nullable|array',
            'permissions.*' => 'string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        if (isset($validated['permissions'])) {
            $validated['permissions'] = json_encode($validated['permissions']);
        }

        $staff->update($validated);

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        // Check if staff has assigned tickets
        if ($staff->assignedTickets()->whereIn('status', ['open', 'in_progress'])->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete staff member with active assigned tickets.');
        }

        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }

    public function changePassword(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $staff->update([
            'password' => Hash::make($validated['new_password'])
        ]);

        return redirect()->back()
            ->with('success', 'Password changed successfully.');
    }

    public function toggleStatus(Staff $staff)
    {
        $newStatus = $staff->status === 'active' ? 'inactive' : 'active';
        $staff->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Staff member activated successfully.' : 'Staff member deactivated successfully.';
        
        return redirect()->back()->with('success', $message);
    }

    public function suspend(Staff $staff)
    {
        $staff->update(['status' => 'suspended']);

        return redirect()->back()
            ->with('success', 'Staff member suspended successfully.');
    }

    public function activate(Staff $staff)
    {
        $staff->update(['status' => 'active']);

        return redirect()->back()
            ->with('success', 'Staff member activated successfully.');
    }

    public function updatePermissions(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'string|max:255',
        ]);

        $staff->update([
            'permissions' => json_encode($validated['permissions'])
        ]);

        return redirect()->back()
            ->with('success', 'Staff permissions updated successfully.');
    }

    public function performance(Staff $staff)
    {
        $staff->load(['assignedTickets' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        $monthlyStats = [];
        for ($i = 0; $i < 12; $i++) {
            $date = now()->subMonths($i);
            $month = $date->format('Y-m');
            
            $monthlyStats[$month] = [
                'total_tickets' => $staff->assignedTickets()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'resolved_tickets' => $staff->assignedTickets()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->where('status', 'resolved')
                    ->count(),
                'avg_resolution_time' => $staff->assignedTickets()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->where('status', 'resolved')
                    ->whereNotNull('closed_at')
                    ->avg(DB::raw('TIMESTAMPDIFF(HOUR, created_at, closed_at)')) ?? 0,
            ];
        }

        return view('admin.staff.performance', compact('staff', 'monthlyStats'));
    }

    public function export()
    {
        $staff = Staff::with(['role'])->get();

        $filename = 'staff_members_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($staff) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Name',
                'Email',
                'Username',
                'Role',
                'Phone',
                'Status',
                'Created Date',
                'Last Login'
            ]);

            foreach ($staff as $member) {
                fputcsv($file, [
                    $member->name,
                    $member->email,
                    $member->username,
                    $member->role->name ?? 'No Role',
                    $member->phone,
                    $member->status,
                    $member->created_at->format('Y-m-d H:i:s'),
                    $member->last_login_at ? $member->last_login_at->format('Y-m-d H:i:s') : 'Never'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
