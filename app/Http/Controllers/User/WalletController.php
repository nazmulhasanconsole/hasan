<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WalletTransfer;
use App\Models\Transaction;
use App\Models\User;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get wallet balances
        $mainWallet = $user->main_wallet;
        $profitWallet = $user->profit_wallet;
        $referralWallet = $user->referral_wallet;
        $totalBalance = $mainWallet + $profitWallet + $referralWallet;

        // Get recent wallet transfers
        $recentTransfers = $user->walletTransfers()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get wallet statistics
        $walletStats = [
            'total_deposits' => $user->transactions()->where('type', 'deposit')->sum('amount'),
            'total_withdrawals' => abs($user->transactions()->where('type', 'withdrawal')->sum('amount')),
            'total_investments' => abs($user->transactions()->where('type', 'investment')->sum('amount')),
            'total_profits' => $user->transactions()->where('type', 'profit')->sum('amount'),
            'total_referral_bonuses' => $user->transactions()->where('type', 'referral_bonus')->sum('amount'),
            'total_ranking_bonuses' => $user->transactions()->where('type', 'ranking_bonus')->sum('amount'),
            'total_transfers' => $user->walletTransfers()->count(),
            'total_exchanges' => $user->walletTransfers()->where('type', 'exchange')->count(),
        ];

        return view('user.wallet.index', compact(
            'mainWallet',
            'profitWallet',
            'referralWallet',
            'totalBalance',
            'recentTransfers',
            'walletStats'
        ));
    }

    public function exchange(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'from_wallet' => ['required', 'string', 'in:main,profit,referral'],
            'to_wallet' => ['required', 'string', 'in:main,profit,referral'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $fromWallet = $request->from_wallet;
        $toWallet = $request->to_wallet;
        $amount = $request->amount;

        // Check if wallets are different
        if ($fromWallet === $toWallet) {
            return back()->withErrors(['amount' => 'Cannot exchange between the same wallet.']);
        }

        // Check if user has sufficient balance
        if ($user->$fromWallet < $amount) {
            return back()->withErrors(['amount' => 'Insufficient balance in ' . $fromWallet . ' wallet.']);
        }

        // Perform exchange
        $user->decrement($fromWallet, $amount);
        $user->increment($toWallet, $amount);

        // Create wallet transfer record
        $transfer = WalletTransfer::create([
            'user_id' => $user->id,
            'from_wallet' => $fromWallet,
            'to_wallet' => $toWallet,
            'amount' => $amount,
            'type' => 'exchange',
            'status' => 'completed',
            'notes' => 'Wallet exchange',
        ]);

        // Create transaction records
        $user->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'wallet_exchange',
            'amount' => -$amount,
            'currency' => 'USD',
            'description' => 'Exchange from ' . $fromWallet . ' to ' . $toWallet . ' wallet',
            'status' => 'completed',
            'reference_type' => WalletTransfer::class,
            'reference_id' => $transfer->id,
            'balance_before' => $user->$fromWallet + $amount,
            'balance_after' => $user->$fromWallet,
            'wallet_type' => $fromWallet,
        ]);

        $user->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'wallet_exchange',
            'amount' => $amount,
            'currency' => 'USD',
            'description' => 'Exchange from ' . $fromWallet . ' to ' . $toWallet . ' wallet',
            'status' => 'completed',
            'reference_type' => WalletTransfer::class,
            'reference_id' => $transfer->id,
            'balance_before' => $user->$toWallet - $amount,
            'balance_after' => $user->$toWallet,
            'wallet_type' => $toWallet,
        ]);

        return redirect()->route('user.wallet.index')
            ->with('success', 'Wallet exchange completed successfully!');
    }

    public function transfer(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'recipient_username' => ['required', 'string', 'exists:users,username'],
            'from_wallet' => ['required', 'string', 'in:main,profit'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $recipient = User::where('username', $request->recipient_username)->first();
        $fromWallet = $request->from_wallet;
        $amount = $request->amount;

        // Check if recipient is not the same user
        if ($recipient->id === $user->id) {
            return back()->withErrors(['recipient_username' => 'Cannot transfer to yourself.']);
        }

        // Check if user has sufficient balance
        if ($user->$fromWallet < $amount) {
            return back()->withErrors(['amount' => 'Insufficient balance in ' . $fromWallet . ' wallet.']);
        }

        // Check minimum transfer amount
        if ($amount < 10) {
            return back()->withErrors(['amount' => 'Minimum transfer amount is $10.']);
        }

        // Check daily transfer limit
        $todayTransfers = $user->walletTransfers()
            ->where('type', 'transfer')
            ->whereDate('created_at', today())
            ->sum('amount');

        if (($todayTransfers + $amount) > 1000) {
            return back()->withErrors(['amount' => 'Daily transfer limit exceeded.']);
        }

        // Perform transfer
        $user->decrement($fromWallet, $amount);
        $recipient->increment('main_wallet', $amount);

        // Create wallet transfer record
        $transfer = WalletTransfer::create([
            'user_id' => $user->id,
            'recipient_id' => $recipient->id,
            'from_wallet' => $fromWallet,
            'to_wallet' => 'main',
            'amount' => $amount,
            'type' => 'transfer',
            'status' => 'completed',
            'notes' => $request->notes,
        ]);

        // Create transaction records for sender
        $user->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'wallet_transfer',
            'amount' => -$amount,
            'currency' => 'USD',
            'description' => 'Transfer to ' . $recipient->username,
            'status' => 'completed',
            'reference_type' => WalletTransfer::class,
            'reference_id' => $transfer->id,
            'balance_before' => $user->$fromWallet + $amount,
            'balance_after' => $user->$fromWallet,
            'wallet_type' => $fromWallet,
        ]);

        // Create transaction records for recipient
        $recipient->transactions()->create([
            'trx_id' => Transaction::generateTrxId(),
            'type' => 'wallet_transfer',
            'amount' => $amount,
            'currency' => 'USD',
            'description' => 'Transfer from ' . $user->username,
            'status' => 'completed',
            'reference_type' => WalletTransfer::class,
            'reference_id' => $transfer->id,
            'balance_before' => $recipient->main_wallet - $amount,
            'balance_after' => $recipient->main_wallet,
            'wallet_type' => 'main',
        ]);

        return redirect()->route('user.wallet.index')
            ->with('success', 'Transfer completed successfully!');
    }

    public function history()
    {
        $user = Auth::user();
        
        $transfers = $user->walletTransfers()
            ->with('recipient')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('user.wallet.history', compact('transfers'));
    }

    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'main_wallet' => $user->main_wallet,
            'profit_wallet' => $user->profit_wallet,
            'referral_wallet' => $user->referral_wallet,
            'total_balance' => $user->main_wallet + $user->profit_wallet + $user->referral_wallet,
            'total_transfers' => $user->walletTransfers()->count(),
            'total_exchanges' => $user->walletTransfers()->where('type', 'exchange')->count(),
            'monthly_transfers' => $user->walletTransfers()
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
        ];

        return response()->json($stats);
    }
}
