<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Deposit;
use App\Models\PaymentGateway;
use App\Models\Transaction;

class DepositController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $deposits = $user->deposits()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $totalDeposits = $user->deposits()->where('status', 'completed')->sum('amount');
        $pendingDeposits = $user->deposits()->where('status', 'pending')->sum('amount');
        $rejectedDeposits = $user->deposits()->where('status', 'rejected')->sum('amount');

        return view('user.deposits.index', compact(
            'deposits',
            'totalDeposits',
            'pendingDeposits',
            'rejectedDeposits'
        ));
    }

    public function create()
    {
        $user = Auth::user();
        $paymentGateways = PaymentGateway::where('status', 'active')->get();

        $recentDeposits = $user->deposits()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('user.deposits.create', compact('paymentGateways', 'recentDeposits'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'amount' => ['required', 'numeric', 'min:10'],
            'payment_method' => ['nullable', 'string'],
            'payment_gateway_id' => ['required', 'exists:payment_gateways,id'],
            'currency' => ['required', 'string'],
            'reference' => ['nullable', 'string', 'max:255'],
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

        // Calculate fees and net amount
        $fee = 0;
        if ($paymentGateway->fee_percentage > 0) {
            $fee += ($amount * ((float) $paymentGateway->fee_percentage)) / 100;
        }
        if ($paymentGateway->fee_fixed > 0) {
            $fee += (float) $paymentGateway->fee_fixed;
        }
        $netAmount = max($amount - $fee, 0);

        // Create deposit
        $deposit = Deposit::create([
            'trx_id' => 'DEP-' . time() . '-' . $user->id,
            'user_id' => $user->id,
            'gateway' => $paymentGateway->code,
            'amount' => $amount,
            'currency' => $request->currency,
            'payment_method' => $paymentGateway->code,
            'fee' => $fee,
            'net_amount' => $netAmount,
            'notes' => $request->notes,
            'status' => 'pending',
            'payment_proof' => null,
        ]);

        return redirect()->route('user.deposits.show', $deposit)
            ->with('success', 'Deposit request created successfully! Please complete the payment and upload proof.');
    }

    public function show(Deposit $deposit)
    {
        $user = Auth::user();
        
        if ($deposit->user_id !== $user->id) {
            abort(403);
        }

        $deposit->load('paymentGateway');
        
        return view('user.deposits.show', compact('deposit'));
    }

    public function uploadProof(Request $request, Deposit $deposit)
    {
        $user = Auth::user();
        
        if ($deposit->user_id !== $user->id) {
            abort(403);
        }

        if ($deposit->status !== 'pending') {
            return back()->withErrors(['proof' => 'Only pending deposits can have proof uploaded.']);
        }

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'proof_' . $deposit->trx_id . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            $path = $file->storeAs('payment_proofs', $filename, 'public');
            
            $deposit->update([
                'payment_proof' => $path,
                'status' => 'processing'
            ]);

            return redirect()->route('user.deposits.show', $deposit)
                ->with('success', 'Payment proof uploaded successfully! Your deposit is now under review.');
        }

        return back()->withErrors(['proof' => 'Failed to upload payment proof.']);
    }

    public function cancel(Deposit $deposit)
    {
        $user = Auth::user();
        
        if ($deposit->user_id !== $user->id) {
            abort(403);
        }

        if ($deposit->status !== 'pending') {
            return back()->withErrors(['deposit' => 'Only pending deposits can be cancelled.']);
        }

        $deposit->update(['status' => 'cancelled']);

        return redirect()->route('user.deposits.index')
            ->with('success', 'Deposit cancelled successfully.');
    }

    public function history()
    {
        $user = Auth::user();
        
        $deposits = $user->deposits()
            ->with('paymentGateway')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('user.deposits.history', compact('deposits'));
    }
}
