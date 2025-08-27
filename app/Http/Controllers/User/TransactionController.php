<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $totalTransactions = $user->transactions()->count();
        $totalDeposits = $user->transactions()->where('type', 'deposit')->sum('amount');
        $totalWithdrawals = abs($user->transactions()->where('type', 'withdrawal')->sum('amount'));
        $totalInvestments = abs($user->transactions()->where('type', 'investment')->sum('amount'));

        return view('user.transactions.index', compact(
            'transactions',
            'totalTransactions',
            'totalDeposits',
            'totalWithdrawals',
            'totalInvestments'
        ));
    }

    public function show(Transaction $transaction)
    {
        $user = Auth::user();
        
        // Ensure user can only view their own transactions
        if ($transaction->user_id !== $user->id) {
            abort(403);
        }

        return view('user.transactions.show', compact('transaction'));
    }

    public function filter(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->transactions();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by wallet type
        if ($request->filled('wallet_type')) {
            $query->where('wallet_type', $request->wallet_type);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by amount range
        if ($request->filled('amount_min')) {
            $query->where('amount', '>=', $request->amount_min);
        }

        if ($request->filled('amount_max')) {
            $query->where('amount', '<=', $request->amount_max);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'transactions' => $transactions->items(),
            'pagination' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ]
        ]);
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->transactions();

        // Apply filters
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $filename = 'transactions_' . $user->id . '_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Transaction ID',
                'Type',
                'Amount',
                'Currency',
                'Description',
                'Status',
                'Wallet Type',
                'Date'
            ]);

            // CSV data
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->trx_id,
                    ucfirst($transaction->type),
                    $transaction->amount,
                    $transaction->currency,
                    $transaction->description,
                    ucfirst($transaction->status),
                    ucfirst($transaction->wallet_type),
                    $transaction->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
