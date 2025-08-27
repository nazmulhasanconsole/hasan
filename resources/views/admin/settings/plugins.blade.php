@extends('layouts.admin')

@section('title', 'TDFX - Site Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="space-y-6">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-wrap gap-2 mb-4">
                <a href="{{ route('admin.settings.global') }}" class="btn-secondary text-xs">Site Settings</a>
                <a href="{{ route('admin.settings.email') }}" class="btn-secondary text-xs">Email Settings</a>
                <a href="{{ route('admin.settings.plugins') }}" class="btn-primary text-xs">Plugin Settings</a>
            </div>

            <form method="POST" action="{{ route('admin.settings.save') }}" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Google Analytics ID</label>
                        <input name="google_analytics_id" value="{{ $settings['google_analytics_id'] ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="GA-XXXXXXXXX" />
                        <p class="text-xs text-gray-500 mt-1">Google Analytics tracking ID</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Google Analytics Enabled</label>
                        <select name="google_analytics_enabled" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="0" {{ ($settings['google_analytics_enabled'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                            <option value="1" {{ ($settings['google_analytics_enabled'] ?? '0') == '1' ? 'selected' : '' }}>Enabled</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Enable Google Analytics tracking</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Facebook Pixel ID</label>
                        <input name="facebook_pixel_id" value="{{ $settings['facebook_pixel_id'] ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="XXXXXXXXXX" />
                        <p class="text-xs text-gray-500 mt-1">Facebook Pixel tracking ID</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Facebook Pixel Enabled</label>
                        <select name="facebook_pixel_enabled" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="0" {{ ($settings['facebook_pixel_enabled'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                            <option value="1" {{ ($settings['facebook_pixel_enabled'] ?? '0') == '1' ? 'selected' : '' }}>Enabled</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Enable Facebook Pixel tracking</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Recaptcha Site Key</label>
                        <input name="recaptcha_site_key" value="{{ $settings['recaptcha_site_key'] ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">Google reCAPTCHA site key</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Recaptcha Secret Key</label>
                        <input type="password" name="recaptcha_secret_key" value="{{ $settings['recaptcha_secret_key'] ?? '' }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" />
                        <p class="text-xs text-gray-500 mt-1">Google reCAPTCHA secret key</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Recaptcha Enabled</label>
                        <select name="recaptcha_enabled" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="0" {{ ($settings['recaptcha_enabled'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                            <option value="1" {{ ($settings['recaptcha_enabled'] ?? '0') == '1' ? 'selected' : '' }}>Enabled</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Enable reCAPTCHA protection</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Social Login Enabled</label>
                        <select name="social_login_enabled" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm rounded-md">
                            <option value="0" {{ ($settings['social_login_enabled'] ?? '0') == '0' ? 'selected' : '' }}>Disabled</option>
                            <option value="1" {{ ($settings['social_login_enabled'] ?? '0') == '1' ? 'selected' : '' }}>Enabled</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Enable social media login</p>
                    </div>
                </div>
                
                <div class="flex justify-end"><button type="submit" class="btn-primary">Save Changes</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
