@extends('layouts.admin')

@section('title', 'TDFX - Create Investment')
@section('page-title', 'Create Investment')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Create New Investment</h3>
                    <p class="mt-1 text-sm text-gray-500">Create a new investment for a user in a specific schema.</p>
                </div>
                <a href="{{ route('admin.investments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Investments
                </a>
            </div>
        </div>
    </div>

    <!-- Create Investment Form -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <form method="POST" action="{{ route('admin.investments.store') }}" class="space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- User Selection -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">User Selection</h4>
                        
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700">Select User *</label>
                            <select name="user_id" id="user_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="">Choose a user</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }}) - Balance: ${{ number_format($user->main_wallet, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="user-balance-display" class="hidden">
                            <label class="block text-sm font-medium text-gray-500">Current Balance</label>
                            <p class="mt-1 text-sm text-gray-900" id="user-balance">$0.00</p>
                        </div>
                    </div>

                    <!-- Schema Selection -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2">Schema Selection</h4>
                        
                        <div>
                            <label for="schema_id" class="block text-sm font-medium text-gray-700">Select Schema *</label>
                            <select name="schema_id" id="schema_id" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                                <option value="">Choose a schema</option>
                                @foreach($schemas as $schema)
                                    <option value="{{ $schema->id }}" {{ old('schema_id') == $schema->id ? 'selected' : '' }}
                                        data-min="{{ $schema->min_amount }}"
                                        data-max="{{ $schema->max_amount }}"
                                        data-profit-rate="{{ $schema->daily_profit_rate ?? 'N/A' }}"
                                        data-duration="{{ $schema->duration_days ?? 'N/A' }}">
                                        {{ $schema->name }} - ${{ number_format($schema->min_amount, 2) }} to ${{ number_format($schema->max_amount, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('schema_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="schema-details" class="hidden">
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Daily Profit Rate</label>
                                    <p class="mt-1 text-gray-900" id="schema-profit-rate">N/A</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Duration</label>
                                    <p class="mt-1 text-gray-900" id="schema-duration">N/A</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Min Amount</label>
                                    <p class="mt-1 text-gray-900" id="schema-min">$0.00</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Max Amount</label>
                                    <p class="mt-1 text-gray-900" id="schema-max">$0.00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Investment Details -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Investment Details</h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">Investment Amount *</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 sm:text-sm">$</span>
                                </div>
                                <input type="number" name="amount" id="amount" value="{{ old('amount') }}" step="0.01" min="1" required class="pl-7 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="0.00">
                            </div>
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500" id="amount-hint">Enter amount between schema limits</p>
                        </div>

                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                            <input type="datetime-local" name="start_date" id="start_date" value="{{ old('start_date') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm">
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Leave empty to start immediately</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-tdfx-green-500 focus:border-tdfx-green-500 sm:text-sm" placeholder="Enter any notes about this investment">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Investment Summary -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-lg font-medium text-gray-900 border-b border-gray-200 pb-2 mb-4">Investment Summary</h4>
                    
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Selected User</label>
                                <p class="mt-1 text-gray-900" id="summary-user">Not selected</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Selected Schema</label>
                                <p class="mt-1 text-gray-900" id="summary-schema">Not selected</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Investment Amount</label>
                                <p class="mt-1 text-gray-900" id="summary-amount">$0.00</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Balance After Investment:</span>
                                <span class="text-lg font-semibold text-gray-900" id="summary-balance-after">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.investments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-tdfx-green-600 hover:bg-tdfx-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-tdfx-green-500">
                        <i class="fas fa-plus mr-2"></i>Create Investment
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
    const userSelect = document.getElementById('user_id');
    const schemaSelect = document.getElementById('schema_id');
    const amountInput = document.getElementById('amount');
    const startDateInput = document.getElementById('start_date');
    
    // Set default start date to now
    if (!startDateInput.value) {
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        startDateInput.value = now.toISOString().slice(0, 16);
    }

    // User selection change
    userSelect.addEventListener('change', function() {
        updateUserBalance();
        updateSummary();
    });

    // Schema selection change
    schemaSelect.addEventListener('change', function() {
        updateSchemaDetails();
        updateSummary();
    });

    // Amount input change
    amountInput.addEventListener('input', function() {
        updateSummary();
        validateAmount();
    });

    function updateUserBalance() {
        const selectedOption = userSelect.options[userSelect.selectedIndex];
        const balanceDisplay = document.getElementById('user-balance-display');
        
        if (userSelect.value) {
            const balanceText = selectedOption.text.match(/Balance: \$([\d,]+\.?\d*)/);
            if (balanceText) {
                document.getElementById('user-balance').textContent = '$' + balanceText[1];
                balanceDisplay.classList.remove('hidden');
            }
        } else {
            balanceDisplay.classList.add('hidden');
        }
    }

    function updateSchemaDetails() {
        const selectedOption = schemaSelect.options[schemaSelect.selectedIndex];
        const detailsDisplay = document.getElementById('schema-details');
        
        if (schemaSelect.value) {
            const min = selectedOption.dataset.min;
            const max = selectedOption.dataset.max;
            const profitRate = selectedOption.dataset.profitRate;
            const duration = selectedOption.dataset.duration;
            
            document.getElementById('schema-profit-rate').textContent = profitRate + '%';
            document.getElementById('schema-duration').textContent = duration + ' days';
            document.getElementById('schema-min').textContent = '$' + parseFloat(min).toFixed(2);
            document.getElementById('schema-max').textContent = '$' + parseFloat(max).toFixed(2);
            
            detailsDisplay.classList.remove('hidden');
        } else {
            detailsDisplay.classList.add('hidden');
        }
    }

    function updateSummary() {
        const selectedUser = userSelect.options[userSelect.selectedIndex];
        const selectedSchema = schemaSelect.options[schemaSelect.selectedIndex];
        const amount = parseFloat(amountInput.value) || 0;
        
        // Update user
        if (userSelect.value) {
            const userName = selectedUser.text.split(' (')[0];
            document.getElementById('summary-user').textContent = userName;
        } else {
            document.getElementById('summary-user').textContent = 'Not selected';
        }
        
        // Update schema
        if (schemaSelect.value) {
            const schemaName = selectedSchema.text.split(' - ')[0];
            document.getElementById('summary-schema').textContent = schemaName;
        } else {
            document.getElementById('summary-schema').textContent = 'Not selected';
        }
        
        // Update amount
        document.getElementById('summary-amount').textContent = '$' + amount.toFixed(2);
        
        // Update balance after
        if (userSelect.value && amount > 0) {
            const balanceText = selectedUser.text.match(/Balance: \$([\d,]+\.?\d*)/);
            if (balanceText) {
                const currentBalance = parseFloat(balanceText[1].replace(/,/g, ''));
                const balanceAfter = currentBalance - amount;
                document.getElementById('summary-balance-after').textContent = '$' + balanceAfter.toFixed(2);
            }
        } else {
            document.getElementById('summary-balance-after').textContent = '$0.00';
        }
    }

    function validateAmount() {
        const amount = parseFloat(amountInput.value) || 0;
        const selectedSchema = schemaSelect.options[schemaSelect.selectedIndex];
        const hint = document.getElementById('amount-hint');
        
        if (schemaSelect.value && amount > 0) {
            const min = parseFloat(selectedSchema.dataset.min);
            const max = parseFloat(selectedSchema.dataset.max);
            
            if (amount < min) {
                hint.textContent = `Amount must be at least $${min.toFixed(2)}`;
                hint.className = 'mt-1 text-xs text-red-500';
                amountInput.setCustomValidity(`Amount must be at least $${min.toFixed(2)}`);
            } else if (amount > max) {
                hint.textContent = `Amount cannot exceed $${max.toFixed(2)}`;
                hint.className = 'mt-1 text-xs text-red-500';
                amountInput.setCustomValidity(`Amount cannot exceed $${max.toFixed(2)}`);
            } else {
                hint.textContent = 'Amount is within schema limits';
                hint.className = 'mt-1 text-xs text-green-500';
                amountInput.setCustomValidity('');
            }
        } else {
            hint.textContent = 'Enter amount between schema limits';
            hint.className = 'mt-1 text-xs text-gray-500';
            amountInput.setCustomValidity('');
        }
    }

    // Initialize
    updateUserBalance();
    updateSchemaDetails();
    updateSummary();
});
</script>
@endpush
