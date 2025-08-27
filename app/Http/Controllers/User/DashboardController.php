<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Schema;
use App\Models\Investment;
use App\Models\Transaction;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\KycRequest;
use App\Models\SupportTicket;
use App\Models\Referral;
use App\Models\UserRanking;

class DashboardController extends Controller
{
    /**
     * Show the user dashboard.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's wallet balances
        $mainWallet = $user->main_wallet;
        $profitWallet = $user->profit_wallet;
        $referralWallet = $user->referral_wallet;
        $totalBalance = $mainWallet + $profitWallet + $referralWallet;
        
        // Get user's investments
        $activeInvestments = Investment::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();
            
        $completedInvestments = Investment::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();
            
        $totalInvested = Investment::where('user_id', $user->id)
            ->sum('amount');
            
        $totalInvestments = Investment::where('user_id', $user->id)->count();
        $totalActiveInvestments = Investment::where('user_id', $user->id)->where('status', 'active')->count();
        
        // Get recent transactions
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();
            
        // Get KYC status
        $kycStatus = $user->kyc_status ?? 'not_submitted';
        $kycRequest = KycRequest::where('user_id', $user->id)->first();
        
        // Get user ranking
        $userRanking = UserRanking::where('min_profit_required', '<=', $profitWallet)
            ->orderBy('level', 'desc')
            ->first();
            
        // Get referral stats
        $totalReferrals = Referral::where('referrer_id', $user->id)->count();
        $activeReferrals = Referral::where('referrer_id', $user->id)->where('status', 'active')->count();
        
        // Get support tickets
        $openTickets = SupportTicket::where('user_id', $user->id)
            ->where('status', 'open')
            ->count();
            
        // Get available investment schemas
        $availableSchemas = Schema::where('status', 'active')
            ->where('min_amount', '<=', $mainWallet)
            ->limit(3)
            ->get();
            
        // Get last 7 days profit data for chart
        $last7DaysProfit = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $profit = Transaction::where('user_id', $user->id)
                ->where('type', 'profit')
                ->whereDate('created_at', $date)
                ->sum('amount');
            $last7DaysProfit[$date] = $profit;
        }
        
        return view('user.dashboard', compact(
            'user',
            'mainWallet',
            'profitWallet',
            'referralWallet',
            'totalBalance',
            'activeInvestments',
            'completedInvestments',
            'totalInvested',
            'totalInvestments',
            'totalActiveInvestments',
            'recentTransactions',
            'kycStatus',
            'kycRequest',
            'userRanking',
            'totalReferrals',
            'activeReferrals',
            'openTickets',
            'availableSchemas',
            'last7DaysProfit'
        ));
    }
    
    /**
     * Get user statistics for AJAX requests.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'main_wallet' => $user->main_wallet,
            'profit_wallet' => $user->profit_wallet,
            'referral_wallet' => $user->referral_wallet,
            'total_balance' => $user->main_wallet + $user->profit_wallet + $user->referral_wallet,
            'total_investments' => Investment::where('user_id', $user->id)->count(),
            'active_investments' => Investment::where('user_id', $user->id)->where('status', 'active')->count(),
            'total_referrals' => Referral::where('referrer_id', $user->id)->count(),
            'kyc_status' => $user->kyc_status,
        ];
        
        return response()->json($stats);
    }
    
    /**
     * Get user's investment summary.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function investmentSummary()
    {
        $user = Auth::user();
        
        $investments = Investment::where('user_id', $user->id)
            ->with('schema')
            ->latest()
            ->limit(5)
            ->get();
            
        return response()->json($investments);
    }
    
    /**
     * Get user's recent activity.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function recentActivity()
    {
        $user = Auth::user();
        
        $activities = Transaction::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();
            
        return response()->json($activities);
    }
}
