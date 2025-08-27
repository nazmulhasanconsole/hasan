@if(!empty($nodes))
    <ul class="space-y-2">
        @foreach($nodes as $node)
            <li class="border rounded-md">
                <div class="px-3 py-2 flex items-center justify-between">
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ $node['user']->name ?? 'N/A' }} (ID: {{ $node['user']->id ?? '-' }})</div>
                        <div class="text-xs text-gray-500">Level {{ $node['level'] }} · Joined {{ optional($node['user']->created_at)->format('M d, Y') }}</div>
                    </div>
                    <div class="text-xs">
                        <span class="inline-flex items-center px-2 py-1 rounded-full bg-gray-100 text-gray-800">Refs: {{ $node['referrals_count'] ?? 0 }}</span>
                    </div>
                </div>
                @if(!empty($node['children']))
                    <div class="pl-4 pr-2 pb-2">
                        @include('admin.referrals.partials.tree-node', ['nodes' => $node['children'], 'level' => ($level ?? 1) + 1])
                    </div>
                @endif
            </li>
        @endforeach
    </ul>
@endif


