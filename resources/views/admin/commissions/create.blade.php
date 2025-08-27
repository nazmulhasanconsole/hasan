@extends('layouts.admin')

@section('title', 'Admin - Create Commission Scheme')
@section('page-title', 'Create Commission Scheme')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <form method="POST" action="{{ route('admin.commissions.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="deposit">Deposit</option>
                    <option value="investment">Investment</option>
                </select>
            </div>
            <div>
                <label class="form-label">Name</label>
                <input name="name" class="form-input" required />
            </div>
            <div>
                <label class="form-label">Level</label>
                <input name="level" type="number" min="1" class="form-input" required />
            </div>
            <div>
                <label class="form-label">Mode</label>
                <select name="mode" class="form-select">
                    <option value="percentage">Percentage</option>
                    <option value="fixed">Fixed</option>
                </select>
            </div>
            <div>
                <label class="form-label">Value</label>
                <input name="value" type="number" step="0.01" min="0" class="form-input" required />
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 mt-2">
                <a href="{{ route('admin.commissions.index') }}" class="btn-secondary">Cancel</a>
                <button class="btn-primary" type="submit">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection


