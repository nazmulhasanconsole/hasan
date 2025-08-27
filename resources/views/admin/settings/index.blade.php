@extends('layouts.admin')

@section('title', 'TDFX - Site Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.settings.global') }}" class="btn-primary text-xs">Site Settings</a>
                <a href="{{ route('admin.settings.email') }}" class="btn-secondary text-xs">Email Settings</a>
                <a href="{{ route('admin.settings.plugins') }}" class="btn-secondary text-xs">Plugin Settings</a>
            </div>
            <p class="mt-4 text-sm text-gray-600">This page is simplified. Use the tabs above to manage settings. The old add-and-table view has been removed.</p>
        </div>
    </div>
</div>
@endsection
