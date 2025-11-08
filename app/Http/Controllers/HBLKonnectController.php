<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\HblKonnectService;
use App\Models\HblTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class HblKonnectController extends Controller
{
    private $hblService;

    public function __construct(HblKonnectService $hblService)
    {
        $this->hblService = $hblService;
    }

    /**
     * Show main dashboard with transactions
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check if viewer has permission to access HBL entries
        if ($user->isViewer() && !$user->canViewHblEntries()) {
            return redirect()->route('summary')->with('error', 'You do not have permission to view HBL entries. Please contact your administrator to request access.');
        }
        
        // Build query based on user role
        $query = HblTransaction::query();
        
        if ($user->isSuperAdmin()) {
            // Superadmin can see all transactions
            $query = $query->with('user');
        } elseif ($user->isViewer()) {
            // Viewer can see all transactions (if they have permission)
            $query = $query->with('user');
        } elseif ($user->isAdmin()) {
            // Admin can see transactions from users they created + their own
            $userIds = $user->createdUsers()->pluck('id')->toArray();
            $userIds[] = $user->id; // Include admin's own transactions
            $query = $query->whereIn('user_id', $userIds)->with('user');
        } else {
            // Regular users can only see their own transactions
            $query = $query->where('user_id', $user->id);
        }
        
        // Apply time-based filtering (hide entries after 12 AM unless filtered)
        $showAllEntries = $request->has('show_all') || 
                         $request->has('date_filter') || 
                         $request->filled('statusFilter') || 
                         $request->filled('searchRider') ||
                         $request->filled('dateFilter') ||
                         $request->filled('status') ||
                         $request->filled('search') ||
                         $request->filled('date_range') ||
                         $request->filled('from_date') || 
                         $request->filled('to_date');
        
        // Log for debugging
        Log::info('HBL Filter Debug', [
            'request_params' => $request->all(),
            'showAllEntries' => $showAllEntries,
            'statusFilter' => $request->filled('statusFilter'),
            'searchRider' => $request->filled('searchRider'),
            'dateFilter' => $request->filled('dateFilter'),
        ]);
        
        if (!$showAllEntries) {
            // Only show entries from today (after 12 AM)
            $today = \Carbon\Carbon::now('Asia/Karachi')->startOfDay();
            $query->where('created_at', '>=', $today);
        }
        
        // Apply specific date filters
        if ($request->filled('dateFilter')) {
            switch ($request->dateFilter) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->where('created_at', '>=', now()->subWeek());
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                    break;
            }
        }
        
        // Apply custom date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        // Apply status filter
        if ($request->filled('statusFilter')) {
            $query->where('transaction_status', $request->statusFilter);
        }
        
        // Apply search filter
        if ($request->filled('searchRider')) {
            $searchTerm = $request->searchRider;
            $query->where(function($q) use ($searchTerm) {
                $q->where('rider_id', 'like', '%' . $searchTerm . '%')
                  ->orWhere('rider_name', 'like', '%' . $searchTerm . '%');
            });
        }
        
        $transactions = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Calculate statistics based on the same access control and filters
        $statsQuery = HblTransaction::query();
        
        if ($user->isSuperAdmin() || $user->isViewer()) {
            // Superadmin and Viewer stats include all transactions
        } elseif ($user->isAdmin()) {
            // Admin stats include transactions from users they created + their own
            $userIds = $user->createdUsers()->pluck('id')->toArray();
            $userIds[] = $user->id;
            $statsQuery = $statsQuery->whereIn('user_id', $userIds);
        } else {
            // Regular user stats include only their own transactions
            $statsQuery = $statsQuery->where('user_id', $user->id);
        }
        
        // Apply the same time-based filtering to stats as applied to transactions
        if (!$showAllEntries) {
            // Only show entries from today (after 12 AM)
            $today = \Carbon\Carbon::now('Asia/Karachi')->startOfDay();
            $statsQuery->where('created_at', '>=', $today);
        }
        
        // Apply the same specific date filters to stats
        if ($request->filled('dateFilter')) {
            switch ($request->dateFilter) {
                case 'today':
                    $statsQuery->whereDate('created_at', today());
                    break;
                case 'week':
                    $statsQuery->where('created_at', '>=', now()->subWeek());
                    break;
                case 'month':
                    $statsQuery->whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year);
                    break;
            }
        }
        
        // Apply custom date range to stats
        if ($request->filled('from_date')) {
            $statsQuery->whereDate('created_at', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $statsQuery->whereDate('created_at', '<=', $request->to_date);
        }
        
        // Apply status filter to stats
        if ($request->filled('statusFilter')) {
            $statsQuery->where('transaction_status', $request->statusFilter);
        }
        
        // Apply search filter to stats
        if ($request->filled('searchRider')) {
            $searchTerm = $request->searchRider;
            $statsQuery->where(function($q) use ($searchTerm) {
                $q->where('rider_id', 'like', '%' . $searchTerm . '%')
                  ->orWhere('rider_name', 'like', '%' . $searchTerm . '%');
            });
        }
        
        $totalTransactions = $statsQuery->count();
        $totalAmount = $statsQuery->sum('deducted_amount'); // Sum based on applied filters
        $todayTransactions = $statsQuery->whereDate('created_at', today())->count();
        $activeRiders = $statsQuery->distinct('rider_id')->count();
        
        return view('hbl-konnect.index', compact(
            'transactions', 
            'totalTransactions', 
            'totalAmount', 
            'todayTransactions', 
            'activeRiders'
        ));
    }

    /**
     * Get rider details via AJAX
     */
    public function getRiderDetails(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rider_id' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid rider ID',
                'errors' => $validator->errors()
            ]);
        }

        try {
            // Use the inquiry endpoint that works in Postman
            $result = $this->hblService->inquireBill($request->rider_id);

            Log::info('Inquiry Result: ', $result);

            // Check if there's an error
            if (isset($result['error'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'API Error: ' . $result['error']
                ]);
            }

            // Check if the API returned success
            if (isset($result['code']) && $result['code'] == 200 && isset($result['data'])) {
                $data = $result['data'];
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'rider_id' => $data['rider_id'] ?? $request->rider_id,
                        'rider_name' => $data['rider_name'] ?? 'N/A',
                        'city' => $data['city'] ?? 'N/A',
                        'current_amount' => abs($data['amount'] ?? 0), // Convert negative to positive for display
                        'raw_amount' => $data['amount'] ?? 0, // Keep original value
                        'code' => $result['code'],
                        'message' => $result['message']
                    ],
                    'message' => 'Rider details fetched successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid API response structure',
                    'debug_data' => $result
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error fetching rider details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Process amount deduction with credit deduction based on user entered amount
     */
    public function deductAmount(Request $request)
    {
        $user = auth()->user();
        
        // Prevent viewer users from performing deductions
        if ($user && $user->isViewer()) {
            return response()->json([
                'success' => false,
                'message' => 'Viewer users are not allowed to perform transactions. This is a read-only account.'
            ], 403);
        }
        
        $isSuperAdmin = $user && $user->isSuperAdmin();
        
        // Different validation rules for superadmin vs others
        $validationRules = [
            'rider_id' => 'required|string|max:50',
            'rider_name' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'current_amount' => 'nullable|numeric'
        ];
        
        if ($isSuperAdmin) {
            // Superadmin can enter negative amounts
            $validationRules['deduct_amount'] = 'required|numeric|min:-999999.99|max:999999.99';
        } else {
            // Regular users and admins can only enter positive amounts
            $validationRules['deduct_amount'] = 'required|numeric|min:0.01|max:999999.99';
        }

        $validator = Validator::make($request->all(), $validationRules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ]);
        }

        try {
            $userEnteredAmount = floatval($request->deduct_amount);
            
            // Validate amount based on user role
            if (!$isSuperAdmin && $userEnteredAmount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Deduction amount must be greater than 0'
                ]);
            }
            
            // For superadmin, allow negative amounts (which means adding credit to rider)
            if ($isSuperAdmin && $userEnteredAmount == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Amount cannot be zero'
                ]);
            }

            // Credit deduction based on user's entered amount for non-admin users
            $user = auth()->user();
            if ($user && !$user->isAdmin() && !$user->isSuperAdmin()) {
                $wallet = $user->wallet;
                
                Log::info('HBL - Credit deduction attempt', [
                    'user_id' => $user->id,
                    'rider_id' => $request->rider_id,
                    'user_entered_amount' => $userEnteredAmount,
                    'wallet_exists' => $wallet ? 'yes' : 'no',
                    'wallet_active' => $wallet ? ($wallet->is_active ? 'yes' : 'no') : 'n/a',
                    'wallet_balance' => $wallet ? $wallet->remaining_amount : 'n/a'
                ]);
                
                // Check if user has active wallet
                if (!$wallet || !$wallet->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No active wallet found. Please contact administrator to assign credits.'
                    ]);
                }
                
                // Check if user has sufficient balance for the entered deduction amount
                if (!$wallet->hasSufficientBalance($userEnteredAmount)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient credits for HBL transaction. Available: ₨' . number_format($wallet->remaining_amount, 2) . ', Required: ₨' . number_format($userEnteredAmount, 2),
                        'insufficient_credits' => true,
                        'available_balance' => $wallet->remaining_amount,
                        'required_amount' => $userEnteredAmount
                    ], 403);
                }
                
                // Deduct credits equal to user's entered deduction amount
                if (!$wallet->deductAmount($userEnteredAmount)) {
                    Log::error('HBL - Failed to deduct credits', [
                        'user_id' => $user->id,
                        'user_entered_amount' => $userEnteredAmount,
                        'wallet_balance' => $wallet->remaining_amount,
                        'wallet_active' => $wallet->is_active
                    ]);
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to deduct credits. Please try again.'
                    ]);
                }
                
                // Create transaction record for credit deduction
                \App\Models\Transaction::create([
                    'wallet_id' => $wallet->id,
                    'user_id' => $user->id,
                    'transaction_id' => 'HBL-' . time() . '-' . rand(1000, 9999),
                    'amount' => $userEnteredAmount,
                    'type' => 'debit',
                    'description' => 'HBL Konnect Transaction - Rider: ' . $request->rider_id . ' - Amount: ₨' . number_format($userEnteredAmount, 2),
                    'status' => 'success',
                ]);
                
                Log::info('HBL - Credits deducted successfully', [
                    'user_id' => $user->id,
                    'rider_id' => $request->rider_id,
                    'user_entered_amount' => $userEnteredAmount,
                    'credits_deducted' => $userEnteredAmount,
                    'remaining_balance' => $wallet->fresh()->remaining_amount
                ]);
            }

            // Generate a unique transaction ID
            $transactionId = 'TXN_' . time() . '_' . rand(1000, 9999);

            // Make payment through GP API with EXACT user entered amount
            $paymentResult = $this->hblService->makePayment(
                $request->rider_id,
                $transactionId,
                $userEnteredAmount
            );

            Log::info('HBL Payment processed with user-entered amount', [
                'rider_id' => $request->rider_id,
                'user_entered_amount' => $userEnteredAmount,
                'transaction_id' => $transactionId,
                'payment_result' => $paymentResult
            ]);

            // Calculate remaining amount (for display purposes only)
            $currentAmount = floatval($request->current_amount ?? 0);
            $remainingAmount = $currentAmount - $userEnteredAmount;

            // Determine transaction status
            $status = 'failed';
            if (!isset($paymentResult['error'])) {
                if (isset($paymentResult['code']) && $paymentResult['code'] == 200) {
                    $status = 'success';
                } elseif (isset($paymentResult['message']) && stripos($paymentResult['message'], 'success') !== false) {
                    $status = 'success';
                }
            }

            // Save HBL transaction to database with exact user entered amount
            $transaction = HblTransaction::create([
                'user_id' => $user->id,  // Add the user who created this transaction
                'rider_id' => $request->rider_id,
                'rider_name' => $request->rider_name,
                'city' => $request->city,
                'current_amount' => $currentAmount,
                'deducted_amount' => $userEnteredAmount,  // Store exact user input
                'remaining_amount' => $remainingAmount,
                'transaction_id' => $transactionId,
                'transaction_status' => $status,
                'inquiry_response' => [], // Store previous inquiry if needed
                'payment_response' => $paymentResult
            ]);

            if ($status === 'success') {
                $response = [
                    'success' => true,
                    'message' => "Amount ₨{$userEnteredAmount} deducted successfully!",
                    'transaction_id' => $transaction->id,
                    'deducted_amount' => $userEnteredAmount,  // Return exact amount deducted
                    'remaining_amount' => $remainingAmount,
                    'data' => $paymentResult
                ];
                
                // Add user's current credit balance to response
                if ($user && !$user->isAdmin() && !$user->isSuperAdmin()) {
                    $wallet = $user->wallet;
                    $response['credit_info'] = [
                        'remaining_credits' => $wallet ? $wallet->remaining_amount : 0
                    ];
                }
                
                return response()->json($response);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed for amount ₨' . $userEnteredAmount . ': ' . ($paymentResult['error'] ?? 'Unknown error'),
                    'transaction_id' => $transaction->id
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error processing HBL payment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error occurred: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get transaction details (AJAX)
     */
    public function getTransaction($id)
    {
        try {
            $user = auth()->user();
            $query = HblTransaction::query();
            
            // Apply same access control as index method
            if ($user->isSuperAdmin() || $user->isViewer()) {
                // Superadmin and Viewer can see all transactions
                $query = $query->with('user');
            } elseif ($user->isAdmin()) {
                // Admin can see transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds)->with('user');
            } else {
                // Regular users can only see their own transactions
                $query = $query->where('user_id', $user->id);
            }
            
            $transaction = $query->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'transaction' => $transaction
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found'
            ]);
        }
    }

    /**
     * Show transaction details page
     */
    public function showTransaction($id)
    {
        try {
            $user = auth()->user();
            $query = HblTransaction::query();
            
            // Apply same access control as index method
            if ($user->isSuperAdmin() || $user->isViewer()) {
                // Superadmin and Viewer can see all transactions
                $query = $query->with('user');
            } elseif ($user->isAdmin()) {
                // Admin can see transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds)->with('user');
            } else {
                // Regular users can only see their own transactions
                $query = $query->where('user_id', $user->id);
            }
            
            $transaction = $query->findOrFail($id);
            
            return view('hbl-konnect.transaction-details', compact('transaction'));
        } catch (\Exception $e) {
            return redirect()->route('hbl-konnect.index')->with('error', 'Transaction not found or you do not have permission to view it.');
        }
    }

    /**
     * Print receipt for transaction
     */
    public function printReceipt($id)
    {
        try {
            $user = auth()->user();
            $query = HblTransaction::query();
            
            // Apply same access control as index method
            if ($user->isSuperAdmin() || $user->isViewer()) {
                // Superadmin and Viewer can see all transactions
                $query = $query->with('user');
            } elseif ($user->isAdmin()) {
                // Admin can see transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds)->with('user');
            } else {
                // Regular users can only see their own transactions
                $query = $query->where('user_id', $user->id);
            }
            
            $transaction = $query->findOrFail($id);
            
            return view('hbl-konnect.receipt', compact('transaction'));
        } catch (\Exception $e) {
            return redirect()->route('hbl-konnect.index')->with('error', 'Transaction not found or you do not have permission to view it.');
        }
    }

    /**
     * Download PDF for transaction
     */
    public function downloadPDF($id)
    {
        try {
            $user = auth()->user();
            $query = HblTransaction::query();
            
            // Apply same access control as index method
            if ($user->isSuperAdmin() || $user->isViewer()) {
                // Superadmin and Viewer can see all transactions
                $query = $query->with('user');
            } elseif ($user->isAdmin()) {
                // Admin can see transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds)->with('user');
            } else {
                // Regular users can only see their own transactions
                $query = $query->where('user_id', $user->id);
            }
            
            $transaction = $query->findOrFail($id);
            
            // For now, redirect to receipt view - you can implement PDF generation later
            return $this->printReceipt($id);
        } catch (\Exception $e) {
            return redirect()->route('hbl-konnect.index')->with('error', 'Transaction not found or you do not have permission to view it.');
        }
    }

    /**
     * Export HBL transactions to CSV - Matches exactly what user sees on frontend
     */
    public function export(Request $request)
    {
        try {
            $user = auth()->user();
            $query = HblTransaction::query();
            
            // Apply same access control as index method
            if ($user->isSuperAdmin() || $user->isViewer()) {
                // Superadmin and Viewer can see all transactions
                $query = $query->with('user');
            } elseif ($user->isAdmin()) {
                // Admin can see transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds)->with('user');
            } else {
                // Regular users can only see their own transactions
                $query = $query->where('user_id', $user->id);
            }
            
            // Apply same time-based filtering as index method
            $showAllEntries = $request->has('show_all') || 
                             $request->has('date_filter') || 
                             $request->filled('statusFilter') || 
                             $request->filled('searchRider') ||
                             $request->filled('dateFilter') ||
                             $request->filled('status') ||
                             $request->filled('search') ||
                             $request->filled('date_range') ||
                             $request->filled('from_date') || 
                             $request->filled('to_date');
            
            if (!$showAllEntries) {
                // Only show entries from today (after 12 AM) - same as index method
                $today = \Carbon\Carbon::now('Asia/Karachi')->startOfDay();
                $query->where('created_at', '>=', $today);
            }
            
            // Apply specific date filters
            if ($request->filled('dateFilter')) {
                switch ($request->dateFilter) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->where('created_at', '>=', now()->subWeek());
                        break;
                    case 'month':
                        $query->whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year);
                        break;
                }
            }
            
            // Apply custom date range
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            
            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }
            
            // Apply status filter
            if ($request->filled('statusFilter')) {
                $query->where('transaction_status', $request->statusFilter);
            }
            
            // Apply search filter
            if ($request->filled('searchRider')) {
                $searchTerm = $request->searchRider;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('rider_id', 'like', '%' . $searchTerm . '%')
                      ->orWhere('rider_name', 'like', '%' . $searchTerm . '%');
                });
            }
            
            // Legacy support for old parameter names
            if ($request->filled('status')) {
                $query->where('transaction_status', $request->status);
            }
            
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('rider_id', 'like', '%' . $searchTerm . '%')
                      ->orWhere('rider_name', 'like', '%' . $searchTerm . '%');
                });
            }
            
            // Handle date filtering based on date_range parameter
            if ($request->filled('date_range')) {
                switch ($request->date_range) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->where('created_at', '>=', now()->subWeek());
                        break;
                    case 'month':
                        $query->whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year);
                        break;
                    case 'custom':
                        if ($request->filled('from_date')) {
                            $query->whereDate('created_at', '>=', $request->from_date);
                        }
                        if ($request->filled('to_date')) {
                            $query->whereDate('created_at', '<=', $request->to_date);
                        }
                        break;
                }
            }
            
            $transactions = $query->orderBy('created_at', 'desc')->get();
            
            // Log export details for debugging
            Log::info('HBL Export executed', [
                'user_id' => $user->id,
                'filters' => $request->all(),
                'total_transactions' => $transactions->count(),
                'showAllEntries' => $showAllEntries
            ]);
            
            // Generate CSV content
            $csvData = [];
            $csvData[] = [
                'ID',
                'Rider ID',
                'Rider Name',
                'City',
                // 'Current Amount',
                'Amount',
                // 'Remaining Amount',
                // 'Transaction ID',
                'Status',
                'Created By',
                'Created At'
            ];
            
            foreach ($transactions as $transaction) {
                $csvData[] = [
                    $transaction->id,
                    $transaction->rider_id,
                    $transaction->rider_name ?? 'N/A',
                    $transaction->city ?? 'N/A',
                    // number_format($transaction->current_amount, 2),
                    number_format($transaction->deducted_amount, 2),
                    // number_format($transaction->remaining_amount, 2),
                    // $transaction->transaction_id ?? 'N/A',
                    ucfirst($transaction->transaction_status),
                    $transaction->user ? $transaction->user->name : 'N/A',
                    $transaction->created_at->format('Y-m-d H:i:s')
                ];
            }
            
            // Create descriptive filename based on filters
            $filename = 'hbl_transactions';
            if ($request->filled('date_range')) {
                $filename .= '_' . $request->date_range;
                if ($request->date_range === 'custom' && $request->filled('from_date') && $request->filled('to_date')) {
                    $filename .= '_' . $request->from_date . '_to_' . $request->to_date;
                }
            } else {
                $filename .= '_today';
            }
            if ($request->filled('status')) {
                $filename .= '_' . $request->status;
            }
            if ($request->filled('search')) {
                $filename .= '_search_' . preg_replace('/[^a-zA-Z0-9]/', '', $request->search);
            }
            $filename .= '_' . date('Y-m-d_H-i-s') . '.csv';
            
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, no-store, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0'
            ];
            
            $callback = function() use ($csvData) {
                $file = fopen('php://output', 'w');
                foreach ($csvData as $row) {
                    fputcsv($file, $row);
                }
                fclose($file);
            };
            
            return response()->stream($callback, 200, $headers);
            
        } catch (\Exception $e) {
            Log::error('Error exporting HBL transactions: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'request_data' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Failed to export transactions: ' . $e->getMessage());
        }
    }

    /**
     * Get rider transaction history
     */
    public function getRiderHistory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rider_id' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid rider ID',
                'errors' => $validator->errors()
            ]);
        }

        try {
            $user = auth()->user();
            $query = HblTransaction::where('rider_id', $request->rider_id);
            
            // Apply same access control as index method
            if ($user->isSuperAdmin() || $user->isViewer()) {
                // Superadmin and Viewer can see all transactions
            } elseif ($user->isAdmin()) {
                // Admin can see transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds);
            } else {
                // Regular users can only see their own transactions
                $query = $query->where('user_id', $user->id);
            }
            
            $transactions = $query->orderBy('created_at', 'desc')->get();
            $totalDeductions = $transactions->sum('deducted_amount');
            
            return response()->json([
                'success' => true,
                'transactions' => $transactions,
                'total_deductions' => $totalDeductions
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching rider history: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error occurred'
            ]);
        }
    }

    /**
     * Get account balance
     */
    public function getBalance()
    {
        try {
            // This would typically call the HBL API to get account balance
            // For now, return a mock response
            return response()->json([
                'success' => true,
                'data' => [
                    'balance' => 50000.00 // Mock balance
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting balance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to get balance'
            ]);
        }
    }

    /**
     * Check transaction status
     */
    public function checkStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid transaction ID',
                'errors' => $validator->errors()
            ]);
        }

        try {
            // This would typically call the HBL API to check transaction status
            // For now, return a mock response
            return response()->json([
                'success' => true,
                'data' => [
                    'status' => 'completed' // Mock status
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error checking transaction status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error occurred'
            ]);
        }
    }

    /**
     * Delete transaction
     */
    public function deleteTransaction($id)
    {
        try {
            $user = auth()->user();
            
            // Only superadmin and admin can delete transactions
            if (!$user->isSuperAdmin() && !$user->isAdmin()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to delete transactions'
                ], 403);
            }
            
            $query = HblTransaction::query();
            
            // Apply same access control as index method
            if ($user->isSuperAdmin()) {
                // Superadmin can delete all transactions
            } elseif ($user->isAdmin()) {
                // Admin can delete transactions from users they created + their own
                $userIds = $user->createdUsers()->pluck('id')->toArray();
                $userIds[] = $user->id;
                $query = $query->whereIn('user_id', $userIds);
            }
            
            $transaction = $query->findOrFail($id);
            $transaction->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Transaction deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error deleting transaction: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete transaction'
            ]);
        }
    }
}