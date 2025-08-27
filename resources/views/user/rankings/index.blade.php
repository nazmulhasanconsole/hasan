@extends('layouts.user')

@section('title', 'TDFX - Rankings')
@section('page-title', 'Rankings')

@section('content')
<div class="max-w-7xl mx-auto">
    @php
        $user = auth()->user();
        $left = (float)($user->left_volume ?? 0);
        $right = (float)($user->right_volume ?? 0);
        // Prefer controller-computed next level to avoid mismatch with stale user.ranking_level
        $next = ($nextRanking ?? null) ?: ($rankingStats['next_level'] ?? null);
        $leftReq = (float)($next ? ($next->left_volume_required ?? 0) : 0);
        $rightReq = (float)($next ? ($next->right_volume_required ?? 0) : 0);
        $leftPct = $leftReq > 0 ? min(100, ($left / $leftReq) * 100) : 0;
        $rightPct = $rightReq > 0 ? min(100, ($right / $rightReq) * 100) : 0;
        $overallPct = min($leftPct, $rightPct);
        // Precompute current badge URL to avoid nested directives
        $badgeRaw = $currentRanking->badge ?? null;
        $badgeUrlTop = null;
        if (!empty($badgeRaw)) {
            if (preg_match('/^(https?:\/\/|\/)/', $badgeRaw)) {
                $badgeUrlTop = $badgeRaw;
            } else {
                $path = $badgeRaw;
                if (strpos($path, 'public/') === 0) { $path = substr($path, 7); }
                if (strpos($path, 'storage/') === 0) {
                    $badgeUrlTop = asset($path);
                } else {
                    $badgeUrlTop = asset('storage/' . ltrim($path, '/\\'));
                }
            }
        }
    @endphp
    <!-- Hero -->
    <div class="rounded-2xl bg-gradient-to-r from-tdfx-green-600 to-tdfx-green-500 text-white p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="text-sm opacity-90">Your current ranking</div>
                <div class="text-2xl font-semibold">
                    {{ $currentRanking->name ?? 'Not eligible' }}
                    <span class="ml-2 text-white/80 text-sm">(Level {{ (int)(auth()->user()->ranking_level ?? 0) ?: '-' }})</span>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if(!empty($badgeUrlTop))
                    <img src="{{ $badgeUrlTop }}" class="h-12 w-12 object-contain" alt="badge" />
                @endif
                <div class="text-sm">
                    <div class="opacity-90">Left volume: <span class="font-semibold">{{ number_format($left, 2) }}</span></div>
                    <div class="opacity-90">Right volume: <span class="font-semibold">{{ number_format($right, 2) }}</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Progress + Levels -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Progress to next level -->
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="text-gray-800 font-medium">Progress to next level</div>
                    <div class="text-sm text-gray-600 flex items-center gap-3">
                        <span>
                        @if($next)
                            Next: Level {{ (int)$next->level }} ({{ $next->name }})
                        @else
                            Max level reached
                        @endif
                        </span>
                        @if($next && ($left >= ($next->left_volume_required ?? 0)) && ($right >= ($next->right_volume_required ?? 0)))
                        <form method="POST" action="{{ route('user.rankings.activate') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-xs">
                                <i class="fas fa-sync-alt mr-2"></i> Update Level
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Overall progress bar -->
                <div class="w-full bg-gray-100 rounded-full h-3 mb-2">
                    <div class="bg-tdfx-green-500 h-3 rounded-full" style="width: {{ max(0, min(100, (float)($overallPct ?? 0))) }}%"></div>
                </div>
                <div class="text-xs text-gray-600 mb-3 flex items-center justify-between">
                    <span>Overall</span>
                    <span>{{ number_format((float)($overallPct ?? 0), 0) }}%</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                            <span>Matched volume</span>
                            <span>{{ number_format($overallPct > 0 ? min($left, $right) : 0, 2) }}</span>
                        </div>
                        <div class="text-xs text-gray-500">Strong side: <span class="font-medium capitalize">{{ $strongSide }}</span> ({{ number_format($strongSideBalance, 2) }})</div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                            <span>Left volume</span>
                            <span>{{ number_format(($left ?? 0), 2) }} / {{ number_format($leftReq, 2) }} ({{ number_format($leftPct, 0) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3">
                            <div class="bg-tdfx-green-500 h-3 rounded-full" style="width: {{ number_format($leftPct,0) }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center justify-between text-xs text-gray-600 mb-1">
                            <span>Right volume</span>
                            <span>{{ number_format(($right ?? 0), 2) }} / {{ number_format($rightReq, 2) }} ({{ number_format($rightPct, 0) }}%)</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-3">
                            <div class="bg-tdfx-green-500 h-3 rounded-full" style="width: {{ number_format($rightPct,0) }}%"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-600">
                        <span>Overall progress</span>
                        <span>{{ number_format($overallPct, 0) }}%</span>
                    </div>
                </div>

                @if($next)
                    @php($mode = $next->bonus_mode ?? '')
                    @php($nxSalaryAmt = $mode==='fixed_salary' ? (float)($next->salary_amount ?? $next->bonus_amount ?? 0) : 0)
                    @php($nxSalaryMonths = $mode==='fixed_salary' ? (int)($next->salary_duration_months ?? $next->salary_months ?? 0) : 0)
                    @php($nxFixedAmt = $mode==='fixed_amount' ? (float)($next->fixed_amount ?? $next->bonus_amount ?? 0) : 0)
                    @php($nxProfitPct = $mode==='profit_share' ? (float)($next->profit_share_percentage ?? $next->bonus_amount ?? 0) : 0)
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                        <div class="p-3 rounded-lg bg-tdfx-green-50 text-tdfx-green-900">
                            <div class="text-tdfx-green-700 text-xs">Next level</div>
                            <div class="font-semibold">Level {{ (int)$next->level }} — {{ $next->name }}</div>
                            <div class="text-xs mt-1 text-tdfx-green-800">Required L/R: {{ number_format($leftReq,2) }} / {{ number_format($rightReq,2) }}</div>
                        </div>
                        @if(($nxSalaryAmt ?? 0) > 0 && ($nxSalaryMonths ?? 0) > 0)
                        <div class="p-3 rounded-lg border {{ $mode==='fixed_salary' ? 'border-purple-300 bg-purple-50' : 'border-gray-200 bg-white' }}">
                            <div class="text-xs text-gray-600 mb-1">Salary (Monthly)</div>
                            <div class="font-semibold">${{ number_format($nxSalaryAmt, 2) }}</div>
                            <div class="text-xs text-gray-500">Duration: {{ $nxSalaryMonths }} months</div>
                        </div>
                        @endif
                        @if(($nxFixedAmt ?? 0) > 0)
                        <div class="p-3 rounded-lg border {{ $mode==='fixed_amount' ? 'border-purple-300 bg-purple-50' : 'border-gray-200 bg-white' }}">
                            <div class="text-xs text-gray-600 mb-1">Fixed Amount</div>
                            <div class="font-semibold">${{ number_format($nxFixedAmt, 2) }}</div>
                        </div>
                        @endif
                        @if(($nxProfitPct ?? 0) > 0)
                        <div class="p-3 rounded-lg border {{ $mode==='profit_share' ? 'border-purple-300 bg-purple-50' : 'border-gray-200 bg-white' }} sm:col-span-3">
                            <div class="text-xs text-gray-600 mb-1">Company Profit Share</div>
                            <div class="font-semibold">{{ number_format($nxProfitPct, 2) }}%</div>
                        </div>
                        @endif
                    </div>
                @endif

                @php($cr = $currentRanking ?? null)
                @if($cr)
                    @php($modeCur = $cr->bonus_mode ?? '')
                    @php($curSalaryAmt = (float)($cr->salary_amount ?? ($modeCur==='fixed_salary' ? $cr->bonus_amount : 0)))
                    @php($curSalaryMonths = (int)($cr->salary_duration_months ?? ($modeCur==='fixed_salary' ? $cr->salary_months : 0)))
                    @php($curFixedAmt = (float)($cr->fixed_amount ?? ($modeCur==='fixed_amount' ? $cr->bonus_amount : 0)))
                    @php($curProfitPct = (float)($cr->profit_share_percentage ?? ($modeCur==='profit_share' ? $cr->bonus_amount : 0)))

                    <div class="mt-4 p-3 rounded-lg border border-gray-200 bg-gray-50 text-sm">
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-gray-700 font-medium">Your current bonus</div>
                            @if($nextRanking && ($left >= ($nextRanking->left_volume_required ?? 0)) && ($right >= ($nextRanking->right_volume_required ?? 0)))
                            <form method="POST" action="{{ route('user.rankings.activate') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-xs">
                                    <i class="fas fa-sync-alt mr-2"></i> Update Level
                                </button>
                            </form>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @if($curSalaryAmt > 0 && $curSalaryMonths > 0)
                            <div class="p-3 rounded-md border {{ $modeCur==='fixed_salary' ? 'border-purple-300 bg-purple-50' : 'border-gray-200 bg-white' }}">
                                <div class="text-xs text-gray-600 mb-1">Salary (Monthly)</div>
                                <div class="font-semibold">${{ number_format($curSalaryAmt, 2) }}</div>
                                <div class="text-xs text-gray-500">Duration: {{ $curSalaryMonths }} months</div>
                            </div>
                            @endif
                            @if($curFixedAmt > 0)
                            <div class="p-3 rounded-md border {{ $modeCur==='fixed_amount' ? 'border-purple-300 bg-purple-50' : 'border-gray-200 bg-white' }}">
                                <div class="text-xs text-gray-600 mb-1">Fixed Amount</div>
                                <div class="font-semibold">${{ number_format($curFixedAmt, 2) }}</div>
                            </div>
                            @endif
                            @if($curProfitPct > 0)
                            <div class="p-3 rounded-md border {{ $modeCur==='profit_share' ? 'border-purple-300 bg-purple-50' : 'border-gray-200 bg-white' }}">
                                <div class="text-xs text-gray-600 mb-1">Company Profit Share</div>
                                <div class="font-semibold">{{ number_format($curProfitPct, 2) }}%</div>
                            </div>
                            @endif
                        </div>

                        @if($modeCur === 'fixed_salary' && !empty($salaryProgress))
                            <div class="mt-3 p-3 rounded-md bg-purple-50 border border-purple-200 text-purple-800 text-xs">
                                <div class="flex items-center justify-between">
                                    <span>Salary progress</span>
                                    <span>{{ (int)($salaryProgress['months_paid'] ?? 0) }} / {{ (int)($salaryProgress['months_total'] ?? 0) }} months</span>
                                </div>
                                <div class="mt-2">Next payout: <span id="next-payout-in" class="font-semibold">—</span></div>
                                <div class="mt-1">Monthly amount: ${{ number_format((float)($salaryProgress['monthly_amount'] ?? 0), 2) }}</div>
                            </div>
                            @push('scripts')
                            <script>
                            (function(){
                              const targetIso = @json($salaryProgress['next_payout_at'] ?? null);
                              const out = document.getElementById('next-payout-in');
                              if (!targetIso || !out) return;
                              function fmt(ms){
                                if (ms <= 0) return 'soon';
                                const s = Math.floor(ms/1000);
                                const d = Math.floor(s/86400);
                                const h = Math.floor((s%86400)/3600);
                                const m = Math.floor((s%3600)/60);
                                const sc = s%60;
                                const parts = [];
                                if (d) parts.push(d+'d');
                                if (h || d) parts.push(h+'h');
                                if (m || h || d) parts.push(m+'m');
                                parts.push(sc+'s');
                                return parts.join(' ');
                              }
                              function tick(){
                                const diff = new Date(targetIso).getTime() - Date.now();
                                out.textContent = fmt(diff);
                              }
                              tick();
                              setInterval(tick, 1000);
                            })();
                            </script>
                            @endpush
                        @endif

                        @if(isset($rankingHistory) && count($rankingHistory))
                        <div class="mt-4">
                            <div class="text-xs text-gray-600 mb-2">Recent bonus transactions</div>
                            <div class="space-y-1 max-h-40 overflow-y-auto pr-1">
                                @foreach($rankingHistory as $tx)
                                    <div class="flex items-center justify-between text-xs">
                                        <div class="text-gray-700 truncate">{{ $tx->description }}</div>
                                        <div class="text-green-600 font-medium">+{{ number_format($tx->amount, 2) }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($next && ($left >= ($next->left_volume_required ?? 0)) && ($right >= ($next->right_volume_required ?? 0)))
                        <form class="mt-3" method="POST" action="{{ route('user.rankings.request-approval') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md text-white bg-indigo-600 hover:bg-indigo-700 text-xs">
                                <i class="fas fa-paper-plane mr-2"></i> Request Admin Approval
                            </button>
                        </form>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Levels timeline/cards -->
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="text-gray-800 font-medium mb-4">Levels</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($rankingLevels as $rank)
                        @php($meets = ($left >= (float)($rank->left_volume_required ?? 0)) && ($right >= (float)($rank->right_volume_required ?? 0)))
                        @php($isCurrent = ($currentRanking && (int)$currentRanking->level === (int)$rank->level))
                        @php($canActivate = $meets && (!$currentRanking || (int)$rank->level > (int)$currentRanking->level))
                        <div class="rounded-lg border p-4 {{ $isCurrent ? 'border-tdfx-green-400 bg-tdfx-green-50 ring-2 ring-tdfx-green-200' : ($meets ? 'border-green-200 bg-green-50' : 'border-gray-200 bg-white') }}">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-xs text-gray-500">Level {{ $rank->level }}</div>
                                    <div class="text-base font-semibold text-gray-900">{{ $rank->name }}</div>
                                </div>
                                @if(!empty($rank->badge))
                                    @php($rbRaw = $rank->badge)
                                    @php($rbUrl = (preg_match('/^(https?:\/\/|\/)/', $rbRaw) ? $rbRaw : (strpos($rbRaw,'public/')===0 ? asset(substr($rbRaw,7)) : asset('storage/' . ltrim($rbRaw,'/\\')))))
                                    <img src="{{ $rbUrl }}" class="w-10 h-10 object-contain" alt="" />
                                @endif
                            </div>
                            <div class="mt-2 text-xs text-gray-600">
                                L/R required: {{ number_format($rank->left_volume_required ?? 0, 2) }} / {{ number_format($rank->right_volume_required ?? 0, 2) }}
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <div class="text-xs {{ $meets ? 'text-green-700' : 'text-amber-600' }}">
                                    {{ $isCurrent ? 'Active' : ($meets ? 'Eligible' : 'Not eligible') }}
                                </div>
                                @if($canActivate)
                                <form method="POST" action="{{ route('user.rankings.activate') }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1 rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 text-xs">
                                        <i class="fas fa-sync-alt mr-1"></i> Update Level
                                    </button>
                                </form>
                                @elseif($isCurrent)
                                    <span class="inline-flex items-center px-2 py-1 rounded-md text-xs text-tdfx-green-700 bg-tdfx-green-100 border border-tdfx-green-200">Current</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500">No ranking levels configured yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar: bonuses history -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="text-gray-800 font-medium mb-1">Ranking bonuses</div>
                <div class="text-xs text-gray-500 mb-3">Recent ranking-related credits.</div>
                <div class="space-y-2 max-h-80 overflow-y-auto pr-1">
                    @forelse($rankingHistory as $tx)
                        <div class="flex items-center justify-between text-sm">
                            <div class="text-gray-700 truncate">{{ $tx->description }}</div>
                            <div class="text-green-600 font-medium">+{{ number_format($tx->amount, 2) }}</div>
                        </div>
                    @empty
                        <div class="text-xs text-gray-500">No ranking bonuses yet.</div>
                    @endforelse
                </div>
                @if(method_exists($rankingHistory, 'hasPages') && $rankingHistory->hasPages())
                    <div class="mt-3">{{ $rankingHistory->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
