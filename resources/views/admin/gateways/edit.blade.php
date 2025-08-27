@extends('layouts.admin')

@section('title', 'TDFX - Edit Payment Gateway')
@section('page-title', 'Edit Payment Gateway')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    @if($gateway->logo)
                        <div class="flex-shrink-0 h-16 w-16 mr-4">
                            <img class="h-16 w-16 rounded-lg object-cover" src="{{ asset('storage/' . $gateway->logo) }}" alt="{{ $gateway->name }} logo">
                        </div>
                    @else
                        <div class="flex-shrink-0 h-16 w-16 mr-4">
                            <div class="h-16 w-16 rounded-lg bg-tdfx-green-100 flex items-center justify-center">
                                <i class="fas fa-credit-card text-tdfx-green-600 text-2xl"></i>
                            </div>
                        </div>
                    @endif
                    <div>
                        <h3 class="text-2xl leading-6 font-medium text-gray-900">Edit {{ $gateway->name }}</h3>
                        <p class="mt-1 text-sm text-gray-500">Update payment gateway settings and configuration.</p>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.gateways.show', $gateway) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-eye mr-2"></i>View Gateway
                    </a>
                    <a href="{{ route('admin.gateways.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Gateways
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Gateway Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.gateways.update', $gateway) }}" class="space-y-6" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h4>
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Gateway Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $gateway->name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., Stripe, PayPal, Bitcoin">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="code" class="block text-sm font-medium text-gray-700">Gateway Code *</label>
                            <input type="text" name="code" id="code" value="{{ old('code', $gateway->code) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="e.g., stripe, paypal, bitcoin">
                            @error('code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Unique identifier for the gateway (lowercase, no spaces)</p>
                        </div>

                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Gateway Type *</label>
                            <select name="type" id="type" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="">Choose gateway type</option>
                                <option value="deposit" {{ old('type', $gateway->type) == 'deposit' ? 'selected' : '' }}>Deposit Only</option>
                                <option value="withdrawal" {{ old('type', $gateway->type) == 'withdrawal' ? 'selected' : '' }}>Withdrawal Only</option>
                                <option value="both" {{ old('type', $gateway->type) == 'both' ? 'selected' : '' }}>Both (Deposit & Withdrawal)</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Brief description of the payment gateway">{{ old('description', $gateway->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Configuration -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Configuration</h4>
                        
                        <div>
                            <label for="supported_currencies" class="block text-sm font-medium text-gray-700">Supported Currencies *</label>
                            <select name="supported_currencies[]" id="supported_currencies" multiple required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="USD" {{ in_array('USD', old('supported_currencies', $gateway->supported_currencies ?? [])) ? 'selected' : '' }}>USD - US Dollar</option>
                                <option value="EUR" {{ in_array('EUR', old('supported_currencies', $gateway->supported_currencies ?? [])) ? 'selected' : '' }}>EUR - Euro</option>
                                <option value="GBP" {{ in_array('GBP', old('supported_currencies', $gateway->supported_currencies ?? [])) ? 'selected' : '' }}>GBP - British Pound</option>
                                <option value="BTC" {{ in_array('BTC', old('supported_currencies', $gateway->supported_currencies ?? [])) ? 'selected' : '' }}>BTC - Bitcoin</option>
                                <option value="ETH" {{ in_array('ETH', old('supported_currencies', $gateway->supported_currencies ?? [])) ? 'selected' : '' }}>ETH - Ethereum</option>
                                <option value="LTC" {{ in_array('LTC', old('supported_currencies', $gateway->supported_currencies ?? [])) ? 'selected' : '' }}>LTC - Litecoin</option>
                            </select>
                            @error('supported_currencies')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Hold Ctrl/Cmd to select multiple currencies</p>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                            <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="active" {{ old('status', $gateway->status) == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $gateway->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="maintenance" {{ old('status', $gateway->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="is_active" class="flex items-center">
                                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $gateway->is_active) ? 'checked' : '' }} class="h-4 w-4 text-tdfx-green-600 focus:ring-tdfx-green-500 border-gray-300 rounded">
                                <span class="ml-2 text-sm text-gray-700">Enable Gateway</span>
                            </label>
                            @error('is_active')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Amount Limits -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Amount Limits</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="min_amount" class="block text-sm font-medium text-gray-700">Minimum Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="min_amount" id="min_amount" value="{{ old('min_amount', $gateway->min_amount) }}" step="0.01" min="0" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('min_amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="max_amount" class="block text-sm font-medium text-gray-700">Maximum Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="max_amount" id="max_amount" value="{{ old('max_amount', $gateway->max_amount) }}" step="0.01" min="0" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('max_amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Fee Structure -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Fee Structure</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="fee_percentage" class="block text-sm font-medium text-gray-700">Fee Percentage (%)</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" name="fee_percentage" id="fee_percentage" value="{{ old('fee_percentage', $gateway->fee_percentage) }}" step="0.01" min="0" max="100" class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">%</span>
                                </div>
                            </div>
                            @error('fee_percentage')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="fee_fixed" class="block text-sm font-medium text-gray-700">Fixed Fee ($)</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="fee_fixed" id="fee_fixed" value="{{ old('fee_fixed', $gateway->fee_fixed) }}" step="0.01" min="0" class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('fee_fixed')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Set both to 0 for no fees, or use either percentage or fixed fee</p>
                </div>

                <!-- Additional Settings -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Additional Settings</h4>
                    
                    <div>
                        <label for="config" class="block text-sm font-medium text-gray-700">Configuration (JSON)</label>
                        <textarea name="config" id="config" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm font-mono text-sm" placeholder='{"api_key": "", "webhook_url": "", "sandbox": true}'>{{ old('config', $gateway->config ? json_encode($gateway->config, JSON_PRETTY_PRINT) : '') }}</textarea>
                        @error('config')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Optional JSON configuration for API keys, webhooks, etc.</p>
                    </div>

                    <div class="mt-4">
                        <label for="logo" class="block text-sm font-medium text-gray-700">Gateway Logo</label>
                        @if($gateway->logo)
                            <div class="mt-2 mb-2">
                                <img src="{{ asset('storage/' . $gateway->logo) }}" alt="Current logo" class="h-20 w-20 rounded-lg object-cover">
                                <p class="text-xs text-gray-500 mt-1">Current logo</p>
                            </div>
                        @endif
                        <input type="file" name="logo" id="logo" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-tdfx-green-50 file:text-tdfx-green-700 hover:file:bg-tdfx-green-100">
                        @error('logo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Upload a new logo image (PNG, JPG, SVG - max 2MB). Leave empty to keep current logo.</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.gateways.show', $gateway) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-save mr-2"></i>Update Gateway
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validate min/max amounts
    const minAmountField = document.getElementById('min_amount');
    const maxAmountField = document.getElementById('max_amount');
    
    maxAmountField.addEventListener('blur', function() {
        const min = parseFloat(minAmountField.value) || 0;
        const max = parseFloat(this.value) || 0;
        
        if (max <= min) {
            this.setCustomValidity('Maximum amount must be greater than minimum amount');
        } else {
            this.setCustomValidity('');
        }
    });
    
    minAmountField.addEventListener('blur', function() {
        const min = parseFloat(this.value) || 0;
        const max = parseFloat(maxAmountField.value) || 0;
        
        if (max > 0 && min >= max) {
            this.setCustomValidity('Minimum amount must be less than maximum amount');
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush
