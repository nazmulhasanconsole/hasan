@extends('layouts.admin')

@section('title', 'TDFX - Ranking Approval Requests')
@section('page-title', 'Ranking Approval Requests')

@section('content')
<div class="bg-white shadow rounded-lg">
  <div class="px-4 py-5 sm:p-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Pending/Recent Requests</h3>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">User</th>
            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Target Level</th>
            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Snapshot</th>
            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Status</th>
            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
          @forelse($requests as $req)
            <tr>
              <td class="px-4 py-2 text-sm">{{ $req->user->name }} (ID {{ $req->user_id }})</td>
              <td class="px-4 py-2 text-sm">Level {{ $req->target_level }} — {{ $req->target_name }}</td>
              <td class="px-4 py-2 text-xs text-gray-600">
                @php($s = $req->snapshot ?? [])
                L: {{ number_format((float)($s['left'] ?? 0),2) }}, R: {{ number_format((float)($s['right'] ?? 0),2) }}
              </td>
              <td class="px-4 py-2 text-sm">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $req->status==='approved' ? 'bg-green-100 text-green-800' : ($req->status==='pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">{{ ucfirst($req->status) }}</span>
              </td>
              <td class="px-4 py-2 text-sm">
                <div class="flex gap-2">
                  @if($req->status==='pending')
                  <form method="POST" action="{{ route('admin.rankings.approvals.approve', $req) }}">@csrf<button class="btn-primary btn-xs" type="submit">Approve</button></form>
                  <form method="POST" action="{{ route('admin.rankings.approvals.reject', $req) }}">@csrf<button class="btn-secondary btn-xs" type="submit">Reject</button></form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-4 py-4 text-sm text-gray-500">No requests.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($requests->hasPages())
      <div class="mt-4">{{ $requests->links() }}</div>
    @endif
  </div>
  </div>
@endsection


