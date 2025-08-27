@extends('layouts.user')

@section('title', 'TDFX - My Referrals')
@section('page-title', 'My Referrals')

@section('content')
<div class="space-y-6">
    <!-- Hero Banner -->
    <div class="rounded-xl overflow-hidden shadow">
        <div class="bg-gradient-to-r from-tdfx-green-600 to-emerald-500 px-4 py-6 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-white">
                    <h3 class="text-xl font-bold">Referral Program</h3>
                    <p class="text-sm opacity-90">Grow your network and earn bonuses.</p>
                </div>
                <div class="flex items-stretch gap-2 w-full sm:w-auto"></div>
            </div>
        </div>
    </div>

    <!-- Left/Right Referral Links -->
    @php($leftLink = route('register', ['ref' => Auth::user()->left_referral_code ?? '', 'side' => 'left']))
    @php($rightLink = route('register', ['ref' => Auth::user()->right_referral_code ?? '', 'side' => 'right']))
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white shadow rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-tdfx-green-100 flex items-center justify-center"><i class="fas fa-arrow-left text-tdfx-green-600"></i></div>
                    <div class="ml-3">
                        <div class="text-sm font-semibold text-gray-900">Left Link</div>
                        <div class="text-xs text-gray-500">Place new signups to your left team</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 flex items-stretch gap-2">
                <input id="leftRefInput" type="text" readonly value="{{ $leftLink }}" class="w-full text-xs sm:text-sm border rounded-md px-3 py-2 bg-gray-50 min-w-0"/>
                <button type="button" id="copyLeft" class="inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-xs sm:text-sm"><i class="fas fa-copy"></i></button>
                <button type="button" id="shareLeft" class="inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-emerald-600 hover:bg-emerald-700 text-xs sm:text-sm"><i class="fas fa-share-alt"></i></button>
            </div>
        </div>
        <div class="bg-white shadow rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-tdfx-green-100 flex items-center justify-center"><i class="fas fa-arrow-right text-tdfx-green-600"></i></div>
                    <div class="ml-3">
                        <div class="text-sm font-semibold text-gray-900">Right Link</div>
                        <div class="text-xs text-gray-500">Place new signups to your right team</div>
                    </div>
                </div>
            </div>
            <div class="mt-3 flex items-stretch gap-2">
                <input id="rightRefInput" type="text" readonly value="{{ $rightLink }}" class="w-full text-xs sm:text-sm border rounded-md px-3 py-2 bg-gray-50 min-w-0"/>
                <button type="button" id="copyRight" class="inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-xs sm:text-sm"><i class="fas fa-copy"></i></button>
                <button type="button" id="shareRight" class="inline-flex items-center justify-center px-3 py-2 rounded-md text-white bg-emerald-600 hover:bg-emerald-700 text-xs sm:text-sm"><i class="fas fa-share-alt"></i></button>
            </div>
        </div>
    </div>

    <!-- Binary Volumes -->
    @php($bin = App\Http\Controllers\User\ReferralController::computeBinaryMatch((float)($leftVolume ?? 0), (float)($rightVolume ?? 0)))
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-tdfx-green-100 flex items-center justify-center"><i class="fas fa-arrow-left text-tdfx-green-600"></i></div>
                    <div class="ml-4">
                        <div class="text-sm text-gray-500">Left Volume</div>
                        <div class="text-2xl font-bold">${{ number_format((float)($leftVolume ?? 0), 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-tdfx-green-100 flex items-center justify-center"><i class="fas fa-arrow-right text-tdfx-green-600"></i></div>
                    <div class="ml-4">
                        <div class="text-sm text-gray-500">Right Volume</div>
                        <div class="text-2xl font-bold">${{ number_format((float)($rightVolume ?? 0), 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center"><i class="fas fa-balance-scale text-blue-600"></i></div>
                    <div class="ml-4">
                        <div class="text-sm text-gray-500">Matched Volume (Left - Right)</div>
                        <div class="text-2xl font-bold">${{ number_format(abs((float)($bin['matched_volume'] ?? 0)), 2) }}</div>
                        <div class="text-xs text-gray-500 mt-1">Strong Side: {{ ucfirst($bin['strong_side'] ?? 'equal') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center"><i class="fas fa-users text-blue-600"></i></div>
                    <div class="ml-4">
                        <div class="text-sm text-gray-500">Total Referrals</div>
                        <div class="text-2xl font-bold">{{ number_format($totalReferrals) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center"><i class="fas fa-user-check text-green-600"></i></div>
                    <div class="ml-4">
                        <div class="text-sm text-gray-500">Active Referrals</div>
                        <div class="text-2xl font-bold">{{ number_format($activeReferrals) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="flex items-center">
                    <div class="w-12 h-12 rounded-xl bg-tdfx-green-100 flex items-center justify-center"><i class="fas fa-dollar-sign text-tdfx-green-600"></i></div>
                    <div class="ml-4">
                        <div class="text-sm text-gray-500">Referral Earnings</div>
                        <div class="text-2xl font-bold text-tdfx-green-600">${{ number_format($totalReferralEarnings, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Targets / Levels -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center mb-4">
                <i class="fas fa-trophy text-tdfx-green-600 text-2xl"></i>
                <div class="ml-3">
                    <h3 class="text-lg font-semibold text-gray-900">Referral Levels</h3>
                    @php($bin = App\Http\Controllers\User\ReferralController::computeBinaryMatch(Auth::user()->left_volume ?? 0, Auth::user()->right_volume ?? 0))
                    <p class="text-sm text-gray-500">Your current level: <span class="font-semibold">{{ $currentLevel }}</span></p>
                    <p class="text-xs text-gray-500">Binary Match: Matched {{ number_format($bin['matched_volume'], 2) }}, Strong side: {{ ucfirst($bin['strong_side']) }}</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                @foreach($referralTargets as $t)
                <div class="p-3 border rounded-lg {{ $t->level <= $currentLevel ? 'bg-tdfx-green-50 border-tdfx-green-200' : 'bg-white' }}">
                    <div class="flex items-center justify-between">
                        <div class="text-sm font-semibold">Level {{ $t->level }}</div>
                        @if($t->level <= $currentLevel)
                        <i class="fas fa-check-circle text-tdfx-green-600"></i>
                        @endif
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Require Active: {{ $t->required_active }}</div>
                    <div class="text-xs text-gray-700">Bonus: {{ $t->bonus }}%</div>
                </div>
                @endforeach
            </div>
            @if($nextLevel)
            <div class="mt-3 text-sm text-gray-600">Next: Level {{ $nextLevel->level }} needs <span class="font-medium">{{ $nextLevel->required_active }}</span> active referrals.</div>
            @endif
        </div>
    </div>

    <!-- Direct Referrals -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center">
                    <i class="fas fa-users text-tdfx-green-600 text-2xl"></i>
                    <div class="ml-3">
                        <h3 class="text-lg font-semibold text-gray-900">Direct Referrals</h3>
                        <p class="text-sm text-gray-500">People who registered with your link</p>
                    </div>
                </div>
            </div>
            @if($directReferrals->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Side</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white">
                        @foreach($directReferrals as $ref)
                        @php($u = optional($ref->referredUser))
                        <tr class="odd:bg-white even:bg-gray-50">
                            <td class="px-3 py-2">
                                <div class="text-sm font-medium text-gray-900">{{ $u->name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500 break-all">{{ $u->email ?? '-' }}</div>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-700 capitalize">{{ $ref->side ?? '-' }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ ($u && $u->status === 'active') ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">{{ ucfirst($u->status ?? 'unknown') }}</span>
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap text-sm text-gray-700">
                                <div>{{ optional($ref->created_at)->format('M d, Y') }}</div>
                                <button type="button" class="mt-1 text-xs text-tdfx-green-600 hover:text-tdfx-green-800" onclick="openRefModal('{{ $u->name ?? '' }}', '{{ $u->email ?? '' }}', '{{ $ref->side ?? '' }}')">View</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $directReferrals->links() }}</div>
            @else
            <div class="text-center py-10">
                <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-3"><i class="fas fa-users text-gray-400"></i></div>
                <div class="text-sm text-gray-600">No referrals yet. Share your link to get started.</div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyFrom(inputId, buttonEl, labelHtml) {
    const el = document.getElementById(inputId);
    if (!el) return;
    const prev = buttonEl.innerHTML;
    navigator.clipboard.writeText(el.value || '').then(() => {
        buttonEl.innerHTML = labelHtml || 'Copied';
        setTimeout(()=>{ buttonEl.innerHTML = prev; }, 1200);
    });
}

document.getElementById('copyRef')?.addEventListener('click', function(){
    copyFrom('refLinkInput', this, 'Copied');
});
document.getElementById('copyLeft')?.addEventListener('click', function(){
    copyFrom('leftRefInput', this, '<i class="fas fa-check"></i>');
});
document.getElementById('copyRight')?.addEventListener('click', function(){
    copyFrom('rightRefInput', this, '<i class="fas fa-check"></i>');
});

// Native share if available
function shareLink(val){
  if (navigator.share) {
    navigator.share({ title: 'Join me on TDFX', text: 'Use my referral link:', url: val }).catch(()=>{});
  } else {
    alert('Sharing not supported on this device. Please copy the link.');
  }
}
document.getElementById('shareRef')?.addEventListener('click', function(){
  const v = document.getElementById('refLinkInput')?.value || '';
  shareLink(v);
});
document.getElementById('shareLeft')?.addEventListener('click', function(){
  const v = document.getElementById('leftRefInput')?.value || '';
  shareLink(v);
});
document.getElementById('shareRight')?.addEventListener('click', function(){
  const v = document.getElementById('rightRefInput')?.value || '';
  shareLink(v);
});

// Details modal (simple)
function openRefModal(name, email, side){
  const html = `
    <div id="refModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
      <div class="bg-white rounded-lg shadow-lg p-4 w-full max-w-sm">
        <div class="flex items-center justify-between mb-2">
          <h4 class="text-sm font-semibold">Referral Details</h4>
          <button onclick="closeRefModal()" class="text-gray-500 hover:text-gray-700">&times;</button>
        </div>
        <div class="text-sm text-gray-700 space-y-1">
          <div><span class="text-gray-500">Name:</span> ${name || '-'}</div>
          <div><span class="text-gray-500">Email:</span> ${email || '-'}</div>
          <div><span class="text-gray-500">Side:</span> ${side || '-'}</div>
        </div>
        <div class="mt-3 text-right">
          <button onclick="closeRefModal()" class="btn-secondary">Close</button>
        </div>
      </div>
    </div>`;
  if (!document.getElementById('refModal')) {
    const container = document.createElement('div');
    container.innerHTML = html;
    document.body.appendChild(container.firstElementChild);
  }
}
function closeRefModal(){
  const m = document.getElementById('refModal');
  if (m) m.remove();
}
</script>
@endpush
@endsection


