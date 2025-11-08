<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class WalletController extends Controller
{
    use AuthorizesRequests;

    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Display wallet dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isSuperAdmin()) {
            // Superadmin view - show all wallets and statistics
            $wallets = Wallet::with(['user', 'assignedBy'])
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            // Add latest deposit amount to each wallet
            foreach ($wallets as $wallet) {
                $latestDeposit = \App\Models\DepositRequest::where('user_id', $wallet->user_id)
                    ->where('status', 'approved')
                    ->orderBy('reviewed_at', 'desc')
                    ->first();
                $wallet->latest_deposit_amount = $latestDeposit ? $latestDeposit->requested_amount : $wallet->assigned_amount;
            }
            
            $statistics = $this->walletService->getWalletStatistics();
            
            return view('admin.wallets.index', compact('wallets', 'statistics'));
        } elseif ($user->isAdmin()) {
            // Regular admin view - show only wallets for users they created
            $wallets = Wallet::with(['user', 'assignedBy'])
                ->where('is_active', true)
                ->whereHas('user', function($q) use ($user) {
                    $q->where('created_by', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            // Add latest deposit amount to each wallet
            foreach ($wallets as $wallet) {
                $latestDeposit = \App\Models\DepositRequest::where('user_id', $wallet->user_id)
                    ->where('status', 'approved')
                    ->orderBy('reviewed_at', 'desc')
                    ->first();
                $wallet->latest_deposit_amount = $latestDeposit ? $latestDeposit->requested_amount : $wallet->assigned_amount;
            }
            
            // Get statistics for only their users
            $statistics = $this->walletService->getWalletStatisticsForAdmin($user->id);
            
            return view('admin.wallets.index', compact('wallets', 'statistics'));
        } elseif ($user->isViewer() && $user->canViewWalletManagement()) {
            // Viewer with permission - show all wallets and statistics (read-only)
            $wallets = Wallet::with(['user', 'assignedBy'])
                ->where('is_active', true)
                ->orderBy('created_at', 'desc')
                ->paginate(20);
            
            // Add latest deposit amount to each wallet
            foreach ($wallets as $wallet) {
                $latestDeposit = \App\Models\DepositRequest::where('user_id', $wallet->user_id)
                    ->where('status', 'approved')
                    ->orderBy('reviewed_at', 'desc')
                    ->first();
                $wallet->latest_deposit_amount = $latestDeposit ? $latestDeposit->requested_amount : $wallet->assigned_amount;
            }
            
            $statistics = $this->walletService->getWalletStatistics();
            
            return view('admin.wallets.index', compact('wallets', 'statistics'));
        } elseif ($user->isViewer()) {
            return redirect()->route('summary')->with('error', 'You do not have permission to view wallet management. Please contact your administrator to request access.');
        } else {
            // User view - show own wallet and transactions
            $walletData = $this->walletService->getTransactionHistory($user);
            
            return view('user.wallet.index', $walletData);
        }
    }

    /**
     * Show form to assign wallet to user
     */
    public function create()
    {
        $this->authorize('create', Wallet::class);
        
        $currentUser = Auth::user();
        $query = User::where('role', '!=', 'superadmin')
            ->where('id', '!=', $currentUser->id)
            ->whereDoesntHave('wallet', function($query) {
                $query->where('is_active', true);
            });

        // Restrict users based on admin role
        if (!$currentUser->isSuperAdmin() && $currentUser->isAdmin()) {
            // Regular admin can only assign wallets to users they created
            $query->where('created_by', $currentUser->id);
        }
        
        $users = $query->get();
        
        return view('admin.wallets.create', compact('users'));
    }

    /**
     * Assign wallet to user
     */
    public function store(Request $request)
    {
        $this->authorize('create', Wallet::class);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1|max:1000000',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $user = User::findOrFail($request->user_id);
            
            // Check if user already has an active wallet
            $existingWallet = Wallet::where('user_id', $user->id)
                ->where('is_active', true)
                ->first();
                
            if ($existingWallet) {
                $message = 'User already has an active wallet';
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 422);
                }
                
                return redirect()->back()
                    ->with('error', $message)
                    ->withInput();
            }

            // Create new wallet
            $wallet = Wallet::create([
                'user_id' => $user->id,
                'assigned_amount' => $request->amount,
                'spent_amount' => 0,
                'remaining_amount' => $request->amount,
                'is_active' => true,
                'assigned_by' => Auth::id(),
                'assigned_at' => now()
            ]);

            DB::commit();

            $message = 'Wallet assigned successfully to ' . $user->name;

            if ($request->ajax()) {
                // Load relationships for response
                $wallet->load(['user', 'assignedBy']);
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'wallet' => $wallet
                ]);
            }

            return redirect()->route('wallet.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wallet assignment error: ' . $e->getMessage());
            
            $errorMessage = 'Failed to assign wallet: ' . $e->getMessage();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', $errorMessage)
                ->withInput();
        }
    }

    /**
     * Show wallet details
     */
    public function show(Wallet $wallet)
    {
        $this->authorize('view', $wallet);

        $transactions = $wallet->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.wallets.show', compact('wallet', 'transactions'));
    }

    /**
     * Show form to edit wallet
     */
    public function edit(Wallet $wallet)
    {
        $this->authorize('update', $wallet);
        
        return view('admin.wallets.edit', compact('wallet'));
    }

    /**
     * Update wallet amount
     */
    public function update(Request $request, Wallet $wallet)
    {
        $this->authorize('update', $wallet);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0|max:1000000',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            $oldAmount = $wallet->assigned_amount;
            $newAmount = $request->amount;
            $difference = $newAmount - $oldAmount;

            $wallet->update([
                'assigned_amount' => $newAmount,
                'remaining_amount' => $wallet->remaining_amount + $difference
            ]);

            DB::commit();

            $message = 'Wallet updated successfully';

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'wallet' => $wallet->fresh()
                ]);
            }

            return redirect()->route('wallet.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wallet update error: ' . $e->getMessage());
            
            $errorMessage = 'Failed to update wallet: ' . $e->getMessage();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', $errorMessage);
        }
    }

    /**
     * Deactivate wallet
     */
    public function destroy(Wallet $wallet)
    {
        $this->authorize('delete', $wallet);

        try {
            DB::beginTransaction();

            $wallet->update(['is_active' => false]);

            DB::commit();

            $message = 'Wallet deactivated successfully';

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }

            return redirect()->route('wallet.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Wallet deactivation error: ' . $e->getMessage());
            
            $errorMessage = 'Failed to deactivate wallet: ' . $e->getMessage();
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', $errorMessage);
        }
    }

    /**
     * Process payment - MAIN METHOD
     */
    public function processPayment(Request $request): JsonResponse
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01|max:999999.99',
            'description' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            Log::error('Payment validation failed', ['errors' => $validator->errors()->toArray()]);
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = Auth::user();
            $wallet = $user->wallet;

            Log::info('Processing payment', [
                'user_id' => $user->id,
                'amount' => $request->amount,
                'wallet_exists' => !!$wallet,
                'wallet_active' => $wallet ? $wallet->is_active : false,
                'wallet_balance' => $wallet ? $wallet->remaining_amount : 0
            ]);

            // Check if user has an active wallet
            if (!$wallet || !$wallet->is_active) {
                return response()->json([
                    'success' => false,
                    'error' => 'No active wallet found. Please contact administrator.'
                ], 400);
            }

            $amount = (float) $request->amount;
            $description = $request->description ?? 'Payment transaction';

            // Check if wallet has sufficient balance
            if (!$wallet->hasSufficientBalance($amount)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Insufficient wallet balance. Available balance: PKR ' . number_format($wallet->remaining_amount, 2)
                ], 400);
            }

            DB::beginTransaction();

            // Generate unique transaction ID
            $transactionId = 'TXN-' . date('YmdHis') . '-' . rand(1000, 9999);

            // Create transaction record FIRST
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'type' => 'debit',
                'description' => $description,
                'status' => 'success', // Set as success for internal payments
                'reference_number' => null,
                'hbl_response' => null,
            ]);

            // Deduct amount from wallet
            if (!$wallet->deductAmount($amount)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to deduct amount from wallet'
                ], 500);
            }

            DB::commit();

            Log::info('Payment processed successfully', [
                'transaction_id' => $transaction->transaction_id,
                'amount' => $amount,
                'remaining_balance' => $wallet->fresh()->remaining_amount
            ]);

            // Get fresh wallet data
            $freshWallet = $wallet->fresh();

            // Prepare response data
            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'transaction' => [
                    'transaction_id' => $transaction->transaction_id,
                    'amount' => $transaction->amount,
                    'description' => $transaction->description,
                    'created_at' => $transaction->created_at->format('Y-m-d H:i:s'),
                ],
                'remaining_balance' => $freshWallet->remaining_amount,
                'spent_amount' => $freshWallet->spent_amount,
                'assigned_amount' => $freshWallet->assigned_amount,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment processing error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Payment processing failed. Please try again.'
            ], 500);
        }
    }

    /**
     * Refund transaction
     */
    public function refundTransaction(Transaction $transaction): JsonResponse
    {
        $this->authorize('refund', $transaction);

        try {
            $result = $this->walletService->refundTransaction($transaction);
            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('Refund processing error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Refund failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's wallet balance
     */
    public function getBalance(): JsonResponse
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        return response()->json([
            'success' => true,
            'balance' => [
                'assigned_amount' => $wallet ? (float)$wallet->assigned_amount : 0,
                'spent_amount' => $wallet ? (float)$wallet->spent_amount : 0,
                'remaining_amount' => $wallet ? (float)$wallet->remaining_amount : 0,
                'is_active' => $wallet ? $wallet->is_active : false,
            ]
        ]);
    }

    /**
     * Get transaction history
     */
    public function getTransactions(Request $request): JsonResponse
    {
        $user = Auth::user();
        $limit = $request->get('limit', 20);
        
        $data = $this->walletService->getTransactionHistory($user, $limit);
        
        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Handle HBL Konnect callback
     */
    public function hblCallback(Request $request): JsonResponse
    {
        // Log the callback for debugging
        Log::info('HBL Callback received', $request->all());

        $transactionId = $request->get('reference_id');
        $status = $request->get('status');
        $hblTransactionId = $request->get('transaction_id');

        if (!$transactionId) {
            return response()->json(['error' => 'Invalid callback'], 400);
        }

        try {
            DB::beginTransaction();

            $transaction = Transaction::where('transaction_id', $transactionId)->first();
            
            if (!$transaction) {
                return response()->json(['error' => 'Transaction not found'], 404);
            }

            // Update transaction based on HBL response
            if ($status === 'success' || $status === 'completed') {
                $transaction->update([
                    'status' => 'success',
                    'hbl_response' => $request->all(),
                    'reference_number' => $hblTransactionId
                ]);
            } else {
                $transaction->update([
                    'status' => 'failed',
                    'hbl_response' => $request->all()
                ]);

                // If payment failed, refund the wallet amount
                if ($transaction->type === 'debit') {
                    $wallet = $transaction->wallet;
                    $wallet->addAmount($transaction->amount);
                }
            }

            DB::commit();

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('HBL Callback processing error: ' . $e->getMessage());
            return response()->json(['error' => 'Processing failed'], 500);
        }
    }
}