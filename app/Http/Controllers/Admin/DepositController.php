<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DepositController extends Controller
{
    public function index()
    {
        $deposits = Deposit::with(['user', 'paymentGateway'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $filters = request()->only(['status', 'payment_method', 'user_id', 'date_from', 'date_to']);

        if (request('status')) {
            $deposits->where('status', request('status'));
        }

        if (request('payment_method')) {
            $deposits->where('payment_method', request('payment_method'));
        }

        if (request('user_id')) {
            $deposits->where('user_id', request('user_id'));
        }

        if (request('date_from')) {
            $deposits->whereDate('created_at', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $deposits->whereDate('created_at', '<=', request('date_to'));
        }

        $users = User::where('is_admin', false)->get();
        $statuses = ['pending', 'processing', 'completed', 'rejected'];
        $paymentMethods = ['bank_transfer', 'credit_card', 'paypal', 'crypto', 'skrill', 'neteller'];

        return view('admin.deposits.index', compact('deposits', 'users', 'statuses', 'paymentMethods', 'filters'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $paymentMethods = ['bank_transfer', 'credit_card', 'paypal', 'crypto', 'skrill', 'neteller'];
        $currencies = ['USD', 'EUR', 'GBP', 'BTC', 'ETH'];

        return view('admin.deposits.create', compact('users', 'paymentMethods', 'currencies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'payment_method' => 'required|string',
            'payment_gateway_id' => 'nullable|exists:payment_gateways,id',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,processing,completed,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $deposit = Deposit::create([
            'user_id' => $validated['user_id'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'],
            'payment_method' => $validated['payment_method'],
            'payment_gateway_id' => $validated['payment_gateway_id'],
            'reference' => $validated['reference'],
            'notes' => $validated['notes'],
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'],
            'trx_id' => 'DEP' . time() . rand(1000, 9999),
        ]);

        // If status is completed, add funds to user's main wallet
        if ($validated['status'] === 'completed') {
            $this->processDeposit($deposit);
        }

        return redirect()->route('admin.deposits.index')
            ->with('success', 'Deposit created successfully.');
    }

    public function show(Deposit $deposit)
    {
        $deposit->load(['user', 'paymentGateway']);

        return view('admin.deposits.show', compact('deposit'));
    }

    public function edit(Deposit $deposit)
    {
        $users = User::where('role', 'user')->get();
        $paymentMethods = ['bank_transfer', 'credit_card', 'paypal', 'crypto', 'skrill', 'neteller'];
        $currencies = ['USD', 'EUR', 'GBP', 'BTC', 'ETH'];
        $statuses = ['pending', 'processing', 'completed', 'rejected'];

        return view('admin.deposits.edit', compact('deposit', 'users', 'paymentMethods', 'currencies', 'statuses'));
    }

    public function update(Request $request, Deposit $deposit)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'payment_method' => 'required|string',
            'payment_gateway_id' => 'nullable|exists:payment_gateways,id',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,processing,completed,rejected',
            'admin_notes' => 'nullable|string|max:1000',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $deposit->status;
        $oldAmount = $deposit->amount;

        $deposit->update($validated);

        // Handle status changes
        if ($oldStatus !== $validated['status']) {
            if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
                $this->processDeposit($deposit);
            } elseif ($oldStatus === 'completed' && $validated['status'] !== 'completed') {
                $this->reverseDeposit($deposit, $oldAmount);
            }
        }

        // Handle amount changes for completed deposits
        if ($oldStatus === 'completed' && $validated['status'] === 'completed' && $oldAmount !== $validated['amount']) {
            $this->adjustDepositAmount($deposit, $oldAmount, $validated['amount']);
        }

        return redirect()->route('admin.deposits.show', $deposit)
            ->with('success', 'Deposit updated successfully.');
    }

    public function destroy(Deposit $deposit)
    {
        // Don't allow deletion of completed deposits
        if ($deposit->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Cannot delete completed deposits.');
        }

        // Delete payment proof if exists
        if ($deposit->payment_proof) {
            Storage::disk('public')->delete($deposit->payment_proof);
        }

        $deposit->delete();

        return redirect()->route('admin.deposits.index')
            ->with('success', 'Deposit deleted successfully.');
    }

    public function approve(Deposit $deposit)
    {
        if ($deposit->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'Only pending deposits can be approved.');
        }

        $deposit->update([
            'status' => 'completed',
            'processed_at' => now(),
            'admin_notes' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s')
        ]);

        $this->processDeposit($deposit);

        return redirect()->back()
            ->with('success', 'Deposit approved successfully. Funds added to user wallet.');
    }

    public function reject(Request $request, Deposit $deposit)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        if ($deposit->status === 'completed') {
            return redirect()->back()
                ->with('error', 'Cannot reject completed deposits.');
        }

        $deposit->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'admin_notes' => 'Rejected by admin on ' . now()->format('Y-m-d H:i:s') . '. Reason: ' . $validated['rejection_reason']
        ]);

        return redirect()->back()
            ->with('success', 'Deposit rejected successfully.');
    }

    private function processDeposit($deposit)
    {
        DB::transaction(function () use ($deposit) {
            $user = $deposit->user;
            $balanceBefore = $user->main_wallet;

            // Add funds to user's main wallet
            $user->increment('main_wallet', $deposit->amount);

            // Create transaction record
            Transaction::create([
                'trx_id' => 'DEP' . time() . rand(1000, 9999),
                'user_id' => $deposit->user_id,
                'type' => 'deposit',
                'amount' => $deposit->amount,
                'currency' => $deposit->currency,
                'description' => 'Deposit via ' . ucfirst(str_replace('_', ' ', $deposit->payment_method)),
                'status' => 'completed',
                'reference_type' => 'Deposit',
                'reference_id' => $deposit->id,
                'wallet_type' => 'main',
                'balance_before' => $balanceBefore,
                'balance_after' => $user->main_wallet,
                'metadata' => [
                    'deposit_id' => $deposit->id,
                    'payment_method' => $deposit->payment_method,
                    'reference' => $deposit->reference
                ]
            ]);

            // Update deposit
            $deposit->update([
                'processed_at' => now()
            ]);
        });
    }

    private function reverseDeposit($deposit, $amount)
    {
        DB::transaction(function () use ($deposit, $amount) {
            $user = $deposit->user;
            $balanceBefore = $user->main_wallet;

            // Remove funds from user's main wallet
            $user->decrement('main_wallet', $amount);

            // Create reversal transaction
            Transaction::create([
                'trx_id' => 'REV' . time() . rand(1000, 9999),
                'user_id' => $deposit->user_id,
                'type' => 'deposit_reversed',
                'amount' => -$amount,
                'currency' => $deposit->currency,
                'description' => 'Deposit reversed by admin',
                'status' => 'completed',
                'reference_type' => 'Deposit',
                'reference_id' => $deposit->id,
                'wallet_type' => 'main',
                'balance_before' => $balanceBefore,
                'balance_after' => $user->main_wallet,
                'metadata' => [
                    'deposit_id' => $deposit->id,
                    'reversed_by' => 'admin'
                ]
            ]);
        });
    }

    private function adjustDepositAmount($deposit, $oldAmount, $newAmount)
    {
        $difference = $newAmount - $oldAmount;
        
        if ($difference > 0) {
            // Add the difference
            $deposit->user->increment('main_wallet', $difference);
        } else {
            // Subtract the difference
            $deposit->user->decrement('main_wallet', abs($difference));
        }

        // Create adjustment transaction
        Transaction::create([
            'trx_id' => 'ADJ' . time() . rand(1000, 9999),
            'user_id' => $deposit->user_id,
            'type' => 'admin_adjustment',
            'amount' => $difference,
            'currency' => $deposit->currency,
            'description' => 'Deposit amount adjusted by admin',
            'status' => 'completed',
            'reference_type' => 'Deposit',
            'reference_id' => $deposit->id,
            'wallet_type' => 'main',
            'balance_before' => $deposit->user->main_wallet - $difference,
            'balance_after' => $deposit->user->main_wallet,
            'metadata' => [
                'deposit_id' => $deposit->id,
                'old_amount' => $oldAmount,
                'new_amount' => $newAmount
            ]
        ]);
    }

    public function export(Request $request)
    {
        $deposits = Deposit::with(['user', 'paymentGateway'])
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

        $filename = 'deposits_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($deposits) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Transaction ID',
                'User',
                'Amount',
                'Currency',
                'Payment Method',
                'Status',
                'Reference',
                'Date',
                'Processed Date'
            ]);

            foreach ($deposits as $deposit) {
                fputcsv($file, [
                    $deposit->trx_id,
                    $deposit->user->name,
                    $deposit->amount,
                    $deposit->currency,
                    $deposit->payment_method,
                    $deposit->status,
                    $deposit->reference,
                    $deposit->created_at->format('Y-m-d H:i:s'),
                    $deposit->processed_at ? $deposit->processed_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
