<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawals = Withdrawal::with(['user', 'paymentGateway'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $filters = request()->only(['status', 'payment_method', 'user_id', 'date_from', 'date_to']);

        if (request('status')) {
            $withdrawals->where('status', request('status'));
        }

        if (request('payment_method')) {
            $withdrawals->where('payment_method', request('payment_method'));
        }

        if (request('user_id')) {
            $withdrawals->where('user_id', request('user_id'));
        }

        if (request('date_from')) {
            $withdrawals->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $withdrawals->whereDate('created_at', '<=', request('date_to'));
        }

        $users = User::where('is_admin', false)->get();
        $statuses = ['pending', 'processing', 'completed', 'rejected'];
        $paymentMethods = ['bank_transfer', 'credit_card', 'paypal', 'crypto', 'skrill', 'neteller'];

        return view('admin.withdrawals.index', compact('withdrawals', 'users', 'statuses', 'paymentMethods', 'filters'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $paymentMethods = ['bank_transfer', 'credit_card', 'paypal', 'crypto', 'skrill', 'neteller'];
        $currencies = ['USD', 'EUR', 'GBP', 'BTC', 'ETH'];

        return view('admin.withdrawals.create', compact('users', 'paymentMethods', 'currencies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'payment_method' => 'required|string',
            'payment_gateway_id' => 'nullable|exists:payment_gateways,id',
            'from_wallet' => 'required|in:main,profit,referral',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,processing,completed,rejected',
            'admin_notes' => 'nullable|string|max:1000',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $walletField = $validated['from_wallet'] . '_wallet';

        // Check if user has sufficient balance
        if ($user->$walletField < $validated['amount']) {
            return redirect()->back()
                ->withErrors(['amount' => 'User does not have sufficient balance in ' . $validated['from_wallet'] . ' wallet.'])
                ->withInput();
        }

        $withdrawal = Withdrawal::create([
            'user_id' => $validated['user_id'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'payment_method' => $validated['payment_method'],
            'payment_gateway_id' => $validated['payment_gateway_id'],
            'from_wallet' => $validated['from_wallet'],
            'reference' => $validated['reference'],
            'notes' => $validated['notes'],
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
            'fee' => $validated['fee'] ?? 0,
            'trx_id' => 'WTH' . time() . rand(1000, 9999),
        ]);

        // If status is completed, deduct funds from user's wallet
        if ($validated['status'] === 'completed') {
            $this->processWithdrawal($withdrawal);
        }

        return redirect()->route('admin.withdrawals.index')
            ->with('success', 'Withdrawal created successfully.');
    }

    public function show(Withdrawal $withdrawal)
    {
        $withdrawal->load(['user', 'paymentGateway']);

        return view('admin.withdrawals.show', compact('withdrawal'));
    }

    public function edit(Withdrawal $withdrawal)
    {
        $users = User::where('role', 'user')->get();
        $paymentMethods = ['bank_transfer', 'credit_card', 'paypal', 'crypto', 'skrill', 'neteller'];
        $currencies = ['USD', 'EUR', 'GBP', 'BTC', 'ETH'];
        $statuses = ['pending', 'processing', 'completed', 'rejected'];
        $walletTypes = ['main', 'profit', 'referral'];

        return view('admin.withdrawals.edit', compact('withdrawal', 'users', 'paymentMethods', 'currencies', 'statuses', 'walletTypes'));
    }

    public function update(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'payment_method' => 'required|string',
            'payment_gateway_id' => 'nullable|exists:payment_gateways,id',
            'from_wallet' => 'required|in:main,profit,referral',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,processing,completed,rejected',
            'admin_notes' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
            'fee' => 'nullable|numeric|min:0',
        ]);

        $oldStatus = $withdrawal->status;
        $oldAmount = $withdrawal->amount;
        $oldWallet = $withdrawal->from_wallet;

        $withdrawal->update($validated);

        // Handle status changes
        if ($oldStatus !== $validated['status']) {
            if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
                $this->processWithdrawal($withdrawal);
            } elseif ($oldStatus === 'completed' && $validated['status'] !== 'completed') {
                $this->reverseWithdrawal($withdrawal, $oldAmount, $oldWallet);
            }
        }

        // Handle amount or wallet changes for completed withdrawals
        if ($oldStatus === 'completed' && $validated['status'] === 'completed' && 
            ($oldAmount !== $validated['amount'] || $oldWallet !== $validated['from_wallet'])) {
            $this->adjustWithdrawalAmount($withdrawal, $oldAmount, $validated['amount'], $oldWallet, $validated['from_wallet']);
        }

        return redirect()->route('admin.withdrawals.show', $withdrawal)
            ->with('success', 'Withdrawal updated successfully.');
    }

    public function destroy(Withdrawal $withdrawal)
    {
        // Don't allow deletion of completed withdrawals
        if ($withdrawal->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Cannot delete completed withdrawals.');
        }

        $withdrawal->delete();

        return redirect()->route('admin.withdrawals.index')
            ->with('success', 'Withdrawal deleted successfully.');
    }

    public function approve(Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending withdrawals can be approved.');
        }

        $withdrawal->update([
            'status' => 'processing',
            'admin_notes' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
        ]);

        return redirect()->back()
            ->with('success', 'Withdrawal approved and moved to processing.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        if ($withdrawal->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Cannot reject completed withdrawals.');
        }

        $withdrawal->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'admin_notes' => 'Rejected by admin on ' . now()->format('Y-m-d H:i:s') . '. Reason: ' . $validated['rejection_reason']
        ]);

        return redirect()->back()
            ->with('success', 'Withdrawal rejected successfully.');
    }

    public function complete(Withdrawal $withdrawal)
    {
        if ($withdrawal->status !== 'processing') {
            return redirect()->back()
                ->with('error', 'Only processing withdrawals can be completed.');
        }

        $withdrawal->update([
            'status' => 'completed',
            'processed_at' => now(),
            'admin_notes' => 'Completed by admin on ' . now()->format('Y-m-d H:i:s')
        ]);

        $this->processWithdrawal($withdrawal);

        return redirect()->back()
            ->with('success', 'Withdrawal completed successfully. Funds deducted from user wallet.');
    }

    private function processWithdrawal($withdrawal)
    {
        DB::transaction(function () use ($withdrawal) {
            $user = $withdrawal->user;
            $walletField = $withdrawal->from_wallet . '_wallet';
            $balanceBefore = $user->$walletField;

            // Deduct funds from user's wallet
            $user->decrement($walletField, $withdrawal->amount);

            // Create transaction record
            Transaction::create([
                'trx_id' => 'WTH' . time() . rand(1000, 9999),
                'user_id' => $withdrawal->user_id,
                'type' => 'withdrawal',
                'amount' => -$withdrawal->amount,
                'currency' => $withdrawal->currency,
                'description' => 'Withdrawal via ' . ucfirst(str_replace('_', ' ', $withdrawal->payment_method)),
                'status' => 'completed',
                'reference_type' => 'Withdrawal',
                'reference_id' => $withdrawal->id,
                'wallet_type' => $withdrawal->from_wallet,
                'fee' => $withdrawal->fee,
                'balance_before' => $balanceBefore,
                'balance_after' => $user->$walletField,
                'metadata' => [
                    'withdrawal_id' => $withdrawal->id,
                    'payment_method' => $withdrawal->payment_method,
                    'reference' => $withdrawal->reference,
                    'fee' => $withdrawal->fee
                ]
            ]);

            // Update withdrawal
            $withdrawal->update([
                'processed_at' => now()
            ]);
        });
    }

    private function reverseWithdrawal($withdrawal, $amount, $wallet)
    {
        DB::transaction(function () use ($withdrawal, $amount, $wallet) {
            $user = $withdrawal->user;
            $walletField = $wallet . '_wallet';
            $balanceBefore = $user->$walletField;

            // Return funds to user's wallet
            $user->increment($walletField, $amount);

            // Create reversal transaction
            Transaction::create([
                'trx_id' => 'REV' . time() . rand(1000, 9999),
                'user_id' => $withdrawal->user_id,
                'type' => 'withdrawal_reversed',
                'amount' => $amount,
                'currency' => $withdrawal->currency,
                'description' => 'Withdrawal reversed by admin',
                'status' => 'completed',
                'reference_type' => 'Withdrawal',
                'reference_id' => $withdrawal->id,
                'wallet_type' => $wallet,
                'balance_before' => $balanceBefore,
                'balance_after' => $user->$walletField,
                'metadata' => [
                    'withdrawal_id' => $withdrawal->id,
                    'reversed_by' => 'admin'
                ]
            ]);
        });
    }

    private function adjustWithdrawalAmount($withdrawal, $oldAmount, $newAmount, $oldWallet, $newWallet)
    {
        $oldWalletField = $oldWallet . '_wallet';
        $newWalletField = $newWallet . '_wallet';
        
        if ($oldWallet === $newWallet) {
            // Same wallet, just adjust amount
            $difference = $oldAmount - $newAmount;
            if ($difference > 0) {
                $withdrawal->user->increment($newWalletField, $difference);
            } else {
                $withdrawal->user->decrement($newWalletField, abs($difference));
            }
        } else {
            // Different wallets
            $withdrawal->user->increment($oldWalletField, $oldAmount);
            $withdrawal->user->decrement($newWalletField, $newAmount);
        }

        // Create adjustment transaction
        Transaction::create([
            'trx_id' => 'ADJ' . time() . rand(1000, 9999),
            'user_id' => $withdrawal->user_id,
            'type' => 'admin_adjustment',
            'amount' => $oldAmount - $newAmount,
            'currency' => $withdrawal->currency,
            'description' => 'Withdrawal amount/wallet adjusted by admin',
            'status' => 'completed',
            'reference_type' => 'Withdrawal',
            'reference_id' => $withdrawal->id,
            'wallet_type' => $newWallet,
            'balance_before' => $withdrawal->user->$newWalletField + $newAmount,
            'balance_after' => $withdrawal->user->$newWalletField,
            'metadata' => [
                'withdrawal_id' => $withdrawal->id,
                'old_amount' => $oldAmount,
                'new_amount' => $newAmount,
                'old_wallet' => $oldWallet,
                'new_wallet' => $newWallet
            ]
        ]);
    }

    public function export(Request $request)
    {
        $withdrawals = Withdrawal::with(['user', 'paymentGateway'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->payment_method, function ($query, $method) {
                return $query->where('payment_method', $method);
            })
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'withdrawals_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($withdrawals) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Transaction ID',
                'User',
                'Amount',
                'Currency',
                'Payment Method',
                'From Wallet',
                'Fee',
                'Net Amount',
                'Status',
                'Reference',
                'Date',
                'Processed Date'
            ]);

            foreach ($withdrawals as $withdrawal) {
                fputcsv($file, [
                    $withdrawal->trx_id,
                    $withdrawal->user->name,
                    $withdrawal->amount,
                    $withdrawal->currency,
                    $withdrawal->payment_method,
                    $withdrawal->from_wallet,
                    $withdrawal->fee,
                    $withdrawal->amount - $withdrawal->fee,
                    $withdrawal->status,
                    $withdrawal->reference,
                    $withdrawal->created_at->format('Y-m-d H:i:s'),
                    $withdrawal->processed_at ? $withdrawal->processed_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
