<?php

namespace App\Http\Controllers;

use App\Models\DepositRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LedgerController extends Controller
{
    /**
     * Display the ledger with all deposit-related entries
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Base query for deposit requests
        $query = DepositRequest::with(['user', 'reviewer']);
        
        // Apply filters based on user role
        if ($user->isSuperAdmin()) {
            // Superadmin can see all requests - no restrictions
        } elseif ($user->isAdmin()) {
            // Regular admin can only see requests from users they created
            $query->whereHas('user', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } else {
            // Regular users can only see their own requests
            $query->where('user_id', $user->id);
        }
        
        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('user_id') && ($user->isAdmin() || $user->isSuperAdmin())) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('amount_from')) {
            $query->where('requested_amount', '>=', $request->amount_from);
        }
        
        if ($request->filled('amount_to')) {
            $query->where('requested_amount', '<=', $request->amount_to);
        }
        
        if ($request->filled('account_name')) {
            $query->where('account_name', 'like', '%' . $request->account_name . '%');
        }
        
        // Order by latest first
        $depositRequests = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get statistics
        $stats = $this->getStatistics($user);
        
        // Get users list for admin filter
        $users = [];
        if ($user->isSuperAdmin()) {
            // Superadmin can see all users
            $users = User::orderBy('name')->get(['id', 'name', 'email']);
        } elseif ($user->isAdmin()) {
            // Regular admin can only see users they created
            $users = User::where('created_by', $user->id)->orderBy('name')->get(['id', 'name', 'email']);
        }
        
        // Get unique account names for filter
        $accounts = DepositRequest::distinct('account_name')
            ->whereNotNull('account_name')
            ->pluck('account_name')
            ->sort()
            ->values();
        
        return view('ledger.index', compact(
            'depositRequests', 
            'stats', 
            'users', 
            'accounts'
        ));
    }
    
    /**
     * Get statistics for the ledger
     */
    private function getStatistics($user)
    {
        // Create a base query function to avoid query object reuse issues
        $baseQuery = function() use ($user) {
            $query = DepositRequest::query();
            
            // Apply user restrictions based on role
            if ($user->isSuperAdmin()) {
                // Superadmin can see all requests - no restrictions
            } elseif ($user->isAdmin()) {
                // Regular admin can only see requests from users they created
                $query->whereHas('user', function($q) use ($user) {
                    $q->where('created_by', $user->id);
                });
            } else {
                // Regular users can only see their own requests
                $query->where('user_id', $user->id);
            }
            
            return $query;
        };
        
        $stats = [
            'total_requests' => $baseQuery()->count(),
            'pending_requests' => $baseQuery()->where('status', 'pending')->count(),
            'approved_requests' => $baseQuery()->where('status', 'approved')->count(),
            'rejected_requests' => $baseQuery()->where('status', 'rejected')->count(),
            'total_amount_requested' => $baseQuery()->sum('requested_amount'),
            'total_amount_approved' => $baseQuery()->where('status', 'approved')->sum('requested_amount'),
            'this_month_requests' => $baseQuery()->whereMonth('created_at', now()->month)
                                              ->whereYear('created_at', now()->year)
                                              ->count(),
            'this_month_amount' => $baseQuery()->whereMonth('created_at', now()->month)
                                             ->whereYear('created_at', now()->year)
                                             ->sum('requested_amount'),
        ];
        
        return $stats;
    }
    
    /**
     * Show detailed view of a specific deposit request
     */
    public function show(DepositRequest $depositRequest)
    {
        $user = Auth::user();
        
        // Check permissions
        if (!$user->isAdmin() && !$user->isSuperAdmin() && $depositRequest->user_id !== $user->id) {
            abort(403, 'Unauthorized access to this deposit request.');
        }
        
        $depositRequest->load(['user', 'reviewer']);
        
        return view('ledger.request-details', compact('depositRequest'));
    }

    /**
     * Show deposit slip image page
     */
    public function slipImage(DepositRequest $depositRequest)
    {
        $user = Auth::user();
        
        // Check permissions
        if (!$user->isAdmin() && !$user->isSuperAdmin() && $depositRequest->user_id !== $user->id) {
            abort(403, 'Unauthorized access to this deposit slip.');
        }
        
        $depositRequest->load(['user', 'reviewer']);
        
        return view('ledger.slip-image', compact('depositRequest'));
    }

    /**
     * Show review page for deposit request (admin only)
     */
    public function review(DepositRequest $depositRequest)
    {
        $user = Auth::user();
        
        // Check admin permissions
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }
        
        // Check if request is still pending
        if ($depositRequest->status !== 'pending') {
            return redirect()->route('ledger.request-details', $depositRequest->id)
                ->with('error', 'This request has already been processed.');
        }
        
        $depositRequest->load(['user', 'reviewer']);
        
        return view('ledger.review', compact('depositRequest'));
    }
    
    /**
     * Export ledger data
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        
        // Base query for deposit requests
        $query = DepositRequest::with(['user', 'reviewer']);
        
        // Apply filters based on user role
        if ($user->isSuperAdmin()) {
            // Superadmin can see all requests - no restrictions
        } elseif ($user->isAdmin()) {
            // Regular admin can only see requests from users they created
            $query->whereHas('user', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        } else {
            // Regular users can only see their own requests
            $query->where('user_id', $user->id);
        }
        
        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('user_id') && ($user->isAdmin() || $user->isSuperAdmin())) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('amount_from')) {
            $query->where('requested_amount', '>=', $request->amount_from);
        }
        
        if ($request->filled('amount_to')) {
            $query->where('requested_amount', '<=', $request->amount_to);
        }
        
        if ($request->filled('account_name')) {
            $query->where('account_name', 'like', '%' . $request->account_name . '%');
        }
        
        $depositRequests = $query->orderBy('created_at', 'desc')->get();
        
        // Generate CSV
        $filename = 'deposit_ledger_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($depositRequests) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID',
                'User Name',
                'User Email',
                'Requested Amount',
                'Account Name',
                'Status',
                'Description',
                'Created At',
                'Reviewed At',
                'Reviewed By',
                'Admin Notes'
            ]);
            
            // CSV data
            foreach ($depositRequests as $request) {
                fputcsv($file, [
                    $request->id,
                    $request->user->name ?? 'N/A',
                    $request->user->email ?? 'N/A',
                    number_format($request->requested_amount, 2),
                    $request->account_name,
                    ucfirst($request->status),
                    $request->description ?? 'N/A',
                    $request->created_at->format('Y-m-d H:i:s'),
                    $request->reviewed_at ? $request->reviewed_at->format('Y-m-d H:i:s') : 'N/A',
                    $request->reviewer->name ?? 'N/A',
                    $request->admin_notes ?? 'N/A'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Process review for deposit request (admin only)
     */
    public function processReview(Request $request, DepositRequest $depositRequest)
    {
        $user = Auth::user();
        
        // Check admin permissions
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }
        
        // Check if request is still pending
        if ($depositRequest->status !== 'pending') {
            return redirect()->route('ledger.request-details', $depositRequest->id)
                ->with('error', 'This request has already been processed.');
        }
        
        // Validate the request
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'wallet_amount' => 'required_if:status,approved|numeric|min:0.01',
            'admin_notes' => 'nullable|string|max:1000',
        ]);
        
        try {
            \DB::beginTransaction();
            
            // Update the deposit request
            $depositRequest->update([
                'status' => $request->status,
                'reviewed_at' => now(),
                'reviewed_by' => $user->id,
                'admin_notes' => $request->admin_notes,
            ]);
            
            // If approved, add funds to user's wallet
            if ($request->status === 'approved') {
                $walletAmount = $request->wallet_amount;
                
                // Find or create user's wallet using the WalletService
                $walletUser = \App\Models\User::find($depositRequest->user_id);
                $wallet = $walletUser->wallet;
                
                if ($wallet && $wallet->is_active) {
                    // Update existing wallet - add to assigned_amount and recalculate remaining_amount
                    $newAssignedAmount = $wallet->assigned_amount + $walletAmount;
                    $newRemainingAmount = $newAssignedAmount - $wallet->spent_amount;
                    
                    $wallet->update([
                        'assigned_amount' => $newAssignedAmount,
                        'remaining_amount' => $newRemainingAmount,
                    ]);
                } else {
                    // Create new wallet
                    $wallet = \App\Models\Wallet::create([
                        'user_id' => $depositRequest->user_id,
                        'assigned_amount' => $walletAmount,
                        'spent_amount' => 0,
                        'remaining_amount' => $walletAmount,
                        'is_active' => true,
                        'assigned_by' => $user->id,
                        'assigned_at' => now(),
                    ]);
                }
                
                // Create transaction record
                \App\Models\Transaction::create([
                    'user_id' => $depositRequest->user_id,
                    'wallet_id' => $wallet->id,
                    'transaction_id' => 'DEP_' . $depositRequest->id . '_' . time(),
                    'type' => 'credit',
                    'amount' => $walletAmount,
                    'status' => 'success',
                    'description' => "Deposit request #" . $depositRequest->id . " approved",
                    'processed_at' => now(),
                ]);
            }
            
            \DB::commit();
            
            $message = $request->status === 'approved' 
                ? 'Deposit request approved successfully and funds added to user wallet.'
                : 'Deposit request rejected successfully.';
            
            return redirect()->route('ledger.request-details', $depositRequest->id)
                ->with('success', $message);
                
        } catch (\Exception $e) {
            \DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while processing the review: ' . $e->getMessage());
        }
    }
    
    /**
     * Get deposit slip image
     */
    public function getDepositSlip(DepositRequest $depositRequest)
    {
        $user = Auth::user();
        
        // Check permissions
        if (!$user->isAdmin() && !$user->isSuperAdmin() && $depositRequest->user_id !== $user->id) {
            abort(403, 'Unauthorized access to this deposit slip.');
        }
        
        if (!$depositRequest->deposit_slip || !\Storage::disk('public')->exists($depositRequest->deposit_slip)) {
            abort(404, 'Deposit slip not found.');
        }
        
        return \Storage::disk('public')->response($depositRequest->deposit_slip);
    }
}