<?php

namespace App\Http\Controllers;

use App\Models\DepositRequest;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\File;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class DepositRequestController extends Controller
{
    use AuthorizesRequests;

    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Show deposit request form
     */
    public function create()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        
        // Check if user has pending requests
        $hasPendingRequest = DepositRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        // Get user's request history
        $recentRequests = DepositRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $accounts = [
            'HBL (Habib Bank Limited)',
            'NBP (National Bank of Pakistan)',
            'UBL (United Bank Limited)',
            'MCB (Muslim Commercial Bank)',
            'ABL (Allied Bank Limited)',
            'Standard Chartered Bank',
            'Faysal Bank',
            'Bank Al Falah',
            'Askari Bank',
            'JS Bank',
            'Meezan Bank',
            'Bank Islam Pakistan',
            'Soneri Bank',
            'Bank of Punjab',
            'Sindh Bank',
            'Locker',
            'Ashraf Cash Rec',
            'Furqan Cash Rec',
            'Yasir Cash Rec',
            'Sohail Cash Rec',
            'Dukan Cash Rec'
        ];

        return view('deposit-request', compact('wallet', 'hasPendingRequest', 'recentRequests', 'accounts'));
    }

    /**
     * Store deposit request
     */
    public function store(Request $request)
    {
        // Add comprehensive logging
        Log::info('Deposit request received', [
            'user_id' => Auth::id(),
            'request_data' => $request->except(['deposit_slip']),
            'has_file' => $request->hasFile('deposit_slip'),
            'file_info' => $request->hasFile('deposit_slip') ? [
                'original_name' => $request->file('deposit_slip')->getClientOriginalName(),
                'size' => $request->file('deposit_slip')->getSize(),
                'mime_type' => $request->file('deposit_slip')->getMimeType()
            ] : null
        ]);

        try {
            $user = Auth::user();

            // Check if user already has a pending request
            $hasPendingRequest = DepositRequest::where('user_id', $user->id)
                ->where('status', 'pending')
                ->exists();

            if ($hasPendingRequest) {
                Log::info('User has pending request', ['user_id' => $user->id]);
                return response()->json([
                    'success' => false,
                    'error' => 'You already have a pending deposit request. Please wait for it to be processed.'
                ], 422);
            }

            // Custom validation messages
            $messages = [
                'requested_amount.required' => 'The requested amount is required.',
                'requested_amount.numeric' => 'The requested amount must be a valid number.',
                'requested_amount.min' => 'The minimum deposit amount is PKR 100.',
                'requested_amount.max' => 'The maximum deposit amount is PKR 1,000,000.',
                'account_name.required' => 'Please select an account.',
                'deposit_slip.required' => 'Please upload a deposit slip image.',
                'deposit_slip.image' => 'The deposit slip must be an image file (JPG, PNG, GIF).',
                'deposit_slip.max' => 'The deposit slip image size must not exceed 5MB.',
                'deposit_slip.dimensions' => 'The deposit slip image must be at least 200x200 pixels.',
            ];

            $validated = $request->validate([
                'requested_amount' => 'required|numeric|min:100|max:1000000',
                'account_name' => 'required|string|max:255',
                'description' => 'nullable|string|max:500',
                'deposit_slip' => [
                    'required',
                    'image',
                    'max:5120', // 5MB in KB
                    'dimensions:min_width=200,min_height=200'
                ]
            ], $messages);

            Log::info('Validation passed', ['validated_data' => $validated]);

            // Store deposit slip
            $depositSlipPath = null;
            if ($request->hasFile('deposit_slip')) {
                try {
                    $file = $request->file('deposit_slip');
                    $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                    $depositSlipPath = $file->storeAs(
                        'deposit-slips/' . date('Y/m'),
                        $filename,
                        'public'
                    );
                    
                    Log::info('File uploaded successfully', [
                        'path' => $depositSlipPath,
                        'filename' => $filename
                    ]);
                } catch (\Exception $e) {
                    Log::error('File upload failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'error' => 'Failed to upload deposit slip. Please try again.'
                    ], 500);
                }
            }

            // Create deposit request
            $depositRequest = DepositRequest::create([
                'user_id' => $user->id,
                'requested_amount' => $validated['requested_amount'],
                'account_name' => $validated['account_name'],
                'description' => $validated['description'],
                'deposit_slip' => $depositSlipPath,
                'status' => 'pending'
            ]);

            Log::info('Deposit request created successfully', [
                'request_id' => $depositRequest->id,
                'user_id' => $user->id
            ]);

            // Check if this is an AJAX request
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Deposit request submitted successfully! It will be reviewed by an administrator.',
                    'request_id' => $depositRequest->id,
                    'redirect_url' => route('deposit-request.success', $depositRequest->id)
                ]);
            }

            // For regular form submission, redirect to success page
            return redirect()->route('deposit-request.success', $depositRequest->id);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed', [
                'errors' => $e->validator->getMessageBag()->toArray(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->validator->getMessageBag()
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Deposit request submission failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to submit deposit request. Please try again or contact support.',
                'debug_error' => app()->isLocal() ? $e->getMessage() : null // Only show in local environment
            ], 500);
        }
    }

    /**
     * Show deposit request success page
     */
    public function success(DepositRequest $depositRequest)
    {
        // Check if user owns this request
        if ($depositRequest->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this request.');
        }

        $request = $depositRequest;
        return view('deposit-request-success', compact('request'));
    }

    /**
     * Get user's deposit requests
     */
    public function getUserRequests()
    {
        $requests = DepositRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'requests' => $requests
        ]);
    }

    /**
     * Admin: Get all deposit requests
     * Note: Admin middleware ensures only admins can access this
     */
    public function adminIndex(Request $request)
    {
        $currentUser = Auth::user();
        $query = DepositRequest::with(['user', 'reviewer']);

        // Restrict access based on admin role
        if ($currentUser->isSuperAdmin()) {
            // Superadmin can see everything - no additional restrictions
        } else if ($currentUser->isAdmin()) {
            // Regular admin can only see requests from users they created
            $query->whereHas('user', function($q) use ($currentUser) {
                $q->where('created_by', $currentUser->id);
            });
        } else {
            // Non-admin users shouldn't access this, but just in case
            abort(403, 'Unauthorized access');
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%')
                  ->orWhere('email', 'like', '%' . $request->user . '%');
            });
        }

        if ($request->filled('account')) {
            $query->where('account_name', $request->account);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(20);

        // Append query parameters to pagination links
        $requests->appends($request->query());

        // Calculate stats based on admin permissions
        $statsQuery = DepositRequest::query();
        if (!$currentUser->isSuperAdmin() && $currentUser->isAdmin()) {
            $statsQuery->whereHas('user', function($q) use ($currentUser) {
                $q->where('created_by', $currentUser->id);
            });
        }

        $stats = [
            'pending' => (clone $statsQuery)->where('status', 'pending')->count(),
            'approved' => (clone $statsQuery)->where('status', 'approved')->count(),
            'rejected' => (clone $statsQuery)->where('status', 'rejected')->count(),
            'total' => $statsQuery->count()
        ];

        return view('admin.deposit-requests', compact('requests', 'stats'));
    }

    /**
     * Admin: Show single deposit request
     */
   /**
     * Admin: Show single deposit request
     * Handle both web view and AJAX JSON requests
     */
    public function adminShow(DepositRequest $depositRequest)
    {
        $depositRequest->load(['user', 'reviewer']);
        
        // Check if this is an AJAX request
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'request' => [
                    'id' => $depositRequest->id,
                    'requested_amount' => $depositRequest->requested_amount,
                    'account_name' => $depositRequest->account_name,
                    'description' => $depositRequest->description,
                    'status' => $depositRequest->status,
                    'admin_notes' => $depositRequest->admin_notes,
                    'created_at' => $depositRequest->created_at->toISOString(),
                    'reviewed_at' => $depositRequest->reviewed_at ? $depositRequest->reviewed_at->toISOString() : null,
                    'user' => [
                        'name' => $depositRequest->user->name,
                        'email' => $depositRequest->user->email,
                    ],
                    'reviewer' => $depositRequest->reviewer ? [
                        'name' => $depositRequest->reviewer->name,
                        'email' => $depositRequest->reviewer->email,
                    ] : null
                ]
            ]);
        }
        
        // Return blade view for direct web access
        return view('admin.deposit-requests.show', compact('depositRequest'));
    }

    /**
     * Admin: Review deposit request
     * Note: Admin middleware ensures only admins can access this
     */
    public function adminReview(Request $request, DepositRequest $depositRequest)
    {
        // Check if request is still pending
        if (!$depositRequest->isPending()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'This request has already been processed.'
                ], 422);
            }
            
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $validated = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string|max:1000',
            'wallet_amount' => 'required_if:status,approved|nullable|numeric|min:0'
        ]);

        try {
            $depositRequest->update([
                'status' => $validated['status'],
                'admin_notes' => $validated['admin_notes'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now()
            ]);

            $walletAmount = null;
            
            // If approved, add amount to wallet
            if ($validated['status'] === 'approved') {
                $user = $depositRequest->user;
                $wallet = $user->wallet;
                $walletAmount = $validated['wallet_amount'];

                if ($wallet && $wallet->is_active) {
                    // Update existing wallet
                    $this->walletService->updateWalletAmount($wallet, $wallet->assigned_amount + $walletAmount);
                } else {
                    // Create new wallet
                    $this->walletService->createWallet($user, $walletAmount, Auth::user());
                }
            }

            // If it's an AJAX request, return JSON
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Deposit request ' . $validated['status'] . ' successfully!',
                    'redirect_url' => route('admin.deposit-request.success', [
                        'depositRequest' => $depositRequest->id,
                        'status' => $validated['status'],
                        'walletAmount' => $walletAmount
                    ])
                ]);
            }

            // For regular form submission, redirect to success page
            return redirect()->route('admin.deposit-request.success', [
                'depositRequest' => $depositRequest->id,
                'status' => $validated['status'],
                'walletAmount' => $walletAmount
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process deposit request: ' . $e->getMessage());
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to process request. Please try again.'
                ], 500);
            }
            
            return redirect()->back()->with('error', 'Failed to process request. Please try again.');
        }
    }

    /**
     * Admin: Show success page after processing deposit request
     */
    public function adminSuccess(Request $request, DepositRequest $depositRequest)
    {
        $status = $request->get('status', $depositRequest->status);
        $walletAmount = $request->get('walletAmount');
        
        return view('admin.deposit-request-success', compact('depositRequest', 'status', 'walletAmount'));
    }

    /**
     * Admin: Get deposit slip image
     * Note: Admin middleware ensures only admins can access this
     */
    public function getDepositSlip(DepositRequest $depositRequest)
    {
        if (!$depositRequest->deposit_slip || !Storage::disk('public')->exists($depositRequest->deposit_slip)) {
            abort(404);
        }

        return Storage::disk('public')->response($depositRequest->deposit_slip);
    }
}