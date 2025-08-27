<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Models\User;
use App\Models\Schema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvestmentController extends Controller
{
    public function index()
    {
        $investments = Investment::with(['user', 'schema'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $filters = request()->only(['status', 'schema_id', 'user_id', 'date_from', 'date_to']);

        if (request('status')) {
            $investments->where('status', request('status'));
        }

        if (request('schema_id')) {
            $investments->where('schema_id', request('schema_id'));
        }

        if (request('user_id')) {
            $investments->where('user_id', request('user_id'));
        }

        $schemas = Schema::where('status', 'active')->get();
        $users = User::where('is_admin', false)->get();

        return view('admin.investments.index', compact('investments', 'schemas', 'users', 'filters'));
    }

    public function create()
    {
        $users = User::where('is_admin', false)->get();
        $schemas = Schema::where('status', 'active')->get();

        return view('admin.investments.create', compact('users', 'schemas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'schema_id' => 'required|exists:schemas,id',
            'amount' => 'required|numeric|min:1',
            'start_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $schema = Schema::findOrFail($validated['schema_id']);

        // Check if user has sufficient balance
        if ($user->main_wallet < $validated['amount']) {
            return redirect()->back()
                ->withErrors(['amount' => 'User does not have sufficient balance.'])
                ->withInput();
        }

        // Check if amount is within schema limits
        if ($validated['amount'] < $schema->min_amount || $validated['amount'] > $schema->max_amount) {
            return redirect()->back()
                ->withErrors(['amount' => 'Amount must be between $' . $schema->min_amount . ' and $' . $schema->max_amount . '.'])
                ->withInput();
        }

        DB::transaction(function () use ($validated, $user, $schema) {
            // Create investment
            $investment = Investment::create([
                'user_id' => $validated['user_id'],
                'schema_id' => $validated['schema_id'],
                'amount' => $validated['amount'],
                'status' => 'active',
                'started_at' => $validated['start_date'] ?? now(),
                'next_profit_at' => $validated['start_date'] ?? now(),
                'notes' => $validated['notes'],
                'trx_id' => 'INV' . time() . rand(1000, 9999),
            ]);

            // Deduct from user's main wallet
            $user->decrement('main_wallet', $validated['amount']);

            // Create transaction record
            $user->transactions()->create([
                'trx_id' => 'INV' . time() . rand(1000, 9999),
                'type' => 'investment',
                'amount' => -$validated['amount'],
                'fee' => 0,
                'currency' => 'USD',
                'description' => 'Investment in ' . $schema->name,
                'status' => 'completed',
                'reference_type' => 'Investment',
                'reference_id' => $investment->id,
                'wallet_type' => 'main',
                'balance_before' => $user->main_wallet + $validated['amount'],
                'balance_after' => $user->main_wallet,
                'metadata' => [
                    'schema_name' => $schema->name,
                    'investment_id' => $investment->id
                ]
            ]);
        });

        return redirect()->route('admin.investments.index')
            ->with('success', 'Investment created successfully.');
    }

    public function show(Investment $investment)
    {
        $investment->load(['user', 'schema', 'transactions']);

        $statistics = [
            'total_profit_earned' => $investment->total_profit ?? 0,
            'total_profits_count' => $investment->total_profits_count ?? 0,
            'total_transactions_count' => $investment->total_transactions_count ?? 0,
            'remaining_time' => $investment->remaining_time ?? 'N/A',
            'progress_percentage' => $investment->progress_percentage ?? 0,
            'is_overdue' => $investment->isOverdue(),
        ];

        return view('admin.investments.show', compact('investment', 'statistics'));
    }

    public function edit(Investment $investment)
    {
        $users = User::where('is_admin', false)->get();
        $schemas = Schema::where('status', 'active')->get();

        return view('admin.investments.edit', compact('investment', 'users', 'schemas'));
    }

    public function update(Request $request, Investment $investment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'status' => 'required|in:active,paused,completed,cancelled',
            'notes' => 'nullable|string|max:1000',
        ]);

        $oldAmount = $investment->amount;
        $oldStatus = $investment->status;

        $investment->update($validated);

        // If amount changed, adjust user balance
        if ($oldAmount != $validated['amount']) {
            $difference = $validated['amount'] - $oldAmount;
            
            // If amount increased, user needs to pay more (decrease balance)
            // If amount decreased, user gets money back (increase balance)
            if ($difference > 0) {
                // Amount increased - deduct from user's wallet
                $investment->user->decrement('main_wallet', $difference);
                $balanceBefore = $investment->user->main_wallet + $difference;
                $balanceAfter = $investment->user->main_wallet;
            } else {
                // Amount decreased - add to user's wallet
                $investment->user->increment('main_wallet', abs($difference));
                $balanceBefore = $investment->user->main_wallet - abs($difference);
                $balanceAfter = $investment->user->main_wallet;
            }

            // Log the adjustment
            $investment->user->transactions()->create([
                'trx_id' => 'ADJ' . time() . rand(1000, 9999),
                'type' => 'admin_adjustment',
                'amount' => $difference,
                'fee' => 0,
                'currency' => 'USD',
                'description' => 'Investment amount adjusted by admin',
                'status' => 'completed',
                'reference_type' => 'Investment',
                'reference_id' => $investment->id,
                'wallet_type' => 'main',
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'metadata' => [
                    'investment_id' => $investment->id,
                    'old_amount' => $oldAmount,
                    'new_amount' => $validated['amount']
                ]
            ]);
        }

        return redirect()->route('admin.investments.show', $investment)
            ->with('success', 'Investment updated successfully.');
    }

    public function destroy(Investment $investment)
    {
        if ($investment->status === 'active') {
            return redirect()->back()
                ->with('error', 'Cannot delete active investment. Please cancel it first.');
        }

        $investment->delete();

        return redirect()->route('admin.investments.index')
            ->with('success', 'Investment deleted successfully.');
    }

    public function cancel(Investment $investment)
    {
        if ($investment->status !== 'active') {
            return redirect()->back()
                ->with('error', 'Only active investments can be cancelled.');
        }

        DB::transaction(function () use ($investment) {
            // Return capital to user
            $investment->user->increment('main_wallet', $investment->amount);

            // Update investment status
            $investment->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'capital_returned' => true
            ]);

            // Log the cancellation
            $investment->user->transactions()->create([
                'trx_id' => 'CAN' . time() . rand(1000, 9999),
                'type' => 'investment_cancelled',
                'amount' => $investment->amount,
                'fee' => 0,
                'currency' => 'USD',
                'description' => 'Investment cancelled - capital returned',
                'status' => 'completed',
                'reference_type' => 'Investment',
                'reference_id' => $investment->id,
                'wallet_type' => 'main',
                'balance_before' => $investment->user->main_wallet - $investment->amount,
                'balance_after' => $investment->user->main_wallet,
                'metadata' => [
                    'investment_id' => $investment->id,
                    'cancelled_by' => 'admin'
                ]
            ]);
        });

        return redirect()->back()
            ->with('success', 'Investment cancelled successfully. Capital returned to user.');
    }

    public function pause(Investment $investment)
    {
        if ($investment->status !== 'active') {
            return redirect()->back()
                ->with('error', 'Only active investments can be paused.');
        }

        $investment->update(['status' => 'paused']);

        return redirect()->back()
            ->with('success', 'Investment paused successfully.');
    }

    public function resume(Investment $investment)
    {
        if ($investment->status !== 'paused') {
            return redirect()->back()
                ->with('error', 'Only paused investments can be resumed.');
        }

        $investment->update(['status' => 'active']);

        return redirect()->back()
            ->with('success', 'Investment resumed successfully.');
    }
}
