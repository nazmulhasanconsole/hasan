<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Staff;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('staff')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = $this->getAvailablePermissions();

        return view('admin.roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'required|array',
            'permissions.*' => 'string|max:255',
            'status' => 'required|in:active,inactive',
            'is_system' => 'boolean',
        ]);

        $validated['is_system'] = $validated['is_system'] ?? false;

        Role::create($validated);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role created successfully.');
    }

    public function show(Role $role)
    {
        $role->load(['staff']);

        return view('admin.roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        if ($role->is_system) {
            return redirect()->back()
                ->with('error', 'System roles cannot be edited.');
        }

        $permissions = $this->getAvailablePermissions();

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->is_system) {
            return redirect()->back()
                ->with('error', 'System roles cannot be modified.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:1000',
            'permissions' => 'required|array',
            'permissions.*' => 'string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        $role->update($validated);

        return redirect()->route('admin.roles.show', $role)
            ->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return redirect()->back()
                ->with('error', 'System roles cannot be deleted.');
        }

        // Check if role has assigned staff
        if ($role->staff()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete role with assigned staff members.');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    public function toggleStatus(Role $role)
    {
        if ($role->is_system) {
            return redirect()->back()
                ->with('error', 'System roles cannot be deactivated.');
        }

        $newStatus = $role->status === 'active' ? 'inactive' : 'active';
        $role->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Role activated successfully.' : 'Role deactivated successfully.';
        
        return redirect()->back()->with('success', $message);
    }

    public function duplicate(Role $role)
    {
        $newRole = $role->replicate();
        $newRole->name = $role->name . ' (Copy)';
        $newRole->is_system = false;
        $newRole->save();

        return redirect()->route('admin.roles.edit', $newRole)
            ->with('success', 'Role duplicated successfully. You can now modify the copy.');
    }

    public function permissions()
    {
        $roles = Role::where('status', 'active')->get();
        $permissions = $this->getAvailablePermissions();

        return view('admin.roles.permissions', compact('roles', 'permissions'));
    }

    public function updatePermissions(Request $request)
    {
        $validated = $request->validate([
            'role_permissions' => 'required|array',
            'role_permissions.*' => 'array',
            'role_permissions.*.*' => 'boolean',
        ]);

        foreach ($validated['role_permissions'] as $roleId => $permissions) {
            $role = Role::find($roleId);
            if ($role && !$role->is_system) {
                $role->update(['permissions' => array_keys(array_filter($permissions))]);
            }
        }

        return redirect()->back()
            ->with('success', 'Role permissions updated successfully.');
    }

    public function export()
    {
        $roles = Role::withCount('staff')->get();

        $filename = 'roles_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($roles) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Name',
                'Description',
                'Permissions Count',
                'Staff Count',
                'Status',
                'System Role',
                'Created Date'
            ]);

            foreach ($roles as $role) {
                fputcsv($file, [
                    $role->name,
                    $role->description,
                    count($role->permissions),
                    $role->staff_count,
                    $role->status,
                    $role->is_system ? 'Yes' : 'No',
                    $role->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getAvailablePermissions()
    {
        return [
            'dashboard' => [
                'view_dashboard' => 'View Dashboard',
                'view_statistics' => 'View Statistics',
                'view_quick_actions' => 'View Quick Actions',
            ],
            'customers' => [
                'view_customers' => 'View Customers',
                'create_customers' => 'Create Customers',
                'edit_customers' => 'Edit Customers',
                'delete_customers' => 'Delete Customers',
                'login_as_customer' => 'Login as Customer',
                'send_message_to_customer' => 'Send Message to Customer',
                'update_customer_balance' => 'Update Customer Balance',
            ],
            'schemas' => [
                'view_schemas' => 'View Investment Schemas',
                'create_schemas' => 'Create Investment Schemas',
                'edit_schemas' => 'Edit Investment Schemas',
                'delete_schemas' => 'Delete Investment Schemas',
                'toggle_schema_status' => 'Toggle Schema Status',
                'toggle_schema_featured' => 'Toggle Schema Featured',
            ],
            'investments' => [
                'view_investments' => 'View Investments',
                'create_investments' => 'Create Investments',
                'edit_investments' => 'Edit Investments',
                'delete_investments' => 'Delete Investments',
                'cancel_investments' => 'Cancel Investments',
                'pause_investments' => 'Pause Investments',
                'resume_investments' => 'Resume Investments',
            ],
            'transactions' => [
                'view_transactions' => 'View Transactions',
                'create_transactions' => 'Create Transactions',
                'edit_transactions' => 'Edit Transactions',
                'delete_transactions' => 'Delete Transactions',
                'export_transactions' => 'Export Transactions',
            ],
            'deposits' => [
                'view_deposits' => 'View Deposits',
                'create_deposits' => 'Create Deposits',
                'edit_deposits' => 'Edit Deposits',
                'delete_deposits' => 'Delete Deposits',
                'approve_deposits' => 'Approve Deposits',
                'reject_deposits' => 'Reject Deposits',
                'export_deposits' => 'Export Deposits',
            ],
            'withdrawals' => [
                'view_withdrawals' => 'View Withdrawals',
                'create_withdrawals' => 'Create Withdrawals',
                'edit_withdrawals' => 'Edit Withdrawals',
                'delete_withdrawals' => 'Delete Withdrawals',
                'approve_withdrawals' => 'Approve Withdrawals',
                'reject_withdrawals' => 'Reject Withdrawals',
                'complete_withdrawals' => 'Complete Withdrawals',
                'export_withdrawals' => 'Export Withdrawals',
            ],
            'kyc' => [
                'view_kyc' => 'View KYC Requests',
                'create_kyc' => 'Create KYC Requests',
                'edit_kyc' => 'Edit KYC Requests',
                'delete_kyc' => 'Delete KYC Requests',
                'approve_kyc' => 'Approve KYC Requests',
                'reject_kyc' => 'Reject KYC Requests',
                'export_kyc' => 'Export KYC Requests',
            ],
            'support_tickets' => [
                'view_tickets' => 'View Support Tickets',
                'create_tickets' => 'Create Support Tickets',
                'edit_tickets' => 'Edit Support Tickets',
                'delete_tickets' => 'Delete Support Tickets',
                'reply_to_tickets' => 'Reply to Tickets',
                'assign_tickets' => 'Assign Tickets',
                'close_tickets' => 'Close Tickets',
                'export_tickets' => 'Export Tickets',
            ],
            'referrals' => [
                'view_referrals' => 'View Referrals',
                'view_referral_tree' => 'View Referral Tree',
                'view_referral_bonuses' => 'View Referral Bonuses',
                'create_referral_bonuses' => 'Create Referral Bonuses',
                'update_referral_settings' => 'Update Referral Settings',
                'export_referrals' => 'Export Referrals',
                'export_referral_bonuses' => 'Export Referral Bonuses',
            ],
            'rankings' => [
                'view_rankings' => 'View User Rankings',
                'create_rankings' => 'Create User Rankings',
                'edit_rankings' => 'Edit User Rankings',
                'delete_rankings' => 'Delete User Rankings',
                'view_leaderboard' => 'View Leaderboard',
                'view_badges' => 'View User Badges',
                'create_badges' => 'Create User Badges',
                'recalculate_rankings' => 'Recalculate Rankings',
                'export_rankings' => 'Export Rankings',
                'export_badges' => 'Export Badges',
            ],
            'payment_gateways' => [
                'view_gateways' => 'View Payment Gateways',
                'create_gateways' => 'Create Payment Gateways',
                'edit_gateways' => 'Edit Payment Gateways',
                'delete_gateways' => 'Delete Payment Gateways',
                'toggle_gateway_status' => 'Toggle Gateway Status',
                'test_gateway_connection' => 'Test Gateway Connection',
                'update_gateway_fees' => 'Update Gateway Fees',
                'update_gateway_limits' => 'Update Gateway Limits',
                'export_gateways' => 'Export Gateways',
            ],
            'staff' => [
                'view_staff' => 'View Staff Members',
                'create_staff' => 'Create Staff Members',
                'edit_staff' => 'Edit Staff Members',
                'delete_staff' => 'Delete Staff Members',
                'change_staff_password' => 'Change Staff Password',
                'toggle_staff_status' => 'Toggle Staff Status',
                'suspend_staff' => 'Suspend Staff',
                'activate_staff' => 'Activate Staff',
                'update_staff_permissions' => 'Update Staff Permissions',
                'view_staff_performance' => 'View Staff Performance',
                'export_staff' => 'Export Staff',
            ],
            'roles' => [
                'view_roles' => 'View Roles',
                'create_roles' => 'Create Roles',
                'edit_roles' => 'Edit Roles',
                'delete_roles' => 'Delete Roles',
                'duplicate_roles' => 'Duplicate Roles',
                'toggle_role_status' => 'Toggle Role Status',
                'update_role_permissions' => 'Update Role Permissions',
                'export_roles' => 'Export Roles',
            ],
            'settings' => [
                'view_settings' => 'View Settings',
                'edit_settings' => 'Edit Settings',
                'view_global_settings' => 'View Global Settings',
                'view_email_settings' => 'View Email Settings',
                'view_plugin_settings' => 'View Plugin Settings',
            ],
            'themes' => [
                'view_themes' => 'View Themes',
                'create_themes' => 'Create Themes',
                'edit_themes' => 'Edit Themes',
                'delete_themes' => 'Delete Themes',
                'activate_themes' => 'Activate Themes',
                'upload_html_themes' => 'Upload HTML Themes',
            ],
            'languages' => [
                'view_languages' => 'View Languages',
                'create_languages' => 'Create Languages',
                'edit_languages' => 'Edit Languages',
                'delete_languages' => 'Delete Languages',
                'set_default_language' => 'Set Default Language',
            ],
            'email_templates' => [
                'view_email_templates' => 'View Email Templates',
                'create_email_templates' => 'Create Email Templates',
                'edit_email_templates' => 'Edit Email Templates',
                'delete_email_templates' => 'Delete Email Templates',
            ],
            'pages' => [
                'view_pages' => 'View Pages',
                'create_pages' => 'Create Pages',
                'edit_pages' => 'Edit Pages',
                'delete_pages' => 'Delete Pages',
            ],
            'subscribers' => [
                'view_subscribers' => 'View Subscribers',
                'create_subscribers' => 'Create Subscribers',
                'edit_subscribers' => 'Edit Subscribers',
                'delete_subscribers' => 'Delete Subscribers',
                'send_newsletter' => 'Send Newsletter',
            ],
            'landing_page' => [
                'view_landing_page' => 'View Landing Page',
                'edit_landing_page' => 'Edit Landing Page',
                'update_landing_page_sections' => 'Update Landing Page Sections',
            ],
            'notifications' => [
                'view_notifications' => 'View Notifications',
                'create_notifications' => 'Create Notifications',
                'edit_notifications' => 'Edit Notifications',
                'delete_notifications' => 'Delete Notifications',
                'send_bulk_notifications' => 'Send Bulk Notifications',
            ],
        ];
    }
}
