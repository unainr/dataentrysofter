<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Models\DepositRequest;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreditDashboardController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Show credit management dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->userDashboard();
        }
    }

    /**
     * Admin credit management dashboard
     */
    private function adminDashboard()
    {
        // Overall statistics
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'active_wallets' => Wallet::where('is_active', true)->count(),
            'total_assigned' => Wallet::where('is_active', true)->sum('assigned_amount'),
            'total_spent' => Wallet::where('is_active', true)->sum('spent_amount'),
            'total_remaining' => Wallet::where('is_active', true)->sum('remaining_amount'),
            'pending_requests' => DepositRequest::where('status', 'pending')->count(),
            'low_balance_users' => Wallet::where('is_active', true)
                ->whereRaw('remaining_amount < (assigned_amount * 0.2)')
                ->count()
        ];

        // Recent transactions
        $recentTransactions = Transaction::with(['user', 'wallet'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Users with low balance (less than 20% of assigned amount)
        $lowBalanceUsers = Wallet::with('user')
            ->where('is_active', true)
            ->whereRaw('remaining_amount < (assigned_amount * 0.2)')
            ->orderBy('remaining_amount', 'asc')
            ->limit(10)
            ->get();

        // Top spenders this month
        $topSpenders = Transaction::select('user_id', DB::raw('SUM(amount) as total_spent'))
            ->where('type', 'debit')
            ->where('status', 'success')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('user_id')
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->with('user')
            ->get();

        // Pending deposit requests
        $pendingRequests = DepositRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Monthly spending chart data
        $monthlySpending = Transaction::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->where('type', 'debit')
            ->where('status', 'success')
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('admin.credit-dashboard', compact(
            'stats', 
            'recentTransactions', 
            'lowBalanceUsers', 
            'topSpenders', 
            'pendingRequests',
            'monthlySpending'
        ));
    }

    /**
     * User credit dashboard
     */
    private function userDashboard()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        
        // User's transaction history
        $transactions = $wallet ? $wallet->transactions()
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get() : collect();

        // User's deposit requests
        $depositRequests = DepositRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Monthly spending
        $monthlySpending = $wallet ? Transaction::where('wallet_id', $wallet->id)
            ->where('type', 'debit')
            ->where('status', 'success')
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get() : collect();

        // Calculate usage statistics
        $stats = [
            'total_assigned' => $wallet ? $wallet->assigned_amount : 0,
            'total_spent' => $wallet ? $wallet->spent_amount : 0,
            'remaining_balance' => $wallet ? $wallet->remaining_amount : 0,
            'usage_percentage' => $wallet && $wallet->assigned_amount > 0 
                ? round(($wallet->spent_amount / $wallet->assigned_amount) * 100, 2) 
                : 0,
            'transactions_count' => $transactions->count(),
            'pending_requests' => $depositRequests->where('status', 'pending')->count(),
            'approved_requests' => $depositRequests->where('status', 'approved')->count(),
        ];

        return view('user.credit-dashboard', compact(
            'wallet', 
            'transactions', 
            'depositRequests', 
            'monthlySpending', 
            'stats'
        ));
    }

    /**
     * Get credit usage analytics
     */
    public function getAnalytics(Request $request)
    {
        $user = Auth::user();
        $period = $request->get('period', '30'); // days
        
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return $this->getAdminAnalytics($period);
        } else {
            return $this->getUserAnalytics($user, $period);
        }
    }

    /**
     * Admin analytics
     */
    private function getAdminAnalytics($period)
    {
        $startDate = Carbon::now()->subDays($period);
        
        $analytics = [
            'total_transactions' => Transaction::where('created_at', '>=', $startDate)->count(),
            'successful_transactions' => Transaction::where('created_at', '>=', $startDate)
                ->where('status', 'success')->count(),
            'total_amount_spent' => Transaction::where('created_at', '>=', $startDate)
                ->where('type', 'debit')
                ->where('status', 'success')
                ->sum('amount'),
            'average_transaction' => Transaction::where('created_at', '>=', $startDate)
                ->where('type', 'debit')
                ->where('status', 'success')
                ->avg('amount'),
            'active_users' => Transaction::where('created_at', '>=', $startDate)
                ->distinct('user_id')
                ->count('user_id'),
            'daily_spending' => Transaction::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(amount) as total')
                )
                ->where('created_at', '>=', $startDate)
                ->where('type', 'debit')
                ->where('status', 'success')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        ];

        return response()->json([
            'success' => true,
            'analytics' => $analytics
        ]);
    }

    /**
     * User analytics
     */
    private function getUserAnalytics($user, $period)
    {
        $wallet = $user->wallet;
        if (!$wallet) {
            return response()->json([
                'success' => false,
                'error' => 'No wallet found'
            ]);
        }

        $startDate = Carbon::now()->subDays($period);
        
        $analytics = [
            'total_transactions' => Transaction::where('wallet_id', $wallet->id)
                ->where('created_at', '>=', $startDate)->count(),
            'total_spent' => Transaction::where('wallet_id', $wallet->id)
                ->where('created_at', '>=', $startDate)
                ->where('type', 'debit')
                ->where('status', 'success')
                ->sum('amount'),
            'average_transaction' => Transaction::where('wallet_id', $wallet->id)
                ->where('created_at', '>=', $startDate)
                ->where('type', 'debit')
                ->where('status', 'success')
                ->avg('amount'),
            'daily_spending' => Transaction::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(amount) as total')
                )
                ->where('wallet_id', $wallet->id)
                ->where('created_at', '>=', $startDate)
                ->where('type', 'debit')
                ->where('status', 'success')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'remaining_balance' => $wallet->remaining_amount,
            'usage_percentage' => $wallet->assigned_amount > 0 
                ? round(($wallet->spent_amount / $wallet->assigned_amount) * 100, 2) 
                : 0
        ];

        return response()->json([
            'success' => true,
            'analytics' => $analytics
        ]);
    }

    /**
     * Get low balance alerts
     */
    public function getLowBalanceAlerts()
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            // Admin view - get all users with low balance
            $alerts = Wallet::with('user')
                ->where('is_active', true)
                ->whereRaw('remaining_amount < (assigned_amount * 0.2)')
                ->orderBy('remaining_amount', 'asc')
                ->get()
                ->map(function ($wallet) {
                    return [
                        'user_name' => $wallet->user->name,
                        'user_email' => $wallet->user->email,
                        'remaining_balance' => $wallet->remaining_amount,
                        'assigned_amount' => $wallet->assigned_amount,
                        'percentage' => round(($wallet->remaining_amount / $wallet->assigned_amount) * 100, 2),
                        'alert_level' => $wallet->remaining_amount <= 0 ? 'critical' : 
                                       ($wallet->remaining_amount < ($wallet->assigned_amount * 0.1) ? 'high' : 'medium')
                    ];
                });
        } else {
            // User view - check own balance
            $wallet = $user->wallet;
            $alerts = [];
            
            if ($wallet && $wallet->is_active) {
                $percentage = $wallet->assigned_amount > 0 
                    ? ($wallet->remaining_amount / $wallet->assigned_amount) * 100 
                    : 0;
                
                if ($percentage < 20) {
                    $alerts[] = [
                        'remaining_balance' => $wallet->remaining_amount,
                        'assigned_amount' => $wallet->assigned_amount,
                        'percentage' => round($percentage, 2),
                        'alert_level' => $wallet->remaining_amount <= 0 ? 'critical' : 
                                       ($percentage < 10 ? 'high' : 'medium'),
                        'message' => $wallet->remaining_amount <= 0 
                            ? 'Your credit balance is exhausted. Please request more credits.'
                            : 'Your credit balance is running low (' . round($percentage, 1) . '% remaining).'
                    ];
                }
            }
        }

        return response()->json([
            'success' => true,
            'alerts' => $alerts
        ]);
    }
}