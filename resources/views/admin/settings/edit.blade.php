@extends('layouts.admin')

@section('title', 'TDFX - Edit Site Setting')
@section('page-title', 'Edit Site Setting')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.settings.update', $setting) }}" class="space-y-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Setting Key *</label>
                        <input name="key" value="{{ old('key', $setting->key) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., site_name, maintenance_mode" />
                        @error('key')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Setting Type</label>
                        <select name="type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="text" {{ old('type', $setting->type) == 'text' ? 'selected' : '' }}>Text</option>
                            <option value="number" {{ old('type', $setting->type) == 'number' ? 'selected' : '' }}>Number</option>
                            <option value="boolean" {{ old('type', $setting->type) == 'boolean' ? 'selected' : '' }}>Boolean</option>
                            <option value="json" {{ old('type', $setting->type) == 'json' ? 'selected' : '' }}>JSON</option>
                            <option value="url" {{ old('type', $setting->type) == 'url' ? 'selected' : '' }}>URL</option>
                            <option value="email" {{ old('type', $setting->type) == 'email' ? 'selected' : '' }}>Email</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Setting Value *</label>
                        <input name="value" value="{{ old('value', $setting->value) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter the setting value" />
                        @error('value')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Describe what this setting controls">{{ old('description', $setting->description) }}</textarea>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Cancel</a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700">Update Setting</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
