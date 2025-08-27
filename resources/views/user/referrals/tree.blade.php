@extends('layouts.user')

@section('title', 'TDFX - Referral Tree')
@section('page-title', 'Referral Tree')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg p-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">Your Referral Tree (3 Levels)</h3>
        @php
            function renderNode($node) {
                if (!$node) return '';
                $user = $node['user'] ?? null;
                $children = $node['children'] ?? null;
                $html = '<li class="ml-4">';
                if ($user) {
                    $name = e($user->name ?? 'N/A');
                    $email = e($user->email ?? '-');
                    $status = e(ucfirst($user->status ?? 'unknown'));
                    $html .= "<div class=\"flex items-center gap-2\"><span class=\"text-sm font-medium\">{$name}</span><span class=\"text-xs text-gray-500\">{$email}</span><span class=\"text-xs px-2 py-0.5 rounded-full bg-gray-100\">{$status}</span></div>";
                }
                if ($children) {
                    $html .= '<ul class="mt-2 border-l border-gray-200 pl-3 space-y-2">';
                    foreach ($children as $child) {
                        $html .= renderNode($child);
                    }
                    $html .= '</ul>';
                }
                $html .= '</li>';
                return $html;
            }
        @endphp
        <ul class="space-y-2">
            {!! renderNode(['user' => auth()->user(), 'children' => $referralTree]) !!}
        </ul>
    </div>
</div>
@endsection


