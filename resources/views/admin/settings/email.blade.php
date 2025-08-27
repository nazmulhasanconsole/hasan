@extends('layouts.admin')

@section('title', 'TDFX - Site Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-wrap gap-2 mb-4">
                <a href="{{ route('admin.settings.global') }}" class="btn-secondary text-xs">Site Settings</a>
                <a href="{{ route('admin.settings.email') }}" class="btn-primary text-xs">Email Settings</a>
                <a href="{{ route('admin.settings.plugins') }}" class="btn-secondary text-xs">Plugin Settings</a>
            </div>

            <form method="POST" action="{{ route('admin.settings.save') }}" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SMTP Host</label>
                        <input name="smtp_host" value="{{ $settings['smtp_host'] ?? 'smtp.mailtrap.io' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">SMTP server hostname</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SMTP Port</label>
                        <input name="smtp_port" value="{{ $settings['smtp_port'] ?? '2525' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">SMTP server port</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SMTP Username</label>
                        <input name="smtp_username" value="{{ $settings['smtp_username'] ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">SMTP authentication username</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SMTP Password</label>
                        <input type="password" name="smtp_password" value="{{ $settings['smtp_password'] ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">SMTP authentication password</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">From Email</label>
                        <input name="from_email" value="{{ $settings['from_email'] ?? 'noreply@tdfx.com' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">Default sender email address</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">From Name</label>
                        <input name="from_name" value="{{ $settings['from_name'] ?? 'TDFX Team' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">Default sender name</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Encryption</label>
                        <select name="smtp_encryption" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="tls" {{ ($settings['smtp_encryption'] ?? 'tls') == 'tls' ? 'selected' : '' }}>TLS</option>
                            <option value="ssl" {{ ($settings['smtp_encryption'] ?? 'tls') == 'ssl' ? 'selected' : '' }}>SSL</option>
                            <option value="" {{ ($settings['smtp_encryption'] ?? 'tls') == '' ? 'selected' : '' }}>None</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">SMTP encryption method</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email Notifications</label>
                        <select name="email_notifications" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="1" {{ ($settings['email_notifications'] ?? '1') == '1' ? 'selected' : '' }}>Enabled</option>
                            <option value="0" {{ ($settings['email_notifications'] ?? '1') == '0' ? 'selected' : '' }}>Disabled</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Enable email notifications</p>
                    </div>
                </div>
                
                <div class="flex justify-end"><button type="submit" class="btn-primary">Save Changes</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
