<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Investment;
use App\Models\Deposit;
use App\Models\Withdrawal;
use App\Models\KycRequest;
use App\Models\Transaction;
use App\Models\Referral;
use App\Models\SupportTicket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get immediate tasks
        $manualDeposits = Deposit::where('type', 'manual')
            ->where('status', 'pending')
            ->count();

        $pendingWithdrawals = Withdrawal::where('status', 'pending')
            ->count();

        $pendingKyc = KycRequest::where('status', 'pending')
            ->count();

        // Get basic statistics
        $totalUsers = User::where('is_admin', false)->count();
        $totalInvestments = Investment::count();
        $totalDeposits = Deposit::where('status', 'completed')->sum('amount');
        $totalWithdrawals = Withdrawal::where('status', 'completed')->sum('amount');
        $totalProfit = Investment::sum('total_profit');
        $totalReferrals = Referral::count();
        $totalTickets = SupportTicket::count();
        $totalSchemas = \App\Models\Schema::count();

        // Get last 7 days statistics
        $last7Days = Carbon::now()->subDays(7);
        
        $last7DaysDeposits = Deposit::where('status', 'completed')
            ->where('created_at', '>=', $last7Days)
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        $last7DaysInvestments = Investment::where('created_at', '>=', $last7Days)
            ->selectRaw('DATE(created_at) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date')
            ->toArray();

        // Get recently registered users
        $recentUsers = User::where('is_admin', false)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get latest investments
        $latestInvestments = Investment::with(['user', 'schema'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Get pending manual deposits
        $pendingManualDeposits = Deposit::where('type', 'manual')
            ->where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get pending withdrawals
        $pendingWithdrawalsList = Withdrawal::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get pending KYC requests
        $pendingKycList = KycRequest::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Build chart: User Growth (Last 30 Days)
        $startDate = Carbon::today()->subDays(29);
        $userCountsRaw = User::where('is_admin', false)
            ->whereDate('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $userGrowthData = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $label = $d->format('M d');
            $userGrowthData[$label] = (int)($userCountsRaw[$d->toDateString()] ?? 0);
        }

        // Build chart: Investment Distribution by Plan (sum of amounts)
        $investmentDistribution = Investment::with('schema')
            ->select('schema_id', DB::raw('SUM(amount) as total'))
            ->groupBy('schema_id')
            ->get()
            ->mapWithKeys(function ($row) {
                $name = optional($row->schema)->name ?? 'Unknown';
                return [$name => (float)$row->total];
            })
            ->toArray();

        return view('admin.dashboard', compact(
            'manualDeposits',
            'pendingWithdrawals',
            'pendingKyc',
            'totalUsers',
            'totalInvestments',
            'totalDeposits',
            'totalWithdrawals',
            'totalProfit',
            'totalReferrals',
            'totalTickets',
            'totalSchemas',
            'last7DaysDeposits',
            'last7DaysInvestments',
            'recentUsers',
            'latestInvestments',
            'pendingManualDeposits',
            'pendingWithdrawalsList',
            'pendingKycList',
            'userGrowthData',
            'investmentDistribution'
        ));
    }

    public function statistics()
    {
        // Get monthly statistics for the current year
        $currentYear = Carbon::now()->year;
        
        $monthlyStats = DB::table('investments')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total_investments, COUNT(*) as count')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyDeposits = DB::table('deposits')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total_deposits')
            ->where('status', 'completed')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyWithdrawals = DB::table('withdrawals')
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total_withdrawals')
            ->where('status', 'completed')
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'monthly_stats' => $monthlyStats,
            'monthly_deposits' => $monthlyDeposits,
            'monthly_withdrawals' => $monthlyWithdrawals,
        ]);
    }

    public function quickActions()
    {
        // Get counts for quick action buttons
        $pendingActions = [
            'manual_deposits' => Deposit::where('type', 'manual')->where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'pending_kyc' => KycRequest::where('status', 'pending')->count(),
            'open_tickets' => SupportTicket::where('status', 'open')->count(),
        ];

        return response()->json($pendingActions);
    }
}
