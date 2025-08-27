@extends('layouts.user')

@section('title', 'TDFX - New Support Ticket')
@section('page-title', 'Create Support Ticket')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form action="{{ Route::has('user.tickets.store') ? route('user.tickets.store') : '#' }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label text-sm font-medium text-gray-700">Subject</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required class="form-input w-full" placeholder="Briefly describe your issue" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="form-label text-sm font-medium text-gray-700">Priority</label>
                            <select name="priority" class="form-select w-full" required>
                                @php($priorities = ['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'])
                                @foreach($priorities as $val => $label)
                                    <option value="{{ $val }}" {{ old('priority') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label text-sm font-medium text-gray-700">Category</label>
                            <select name="category" class="form-select w-full" required>
                                @php($categories = ['general' => 'General', 'technical' => 'Technical', 'financial' => 'Financial', 'kyc' => 'KYC', 'other' => 'Other'])
                                @foreach($categories as $val => $label)
                                    <option value="{{ $val }}" {{ old('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="form-label text-sm font-medium text-gray-700">Message</label>
                    <textarea name="message" rows="6" class="form-textarea w-full" required placeholder="Provide details about your issue...">{{ old('message') }}</textarea>
                </div>

                <div>
                    <label class="form-label text-sm font-medium text-gray-700">Attachments (optional)</label>
                    <input type="file" name="attachments[]" multiple class="form-input w-full" />
                    <p class="text-xs text-gray-500 mt-1">Accepted: jpg, jpeg, png, pdf, doc, docx. Max 2MB each.</p>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <a href="{{ Route::has('user.tickets.index') ? route('user.tickets.index') : '#' }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


