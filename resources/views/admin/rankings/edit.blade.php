@extends('layouts.admin')

@section('title', 'TDFX - Edit Ranking')
@section('page-title', 'Edit Ranking')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.rankings.update', $ranking) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Name *</label>
                        <input name="name" value="{{ old('name', $ranking->name) }}" required class="form-input w-full" placeholder="Enter ranking name" />
                        @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Badge</label>
                        <div class="flex items-center gap-3">
                            <input id="badge-input" type="file" accept="image/*" name="badge_image" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                            @php($curr = $ranking->badge)
                            @php($currUrl = null)
                            @if(!empty($curr))
                                @php(
                                    $currUrl = preg_match('/^(https?:\\/\\/|\\/)/', $curr)
                                        ? $curr
                                        : (strpos($curr,'public/')===0
                                            ? asset(substr($curr,7))
                                            : asset('storage/'.ltrim($curr,'/\\')))
                                )
                            @endif
                            <img id="badge-preview" src="{{ $currUrl ?: '#' }}" alt="Preview" class="h-12 w-12 rounded object-contain {{ $currUrl ? '' : 'hidden' }}" />
                        </div>
                        <p class="text-xs text-gray-500 mt-1">PNG/JPG/SVG recommended 128x128.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Level *</label>
                        <select name="level" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            @foreach($levels as $lvl)
                                <option value="{{ $lvl }}" {{ (int)old('level', $ranking->level) === (int)$lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Min Profit Required</label>
                        <input type="number" step="0.00000001" name="min_profit_required" value="{{ old('min_profit_required', $ranking->min_profit_required) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Left Volume Required</label>
                        <input type="number" step="0.00000001" name="left_volume_required" value="{{ old('left_volume_required', $ranking->left_volume_required) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Right Volume Required</label>
                        <input type="number" step="0.00000001" name="right_volume_required" value="{{ old('right_volume_required', $ranking->right_volume_required) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                    </div>
                    <!-- Bonus Configuration (toggle-based) -->
                    <div class="md:col-span-2">
                        <h4 class="text-sm font-semibold text-gray-900 mb-1">Bonus Configuration</h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @php($bm = old('bonus_mode', $ranking->bonus_mode))
                            <label class="inline-flex items-center text-sm">
                                <input type="hidden" name="ranking_enable_fixed_salary" value="0" />
                                <input id="toggle-salary" type="checkbox" name="ranking_enable_fixed_salary" value="1" class="mr-2" {{ $bm === 'fixed_salary' ? 'checked' : '' }} /> Salary Mode
                            </label>
                            <label class="inline-flex items-center text-sm">
                                <input type="hidden" name="ranking_enable_fixed_amount" value="0" />
                                <input id="toggle-fixed" type="checkbox" name="ranking_enable_fixed_amount" value="1" class="mr-2" {{ $bm === 'fixed_amount' ? 'checked' : '' }} /> Fixed Amount
                            </label>
                            <label class="inline-flex items-center text-sm">
                                <input type="hidden" name="ranking_enable_profit_share" value="0" />
                                <input id="toggle-profit" type="checkbox" name="ranking_enable_profit_share" value="1" class="mr-2" {{ $bm === 'profit_share' ? 'checked' : '' }} /> Profit Share
                            </label>
                        </div>
                    </div>
                    <div class="md:col-span-2" id="section-salary">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Salary Amount</label>
                                <input type="number" step="0.01" name="salary_amount" value="{{ old('salary_amount', $ranking->salary_amount ?? $ranking->bonus_amount) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Salary Duration (Months)</label>
                                <input type="number" name="salary_duration_months" value="{{ old('salary_duration_months', $ranking->salary_duration_months ?? $ranking->salary_months) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-2" id="section-fixed">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Fixed Amount</label>
                                <input type="number" step="0.01" name="fixed_amount" value="{{ old('fixed_amount', $ranking->fixed_amount ?? ($bm==='fixed_amount' ? $ranking->bonus_amount : null)) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-2" id="section-profit">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Profit Share Percentage (%)</label>
                                <input type="number" step="0.01" name="profit_share_percentage" value="{{ old('profit_share_percentage', $ranking->profit_share_percentage ?? ($bm==='profit_share' ? $ranking->bonus_amount : null)) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                            </div>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">{{ old('description', $ranking->description) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status *</label>
                        <select name="status" required class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="active" {{ old('status', $ranking->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $ranking->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-between items-center">
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.rankings.leaderboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-trophy mr-2"></i> Leaderboard
                        </a>
                        <a href="{{ route('admin.rankings.badges') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-medal mr-2"></i> Badges
                        </a>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('admin.rankings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">Update Ranking</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const s = document.getElementById('toggle-salary');
  const f = document.getElementById('toggle-fixed');
  const p = document.getElementById('toggle-profit');
  const ss = document.getElementById('section-salary');
  const sf = document.getElementById('section-fixed');
  const sp = document.getElementById('section-profit');
  function sync(){
    if (ss) ss.style.display = s && s.checked ? '' : 'none';
    if (sf) sf.style.display = f && f.checked ? '' : 'none';
    if (sp) sp.style.display = p && p.checked ? '' : 'none';
  }
  [s,f,p].forEach(el=> el && el.addEventListener('change', sync));
  sync();
});
</script>
@endpush
@endsection
