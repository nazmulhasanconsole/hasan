@extends('layouts.admin')

@section('title', 'TDFX - Site Settings')
@section('page-title', 'Site Settings')

@section('content')
<div class="space-y-6">
    <!-- Top Tabs -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.settings.global') }}" class="btn-primary text-xs">Site Settings</a>
                <a href="{{ route('admin.settings.email') }}" class="btn-secondary text-xs">Email Settings</a>
                <a href="{{ route('admin.settings.plugins') }}" class="btn-secondary text-xs">Plugin Settings</a>
                <a href="{{ route('admin.settings.cron') }}" class="btn-secondary text-xs">Cron Jobs</a>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.save') }}">
        @csrf
        <!-- Main Grid: left content (Global/Permission/Fee/Limits) and right content (Maintenance/GDPR) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Column -->
        <div class="space-y-6">
            <!-- Global Settings Card -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Global</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Site Name</label>
                            <input name="site_name" value="{{ $settings['site_name'] ?? 'TDFX' }}" class="mt-1 form-input w-full" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Site URL</label>
                            <input name="site_url" value="{{ $settings['site_url'] ?? url('/') }}" class="mt-1 form-input w-full" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Default Currency</label>
                            <input name="site_currency" value="{{ $settings['site_currency'] ?? 'USD' }}" class="mt-1 form-input w-full" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Timezone</label>
                            <input name="site_timezone" value="{{ $settings['site_timezone'] ?? 'UTC' }}" class="mt-1 form-input w-full" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permission Settings Card -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Permission Settings</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @php($on = fn($k) => (bool)($settings[$k] ?? false))
                        <label class="flex items-center justify-between text-sm">Email Verification <input type="hidden" name="perm_email_verification" value="0"><input type="checkbox" name="perm_email_verification" {{ $on('perm_email_verification') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">KYC Verification <input type="hidden" name="perm_kyc" value="0"><input type="checkbox" name="perm_kyc" {{ $on('perm_kyc') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">2FA Verification <input type="hidden" name="perm_2fa" value="0"><input type="checkbox" name="perm_2fa" {{ $on('perm_2fa') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">Account Creation <input type="hidden" name="perm_account_creation" value="0"><input type="checkbox" name="perm_account_creation" {{ $on('perm_account_creation') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">User Deposit <input type="hidden" name="perm_deposit" value="0"><input type="checkbox" name="perm_deposit" {{ $on('perm_deposit') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">User Withdraw <input type="hidden" name="perm_withdraw" value="0"><input type="checkbox" name="perm_withdraw" {{ $on('perm_withdraw') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">User Send Money <input type="hidden" name="perm_send_money" value="0"><input type="checkbox" name="perm_send_money" {{ $on('perm_send_money') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">User Referral <input type="hidden" name="perm_referral" value="0"><input type="checkbox" name="perm_referral" {{ $on('perm_referral') ? 'checked' : '' }} class="ml-3"></label>
                        <label class="flex items-center justify-between text-sm">Signup Bonus <input type="hidden" name="perm_signup_bonus" value="0"><input type="checkbox" name="perm_signup_bonus" {{ $on('perm_signup_bonus') ? 'checked' : '' }} class="ml-3"></label>
                    </div>
                </div>
            </div>

            <!-- Site Fee Card -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Site Fee</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Deposit Fee (%)</label>
                            <input name="fee_deposit" value="{{ $settings['fee_deposit'] ?? 0 }}" class="mt-1 form-input w-full" type="number" step="0.01" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Withdraw Fee (%)</label>
                            <input name="fee_withdraw" value="{{ $settings['fee_withdraw'] ?? 0 }}" class="mt-1 form-input w-full" type="number" step="0.01" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Limits & Bonus Card -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Limits & Bonus</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Min Deposit</label>
                            <input name="limit_min_deposit" value="{{ $settings['limit_min_deposit'] ?? 0 }}" class="mt-1 form-input w-full" type="number" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Max Deposit</label>
                            <input name="limit_max_deposit" value="{{ $settings['limit_max_deposit'] ?? 0 }}" class="mt-1 form-input w-full" type="number" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Signup Bonus ($)</label>
                            <input name="bonus_signup" value="{{ $settings['bonus_signup'] ?? 0 }}" class="mt-1 form-input w-full" type="number" step="0.01" />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Maintenance Card -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Site Maintenance</h3>
                    <label class="inline-flex items-center text-sm">Enable Maintenance <input type="hidden" name="maintenance_enabled" value="0"><input type="checkbox" name="maintenance_enabled" class="ml-3" {{ (bool)($settings['maintenance_enabled'] ?? false) ? 'checked' : '' }} /></label>
                </div>
            </div>

            <!-- GDPR Card -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">GDPR</h3>
                    <div class="space-y-3">
                        <label class="flex items-center justify-between text-sm">Cookie Consent <input type="hidden" name="gdpr_cookie_consent" value="0"><input type="checkbox" name="gdpr_cookie_consent" class="ml-3" {{ (bool)($settings['gdpr_cookie_consent'] ?? false) ? 'checked' : '' }}></label>
                        <label class="flex items-center justify-between text-sm">Data Export <input type="hidden" name="gdpr_data_export" value="0"><input type="checkbox" name="gdpr_data_export" class="ml-3" {{ (bool)($settings['gdpr_data_export'] ?? false) ? 'checked' : '' }}></label>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6 flex justify-end">
                    <button class="btn-primary" type="submit">Save Changes</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
