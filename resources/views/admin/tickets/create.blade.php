@extends('layouts.admin')

@section('title', 'Admin - New Ticket')
@section('page-title', 'Create Ticket')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ Route::has('admin.tickets.store') ? route('admin.tickets.store') : '#' }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">User ID</label>
                        <input name="user_id" type="number" class="form-input w-full" required />
                    </div>
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">Subject</label>
                        <input name="subject" type="text" class="form-input w-full" required />
                    </div>
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">Priority</label>
                        <select name="priority" class="form-select w-full" required>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">Category</label>
                        <select name="category" class="form-select w-full" required>
                            <option value="general">General</option>
                            <option value="technical">Technical</option>
                            <option value="billing">Billing</option>
                            <option value="investment">Investment</option>
                            <option value="kyc">KYC</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label text-sm font-medium text-gray-700">Message</label>
                    <textarea name="message" rows="6" class="form-textarea w-full" required></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">Assign To (Staff ID)</label>
                        <input name="assigned_to" type="number" class="form-input w-full" />
                    </div>
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="form-select w-full" required>
                            <option value="open">Open</option>
                            <option value="in_progress">In Progress</option>
                            <option value="waiting_user">Waiting User</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="form-label text-sm font-medium text-gray-700">Admin Notes</label>
                    <input name="admin_notes" type="text" class="form-input w-full" />
                </div>
                <div class="flex items-center justify-end gap-2">
                    <a href="{{ Route::has('admin.tickets.index') ? route('admin.tickets.index') : '#' }}" class="btn-secondary">Cancel</a>
                    <button class="btn-primary" type="submit">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


