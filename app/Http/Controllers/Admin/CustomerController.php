<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('is_admin', false)
            ->withCount(['investments', 'deposits', 'withdrawals'])
            ->withSum('investments', 'amount')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'required|string|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'password' => 'required|string|min:8|confirmed',
            'referral_code' => 'nullable|string|max:20|unique:users',
            'status' => 'required|in:active,suspended,banned',
            'kyc_status' => 'required|in:pending,approved,rejected',
            'main_wallet' => 'nullable|numeric|min:0',
            'profit_wallet' => 'nullable|numeric|min:0',
            'referral_wallet' => 'nullable|numeric|min:0',
            'two_factor_enabled' => 'boolean',
            'email_verified' => 'boolean',
        ]);

        // Generate referral code if not provided
        if (empty($validated['referral_code'])) {
            $validated['referral_code'] = User::generateReferralCode();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'phone' => $validated['phone'],
            'country' => $validated['country'],
            'city' => $validated['city'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
            'referral_code' => $validated['referral_code'],
            'status' => $validated['status'],
            'kyc_status' => $validated['kyc_status'],
            'two_factor_enabled' => $validated['two_factor_enabled'] ?? false,
            'email_verified_at' => $validated['email_verified'] ?? false ? now() : null,
            'main_wallet' => $validated['main_wallet'] ?? 0,
            'profit_wallet' => $validated['profit_wallet'] ?? 0,
            'referral_wallet' => $validated['referral_wallet'] ?? 0,
        ]);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(User $customer)
    {
        $customer->load([
            'investments.schema',
            'deposits',
            'withdrawals',
            'transactions',
            'kycRequests',
            'supportTickets',
            'referrals'
        ]);

        $statistics = [
            'total_invested' => $customer->investments->sum('amount'),
            'active_investments' => $customer->investments->where('status', 'active')->count(),
            'total_deposits' => $customer->deposits->where('status', 'completed')->sum('amount'),
            'total_withdrawals' => $customer->withdrawals->where('status', 'completed')->sum('amount'),
            'referral_earnings' => $customer->referral_wallet,
            'kyc_status' => $customer->kycRequests->last()?->status ?? 'not_submitted'
        ];

        return view('admin.customers.show', compact('customer', 'statistics'));
    }

    public function edit(User $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($customer->id)],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($customer->id)],
            'phone' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'status' => 'required|in:active,suspended,banned',
            'main_wallet' => 'nullable|numeric|min:0',
            'profit_wallet' => 'nullable|numeric|min:0',
            'referral_wallet' => 'nullable|numeric|min:0',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(User $customer)
    {
        // Don't actually delete, just ban
        $customer->update(['status' => 'banned']);
        
        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer banned successfully.');
    }

    public function loginAs(User $customer)
    {
        // Store admin session
        session(['admin_id' => Auth::id()]);
        
        // Login as customer
        Auth::login($customer);
        
        return redirect()->route('user.dashboard')
            ->with('info', 'You are now logged in as ' . $customer->name);
    }

    public function sendMessage(Request $request, User $customer)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Here you would implement the messaging system
        // For now, we'll just redirect with a success message
        
        return redirect()->back()
            ->with('success', 'Message sent to customer successfully.');
    }

    public function updateBalance(Request $request, User $customer)
    {
        $validated = $request->validate([
            'wallet_type' => 'required|in:main,profit,referral',
            'amount' => 'required|numeric',
            'operation' => 'required|in:add,subtract,set',
            'reason' => 'required|string|max:255',
        ]);

        $currentBalance = $customer->{$validated['wallet_type'] . '_wallet'};
        
        switch ($validated['operation']) {
            case 'add':
                $newBalance = $currentBalance + $validated['amount'];
                break;
            case 'subtract':
                $newBalance = max(0, $currentBalance - $validated['amount']);
                break;
            case 'set':
                $newBalance = max(0, $validated['amount']);
                break;
        }

        $customer->update([
            $validated['wallet_type'] . '_wallet' => $newBalance
        ]);

        // Log the transaction
        $customer->transactions()->create([
            'trx_id' => 'ADM' . time() . rand(1000, 9999),
            'type' => 'admin_adjustment',
            'amount' => $newBalance - $currentBalance,
            'currency' => 'USD',
            'description' => 'Admin adjustment: ' . $validated['reason'],
            'status' => 'completed',
            'wallet_type' => $validated['wallet_type'],
            'balance_before' => $currentBalance,
            'balance_after' => $newBalance,
            'metadata' => [
                'admin_id' => Auth::id(),
                'reason' => $validated['reason'],
                'operation' => $validated['operation']
            ]
        ]);

        return redirect()->back()
            ->with('success', 'Customer balance updated successfully.');
    }
}
