@extends('layouts.admin')

@section('title', 'Admin - Edit Referral Ranking')
@section('page-title', 'Edit Referral Ranking')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <form method="POST" action="{{ route('admin.referral-rankings.update', $ranking) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            @method('PUT')
            <div>
                <label class="form-label">Name</label>
                <input name="name" class="form-input" value="{{ $ranking->name }}" required />
            </div>
            <div>
                <label class="form-label">Level</label>
                <input name="level" type="number" min="1" class="form-input" value="{{ $ranking->level }}" required />
            </div>
            <div>
                <label class="form-label">Required Active Referrals</label>
                <input name="required_active_referrals" type="number" min="0" class="form-input" value="{{ $ranking->required_active_referrals }}" />
            </div>
            <div>
                <label class="form-label">Required Volume</label>
                <input name="required_volume" type="number" step="0.01" min="0" class="form-input" value="{{ $ranking->required_volume }}" />
            </div>
            <div>
                <label class="form-label">Bonus Type</label>
                <select name="bonus_type" class="form-select">
                    <option value="fixed" @selected($ranking->bonus_type==='fixed')>Fixed</option>
                    <option value="percentage" @selected($ranking->bonus_type==='percentage')>Percentage</option>
                </select>
            </div>
            <div>
                <label class="form-label">Bonus Value</label>
                <input name="bonus_value" type="number" step="0.01" min="0" class="form-input" value="{{ $ranking->bonus_value }}" />
            </div>
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" @selected($ranking->status==='active')>Active</option>
                    <option value="inactive" @selected($ranking->status==='inactive')>Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2 mt-2">
                <a href="{{ route('admin.referral-rankings.index') }}" class="btn-secondary">Cancel</a>
                <button class="btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection


