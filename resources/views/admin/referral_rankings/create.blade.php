@extends('layouts.admin')

@section('title', 'Admin - Create Referral Ranking')
@section('page-title', 'Create Referral Ranking')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <form method="POST" action="{{ route('admin.referral-rankings.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="form-label">Name</label>
                <input name="name" class="form-input" required />
            </div>
            <div>
                <label class="form-label">Level</label>
                <input name="level" type="number" min="1" class="form-input" required />
            </div>
            <div>
                <label class="form-label">Required Active Referrals</label>
                <input name="required_active_referrals" type="number" min="0" class="form-input" />
            </div>
            <div>
                <label class="form-label">Required Volume</label>
                <input name="required_volume" type="number" step="0.01" min="0" class="form-input" />
            </div>
            <div>
                <label class="form-label">Bonus Type</label>
                <select name="bonus_type" class="form-select">
                    <option value="fixed">Fixed</option>
                    <option value="percentage">Percentage</option>
                </select>
            </div>
            <div>
                <label class="form-label">Bonus Value</label>
                <input name="bonus_value" type="number" step="0.01" min="0" class="form-input" />
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 mt-2">
                <a href="{{ route('admin.referral-rankings.index') }}" class="btn-secondary">Cancel</a>
                <button class="btn-primary" type="submit">Create</button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection


