@extends('layouts.admin')

@section('title', 'TDFX - Review KYC Request')
@section('page-title', 'Review KYC Request')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Review KYC Request</h3>
                    <p class="mt-1 text-sm text-gray-500">Review and update KYC verification request</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.kyc.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to List
                    </a>
                    <a href="{{ Route::has('admin.kyc.show') ? route('admin.kyc.show', $kyc) : '#' }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-eye mr-2"></i>
                        View Details
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Review Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.kyc.update', $kyc) }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Status Update -->
                    <div class="md:col-span-2">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                        <select name="status" id="status" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="pending" {{ $kyc->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $kyc->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $kyc->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Admin Notes -->
                    <div class="md:col-span-2">
                        <label for="admin_notes" class="block text-sm font-medium text-gray-700">Admin Notes</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Add your review notes here...">{{ old('admin_notes', $kyc->admin_notes) }}</textarea>
                        @error('admin_notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Rejection Reason (shown only when status is rejected) -->
                    <div class="md:col-span-2" id="rejection_reason_section" style="display: none;">
                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Rejection Reason *</label>
                        <textarea name="rejection_reason" id="rejection_reason" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Please provide a reason for rejection...">{{ old('rejection_reason', $kyc->rejection_reason) }}</textarea>
                        @error('rejection_reason')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Current KYC Information (Read-only) -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Current KYC Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">User</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->user->name }} ({{ $kyc->user->email }})</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Document Type</label>
                            <p class="mt-1 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $kyc->id_type)) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Document Number</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->id_number }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->full_name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->date_of_birth ? (method_exists($kyc->date_of_birth,'format') ? $kyc->date_of_birth->format('M d, Y') : \Carbon\Carbon::parse($kyc->date_of_birth)->format('M d, Y')) : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nationality</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->nationality }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Phone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->phone }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Address</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $kyc->address }}, {{ $kyc->city }}, {{ $kyc->state }}, {{ $kyc->country }} {{ $kyc->postal_code }}</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.kyc.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">
                        <i class="fas fa-save mr-2"></i>
                        Update KYC Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('status');
    const rejectionReasonSection = document.getElementById('rejection_reason_section');
    const rejectionReasonInput = document.getElementById('rejection_reason');

    function toggleRejectionReason() {
        if (statusSelect.value === 'rejected') {
            rejectionReasonSection.style.display = 'block';
            rejectionReasonInput.required = true;
        } else {
            rejectionReasonSection.style.display = 'none';
            rejectionReasonInput.required = false;
        }
    }

    statusSelect.addEventListener('change', toggleRejectionReason);
    toggleRejectionReason(); // Initial state
});
</script>
@endpush
@endsection
