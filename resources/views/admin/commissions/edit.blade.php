@extends('layouts.admin')

@section('title', 'Admin - Edit Commission Scheme')
@section('page-title', 'Edit Commission Scheme')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <form method="POST" action="{{ route('admin.commissions.update', $commission) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="deposit" @selected($commission->type==='deposit')>Deposit</option>
                    <option value="investment" @selected($commission->type==='investment')>Investment</option>
                </select>
            </div>
            <div>
                <label class="form-label">Name</label>
                <input name="name" class="form-input" value="{{ $commission->name }}" required />
            </div>
            <div>
                <label class="form-label">Level</label>
                <input name="level" type="number" min="1" class="form-input" value="{{ $commission->level }}" required />
            </div>
            <div>
                <label class="form-label">Mode</label>
                <select name="mode" class="form-select">
                    <option value="percentage" @selected($commission->mode==='percentage')>Percentage</option>
                    <option value="fixed" @selected($commission->mode==='fixed')>Fixed</option>
                </select>
            </div>
            <div>
                <label class="form-label">Value</label>
                <input name="value" type="number" step="0.01" min="0" class="form-input" value="{{ $commission->value }}" required />
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" @selected($commission->status==='active')>Active</option>
                    <option value="inactive" @selected($commission->status==='inactive')>Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 mt-2">
                <a href="{{ route('admin.commissions.index') }}" class="btn-secondary">Cancel</a>
                <button class="btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection


