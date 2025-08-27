<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user'])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $filters = request()->only(['type', 'status', 'user_id', 'date_from', 'date_to', 'wallet_type']);

        if (request('type')) {
            $transactions->where('type', request('type'));
        }

        if (request('status')) {
            $transactions->where('status', request('status'));
        }

        if (request('user_id')) {
            $transactions->where('user_id', request('user_id'));
        }

        if (request('wallet_type')) {
            $transactions->where('wallet_type', request('wallet_type'));
        }

        if (request('date_from')) {
            $transactions->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $transactions->whereDate('created_at', '<=', request('date_to'));
        }

        $users = User::where('is_admin', false)->get();
        $types = Transaction::distinct()->pluck('type');
        $statuses = Transaction::distinct()->pluck('status');
        $walletTypes = Transaction::distinct()->pluck('wallet_type');

        return view('admin.transactions.index', compact('transactions', 'users', 'types', 'statuses', 'walletTypes', 'filters'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $types = [
            'deposit' => 'Deposit',
            'withdrawal' => 'Withdrawal',
            'investment' => 'Investment',
            'profit' => 'Profit',
            'referral_bonus' => 'Referral Bonus',
            'admin_adjustment' => 'Admin Adjustment',
            'wallet_transfer' => 'Wallet Transfer',
            'user_transfer' => 'User Transfer',
        ];

        return view('admin.transactions.create', compact('users', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|string',
            'amount' => 'required|numeric',
            'currency' => 'required|string|max:10',
            'description' => 'required|string|max:255',
            'status' => 'required|in:pending,completed,failed,cancelled',
            'wallet_type' => 'required|in:main,profit,referral',
            'fee' => 'nullable|numeric|min:0',
            'reference_type' => 'nullable|string|max:100',
            'reference_id' => 'nullable|integer',
            'metadata' => 'nullable|array',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $walletField = $validated['wallet_type'] . '_wallet';
        $balanceBefore = $user->$walletField;

        DB::transaction(function () use ($validated, $user, $walletField, $balanceBefore) {
            // Create transaction
            $transaction = Transaction::create([
                'trx_id' => 'ADM' . time() . rand(1000, 9999),
                'user_id' => $validated['user_id'],
                'type' => $validated['type'],
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'description' => $validated['description'],
                'status' => $validated['status'],
                'reference_type' => $validated['reference_type'],
                'reference_id' => $validated['reference_id'],
                'fee' => $validated['fee'] ?? 0,
                'wallet_type' => $validated['wallet_type'],
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceBefore + $validated['amount'],
                'metadata' => $validated['metadata'] ?? [],
            ]);

            // Update user wallet if transaction is completed
            if ($validated['status'] === 'completed') {
                $user->increment($walletField, $validated['amount']);
                
                // Update transaction with new balance
                $transaction->update([
                    'balance_after' => $user->$walletField
                ]);
            }
        });

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['user']);

        return view('admin.transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $users = User::where('role', 'user')->get();
        $types = [
            'deposit' => 'Deposit',
            'withdrawal' => 'Withdrawal',
            'investment' => 'Investment',
            'profit' => 'Profit',
            'referral_bonus' => 'Referral Bonus',
            'admin_adjustment' => 'Admin Adjustment',
            'wallet_transfer' => 'Wallet Transfer',
            'user_transfer' => 'User Transfer',
        ];

        return view('admin.transactions.edit', compact('transaction', 'users', 'types'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'amount' => 'required|numeric',
            'currency' => 'required|string|max:10',
            'description' => 'required|string|max:255',
            'status' => 'required|in:pending,completed,failed,cancelled',
            'wallet_type' => 'required|in:main,profit,referral',
            'fee' => 'nullable|numeric|min:0',
            'reference_type' => 'nullable|string|max:100',
            'reference_id' => 'nullable|integer',
            'metadata' => 'nullable|array',
        ]);

        $oldAmount = $transaction->amount;
        $oldStatus = $transaction->status;
        $oldWalletType = $transaction->wallet_type;

        $transaction->update($validated);

        // Handle status or amount changes
        if ($oldStatus !== $validated['status'] || $oldAmount !== $validated['amount'] || $oldWalletType !== $validated['wallet_type']) {
            $this->handleTransactionChange($transaction, $oldAmount, $oldStatus, $oldWalletType);
        }

        return redirect()->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        // Don't allow deletion of completed transactions
        if ($transaction->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Cannot delete completed transactions.');
        }

        $transaction->delete();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }

    private function handleTransactionChange($transaction, $oldAmount, $oldStatus, $oldWalletType)
    {
        $user = $transaction->user;
        $oldWalletField = $oldWalletType . '_wallet';
        $newWalletField = $transaction->wallet_type . '_wallet';

        DB::transaction(function () use ($transaction, $user, $oldAmount, $oldStatus, $oldWalletField, $newWalletField) {
            // Revert old transaction effects
            if ($oldStatus === 'completed') {
                $user->decrement($oldWalletField, $oldAmount);
            }

            // Apply new transaction effects
            if ($transaction->status === 'completed') {
                $user->increment($newWalletField, $transaction->amount);
            }

            // Update transaction balances
            $transaction->update([
                'balance_before' => $user->$newWalletField - $transaction->amount,
                'balance_after' => $user->$newWalletField
            ]);
        });
    }

    public function export(Request $request)
    {
        $transactions = Transaction::with(['user'])
            ->when($request->type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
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

        $filename = 'transactions_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Transaction ID',
                'User',
                'Type',
                'Amount',
                'Currency',
                'Status',
                'Wallet Type',
                'Description',
                'Date',
                'Balance Before',
                'Balance After'
            ]);

            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->trx_id,
                    $transaction->user->name,
                    $transaction->type,
                    $transaction->amount,
                    $transaction->currency,
                    $transaction->status,
                    $transaction->wallet_type,
                    $transaction->description,
                    $transaction->created_at->format('Y-m-d H:i:s'),
                    $transaction->balance_before,
                    $transaction->balance_after
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
