@extends('layouts.admin')

@section('title', 'TDFX - Edit Investment Schema')
@section('page-title', 'Edit Investment Schema')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Investment Schema</h3>
                    <p class="mt-1 text-sm text-gray-500">Update the investment plan: {{ $schema->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.schemas.show', $schema) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-eye mr-2"></i>View
                    </a>
                    <a href="{{ route('admin.schemas.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Schema Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.schemas.update', $schema) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Closed weekdays (no profit)</label>
                @php($days=['sun'=>'Sunday','mon'=>'Monday','tue'=>'Tuesday','wed'=>'Wednesday','thu'=>'Thursday','fri'=>'Friday','sat'=>'Saturday'])
                @php($closed = collect($schema->closed_weekdays ?? []))
                <div class="mt-1 grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach($days as $k=>$label)
                    <label class="inline-flex items-center text-sm"><input type="checkbox" name="closed_weekdays[]" value="{{ $k }}" class="mr-2" {{ $closed->contains($k) ? 'checked' : '' }}> {{ $label }}</label>
                    @endforeach
                </div>
            </div>
                    <!-- Basic Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Basic Information</h4>
                        
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Schema Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $schema->name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter schema name">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                            <textarea name="description" id="description" rows="4" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter schema description">{{ old('description', $schema->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700">Category *</label>
                            <input type="text" name="category" id="category" value="{{ old('category', $schema->category) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter category">
                            @error('category')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="risk_level" class="block text-sm font-medium text-gray-700">Risk Level *</label>
                            <select name="risk_level" id="risk_level" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="low" {{ old('risk_level', $schema->risk_level) == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('risk_level', $schema->risk_level) == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('risk_level', $schema->risk_level) == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('risk_level')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Investment Parameters -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Investment Parameters</h4>
                        
                        <div>
                            <label for="min_amount" class="block text-sm font-medium text-gray-700">Minimum Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="min_amount" id="min_amount" value="{{ old('min_amount', $schema->min_amount) }}" step="0.01" min="1" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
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
                                <input type="number" name="max_amount" id="max_amount" value="{{ old('max_amount', $schema->max_amount) }}" step="0.01" min="1" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('max_amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="daily_profit_rate" class="block text-sm font-medium text-gray-700">Daily Profit Rate (%) *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <input type="number" name="daily_profit_rate" id="daily_profit_rate" value="{{ old('daily_profit_rate', $schema->daily_profit_rate) }}" step="0.01" min="0.01" max="100" required class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">%</span>
                                </div>
                            </div>
                            @error('daily_profit_rate')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="duration_days" class="block text-sm font-medium text-gray-700">Duration (Days) *</label>
                            <input type="number" name="duration_days" id="duration_days" value="{{ old('duration_days', $schema->duration_days) }}" min="1" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter duration in days">
                            @error('duration_days')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Investment Options -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Investment Options</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="capital_return" id="capital_return" value="1" {{ old('capital_return', $schema->capital_return) ? 'checked' : '' }} class="h-4 w-4 text-tdfx-green-600 focus:ring-tdfx-green-500 border-gray-300 rounded">
                                <label for="capital_return" class="ml-2 block text-sm text-gray-900">Return Capital at End</label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="profit_withdrawal" id="profit_withdrawal" value="1" {{ old('profit_withdrawal', $schema->profit_withdrawal) ? 'checked' : '' }} class="h-4 w-4 text-tdfx-green-600 focus:ring-tdfx-green-500 border-gray-300 rounded">
                                <label for="profit_withdrawal" class="ml-2 block text-sm text-gray-900">Allow Profit Withdrawal</label>
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="featured" id="featured" value="1" {{ old('featured', $schema->featured) ? 'checked' : '' }} class="h-4 w-4 text-tdfx-green-600 focus:ring-tdfx-green-500 border-gray-300 rounded">
                                <label for="featured" class="ml-2 block text-sm text-gray-900">Mark as Featured</label>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                <select name="status" id="status" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                    <option value="active" {{ old('status', $schema->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $schema->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="maintenance" {{ old('status', $schema->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                                @error('status')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700">Schema Image</label>
                                @if($schema->image)
                                    <div class="mt-2 mb-2">
                                        <img src="{{ Storage::url($schema->image) }}" alt="Current image" class="w-32 h-32 object-cover rounded-lg">
                                        <p class="text-xs text-gray-500 mt-1">Current image</p>
                                    </div>
                                @endif
                                <input type="file" name="image" id="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-tdfx-green-50 file:text-tdfx-green-700 hover:file:bg-tdfx-green-100">
                                <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                                @error('image')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Terms and Conditions -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Terms and Conditions</h4>
                    
                    <div>
                        <label for="terms_conditions" class="block text-sm font-medium text-gray-700">Terms & Conditions</label>
                        <textarea name="terms_conditions" id="terms_conditions" rows="6" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter terms and conditions for this investment schema">{{ old('terms_conditions', $schema->terms_conditions) }}</textarea>
                        @error('terms_conditions')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.schemas.show', $schema) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-save mr-2"></i>Update Schema
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-calculate max amount based on min amount
document.getElementById('min_amount').addEventListener('input', function() {
    const minAmount = parseFloat(this.value) || 0;
    const maxAmountField = document.getElementById('max_amount');
    
    if (minAmount > 0 && (!maxAmountField.value || parseFloat(maxAmountField.value) <= minAmount)) {
        maxAmountField.value = (minAmount * 10).toFixed(2);
    }
});

// Validate max amount is greater than min amount
document.getElementById('max_amount').addEventListener('blur', function() {
    const minAmount = parseFloat(document.getElementById('min_amount').value) || 0;
    const maxAmount = parseFloat(this.value) || 0;
    
    if (maxAmount <= minAmount) {
        this.setCustomValidity('Maximum amount must be greater than minimum amount');
    } else {
        this.setCustomValidity('');
    }
});
</script>
@endpush
