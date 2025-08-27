<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Investment;
use App\Models\Schema;
use App\Models\Transaction;

class InvestmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $investments = $user->investments()
            ->with('schema')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalInvestments = $user->investments()->sum('amount');
        $activeInvestments = $user->investments()->where('status', 'active')->sum('amount');
        $totalProfit = $user->investments()->sum('profit_earned');

        return view('user.investments.index', compact(
            'investments',
            'totalInvestments',
            'activeInvestments',
            'totalProfit'
        ));
    }

    public function show(Investment $investment)
    {
        $user = Auth::user();
        
        // Ensure user can only view their own investments
        if ($investment->user_id !== $user->id) {
            abort(403);
        }

        $investment->load('schema');
        
        return view('user.investments.show', compact('investment'));
    }

    public function store(Request $request, Schema $schema)
    {
        $user = Auth::user();
        $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $schema->min_amount, 'max:' . $schema->max_amount],
        ]);

        $amount = $request->amount;

        // Check if user has sufficient balance
        if ($user->main_wallet < $amount) {
            return back()->withErrors(['amount' => 'Insufficient balance in main wallet.']);
        }

        // Check if schema is active
        if (!$schema->isActive()) {
            return back()->withErrors(['schema' => 'This investment plan is not available.']);
        }

        // Create investment
        $investment = Investment::create([
            'trx_id' => 'INV-' . time() . '-' . $user->id,
            'user_id' => $user->id,
            'schema_id' => $schema->id,
            'amount' => $amount,
            'status' => 'active',
            'started_at' => now(),
            'next_profit_at' => now()->addHours($schema->profit_interval),
            'capital_returned' => false,
        ]);

        // Deduct amount from main wallet
        $user->decrement('main_wallet', $amount);

        // Create transaction record
        $user->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'investment',
            'amount' => -$amount,
            'currency' => 'USD',
            'description' => 'Investment in ' . $schema->name,
            'status' => 'completed',
            'reference_type' => Investment::class,
            'reference_id' => $investment->id,
            'balance_before' => $user->main_wallet + $amount,
            'balance_after' => $user->main_wallet,
            'wallet_type' => 'main',
        ]);

        return redirect()->route('user.investments.index')
            ->with('success', 'Investment created successfully! You will start earning profits in ' . $schema->profit_interval . ' hours.');
    }

    public function cancel(Investment $investment)
    {
        $user = Auth::user();
        
        if ($investment->user_id !== $user->id) {
            abort(403);
        }

        if ($investment->status !== 'active') {
            return back()->withErrors(['investment' => 'Only active investments can be cancelled.']);
        }

        // Cancel investment
        $investment->update(['status' => 'cancelled']);

        // Return capital to main wallet
        $user->increment('main_wallet', $investment->amount);

        // Create transaction record for capital return
        $user->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'capital_return',
            'amount' => $investment->amount,
            'currency' => 'USD',
            'description' => 'Capital return from cancelled investment in ' . $investment->schema->name,
            'status' => 'completed',
            'reference_type' => Investment::class,
            'reference_id' => $investment->id,
            'balance_before' => $user->main_wallet - $investment->amount,
            'balance_after' => $user->main_wallet,
            'wallet_type' => 'main',
        ]);

        return redirect()->route('user.investments.index')
            ->with('success', 'Investment cancelled successfully. Capital has been returned to your main wallet.');
    }

    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'total_investments' => $user->investments()->count(),
            'active_investments' => $user->investments()->where('status', 'active')->count(),
            'total_amount' => $user->investments()->sum('amount'),
            'active_amount' => $user->investments()->where('status', 'active')->sum('amount'),
            'total_profit' => $user->investments()->sum('profit_earned'),
            'monthly_profit' => $user->investments()->where('status', 'active')->sum('profit_earned'),
        ];

        return response()->json($stats);
    }
}
