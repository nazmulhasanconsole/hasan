@extends('layouts.admin')

@section('title', 'Admin - Referral Settings')
@section('page-title', 'Referral Settings')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-4 py-5 sm:p-6">
        <form method="POST" action="{{ route('admin.referrals.update-settings') }}" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Signup Bonus ($)</label>
                    <input name="signup_bonus" type="number" step="0.01" min="0" class="form-input" value="{{ $settings['referral.signup_bonus'] ?? 0 }}" />
                </div>
                <div>
                    <label class="form-label">Investment Bonus (%)</label>
                    <input name="investment_bonus_percentage" type="number" step="0.01" min="0" max="100" class="form-input" value="{{ $settings['referral.investment_bonus_percentage'] ?? 0 }}" />
                </div>
                <div>
                    <label class="form-label">Deposit Bonus (%)</label>
                    <input name="deposit_bonus_percentage" type="number" step="0.01" min="0" max="100" class="form-input" value="{{ $settings['referral.deposit_bonus_percentage'] ?? 0 }}" />
                </div>
                <div>
                    <label class="form-label">Max Referral Levels</label>
                    <input name="max_referral_levels" type="number" min="1" max="10" class="form-input" value="{{ $settings['referral.max_levels'] ?? 1 }}" />
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <h4 class="text-sm font-semibold text-gray-900">Level Commissions</h4>
                    <button type="button" id="addLevel" class="btn-secondary btn-sm">Add Level</button>
                </div>
                <div id="levelsWrap" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @php($max = (int)($settings['referral.max_levels'] ?? 1))
                    @for($i=1; $i<=$max; $i++)
                    <div class="border rounded-md p-3">
                        <label class="form-label">Level {{ $i }} (%)</label>
                        <input name="levels[{{ $i }}]" type="number" step="0.01" min="0" max="100" class="form-input" value="{{ $settings['referral.level_'.$i.'_percentage'] ?? 0 }}" />
                    </div>
                    @endfor
                </div>
            </div>

            <div class="flex justify-end gap-2 mt-2">
                <a href="{{ route('admin.referrals.index') }}" class="btn-secondary">Back</a>
                <button class="btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const addBtn = document.getElementById('addLevel');
const wrap = document.getElementById('levelsWrap');
addBtn?.addEventListener('click', function(){
    const boxes = wrap.querySelectorAll('input[name^="levels["]').length;
    const next = boxes + 1;
    if (next > 10) return alert('Max 10 levels');
    const div = document.createElement('div');
    div.className = 'border rounded-md p-3';
    div.innerHTML = `<label class="form-label">Level ${next} (%)</label>
        <input name="levels[${next}]" type="number" step="0.01" min="0" max="100" class="form-input" value="0" />`;
    wrap.appendChild(div);
});
</script>
@endpush


