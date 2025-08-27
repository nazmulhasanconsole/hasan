<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Withdrawal;
use App\Models\PaymentGateway;
use App\Models\Transaction;

class WithdrawalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $withdrawals = $user->withdrawals()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalWithdrawals = $user->withdrawals()->where('status', 'completed')->sum('amount');
        $pendingWithdrawals = $user->withdrawals()->where('status', 'pending')->sum('amount');
        $rejectedWithdrawals = $user->withdrawals()->where('status', 'rejected')->sum('amount');

        return view('user.withdrawals.index', compact(
            'withdrawals',
            'totalWithdrawals',
            'pendingWithdrawals',
            'rejectedWithdrawals'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $paymentGateways = PaymentGateway::where('status', 'active')->get();

        $mainWallet = (float) ($user->main_wallet ?? 0);
        $profitWallet = (float) ($user->profit_wallet ?? 0);
        $referralWallet = (float) ($user->referral_wallet ?? 0);

        $recentWithdrawals = $user->withdrawals()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('user.withdrawals.create', compact(
            'paymentGateways',
            'mainWallet',
            'profitWallet',
            'referralWallet',
            'recentWithdrawals'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'currency' => ['required', 'string'],
            'payment_gateway_id' => ['required', 'exists:payment_gateways,id'],
            'from_wallet' => ['required', 'in:main,profit,referral'],
            'withdrawal_account' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $amount = $request->amount;
        $paymentGateway = PaymentGateway::findOrFail($request->payment_gateway_id);

        // Check minimum amount
        if ($amount < $paymentGateway->min_amount) {
            return back()->withErrors(['amount' => 'Amount is below minimum required amount.']);
        }

        // Check maximum amount
        if ($amount > $paymentGateway->max_amount) {
            return back()->withErrors(['amount' => 'Amount exceeds maximum allowed amount.']);
        }

        // Validate currency is supported by the selected gateway
        $supportedCurrencies = is_array($paymentGateway->supported_currencies)
            ? $paymentGateway->supported_currencies
            : [];
        if (! empty($supportedCurrencies) && ! in_array($request->currency, $supportedCurrencies)) {
            return back()->withErrors(['currency' => 'Selected currency is not supported by this gateway.'])->withInput();
        }

        // Check if user has sufficient balance based on selected wallet
        $walletField = $request->from_wallet . '_wallet';
        $currentBalance = (float) ($user->{$walletField} ?? 0);
        if ($currentBalance < $amount) {
            return back()->withErrors(['amount' => 'Insufficient balance in selected wallet.']);
        }

        // Check daily withdrawal limit
        $todayWithdrawals = $user->withdrawals()
            ->whereDate('created_at', today())
            ->where('status', '!=', 'rejected')
            ->sum('amount');

        if (($todayWithdrawals + $amount) > ($paymentGateway->daily_limit ?? 10000)) {
            return back()->withErrors(['amount' => 'Daily withdrawal limit exceeded.']);
        }

        // Calculate fees and net amount
        $fee = 0;
        if ($paymentGateway->fee_percentage > 0) {
            $fee += ($amount * ((float) $paymentGateway->fee_percentage)) / 100;
        }
        if ($paymentGateway->fee_fixed > 0) {
            $fee += (float) $paymentGateway->fee_fixed;
        }
        $netAmount = max($amount - $fee, 0);

        // Create withdrawal
        $withdrawal = Withdrawal::create([
            'trx_id' => 'WTH-' . time() . '-' . $user->id,
            'user_id' => $user->id,
            'gateway' => $paymentGateway->code,
            'amount' => $amount,
            'currency' => $request->currency,
            'payment_method' => $paymentGateway->code,
            'withdrawal_account' => $request->withdrawal_account ? json_encode(['account' => $request->withdrawal_account]) : null,
            'user_notes' => $request->notes,
            'status' => 'pending',
            'fee' => $fee,
            'net_amount' => $netAmount,
        ]);

        // Deduct amount from chosen wallet
        $user->decrement($walletField, $amount);

        // Create transaction record
        $user->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'withdrawal',
            'amount' => -$amount,
            'currency' => $withdrawal->currency,
            'description' => 'Withdrawal request via ' . $paymentGateway->name,
            'status' => 'pending',
            'reference_type' => Withdrawal::class,
            'reference_id' => $withdrawal->id,
            'fee' => $withdrawal->fee,
            'balance_before' => $currentBalance,
            'balance_after' => $currentBalance - $amount,
            'wallet_type' => $request->from_wallet,
        ]);

        return redirect()->route('user.withdrawals.show', $withdrawal)
            ->with('success', 'Withdrawal request submitted successfully! It will be processed within 24-48 hours.');
    }

    public function show(Withdrawal $withdrawal)
    {
        $user = Auth::user();
        
        if ($withdrawal->user_id !== $user->id) {
            abort(403);
        }

        $withdrawal->load('paymentGateway');
        
        return view('user.withdrawals.show', compact('withdrawal'));
    }

    public function cancel(Withdrawal $withdrawal)
    {
        $user = Auth::user();
        
        if ($withdrawal->user_id !== $user->id) {
            abort(403);
        }

        if ($withdrawal->status !== 'pending') {
            return back()->withErrors(['withdrawal' => 'Only pending withdrawals can be cancelled.']);
        }

        // Cancel withdrawal
        $withdrawal->update(['status' => 'cancelled']);

        // Return amount to profit wallet
        $user->increment('profit_wallet', $withdrawal->amount);

        // Update transaction status
        $transaction = $user->transactions()
            ->where('reference_type', Withdrawal::class)
            ->where('reference_id', $withdrawal->id)
            ->first();

        if ($transaction) {
            $transaction->update(['status' => 'cancelled']);
        }

        return redirect()->route('user.withdrawals.index')
            ->with('success', 'Withdrawal cancelled successfully. Amount has been returned to your profit wallet.');
    }

    public function addAccount(Request $request, Withdrawal $withdrawal)
    {
        $user = Auth::user();
        
        if ($withdrawal->user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'withdrawal_account' => ['required', 'string', 'max:500'],
        ]);

        $withdrawal->update([
            'withdrawal_account' => $request->withdrawal_account
        ]);

        return redirect()->route('user.withdrawals.show', $withdrawal)
            ->with('success', 'Withdrawal account updated successfully.');
    }

    public function history()
    {
        $user = Auth::user();
        
        $withdrawals = $user->withdrawals()
            ->with('paymentGateway')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('user.withdrawals.history', compact('withdrawals'));
    }
}
