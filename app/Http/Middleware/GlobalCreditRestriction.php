<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class GlobalCreditRestriction
{
    // Define credit costs for different operations - INCREASED COSTS
    protected $operationCosts = [
        // ACTUAL WORK OPERATIONS (These cost credits) - INCREASED COSTS
        'entries.store' => 150.00,       // PKR 150 per form entry submission (increased)
        'hbl-konnect.deduct-amount' => 100.00,  // PKR 100 per HBL transaction (increased)
        'hbl-konnect.get-rider-details' => 50.00, // PKR 50 per rider inquiry (increased)
        
        // NAVIGATION/VIEW OPERATIONS (These are FREE)
        'entries.create' => 0.00,        // FREE to view create form
        'entries.index' => 0.00,         // FREE to view entries list
        'dashboard' => 0.00,             // FREE dashboard access
        'summary' => 0.00,               // FREE summary access
        'hbl-konnect.index' => 0.00,     // FREE to view HBL dashboard
        'hbl-konnect.transaction' => 0.00, // FREE to view transaction details
        'users.index' => 0.00,           // FREE to view users (admin)
        'users.create' => 0.00,          // FREE to view user creation form
        'companies.index' => 0.00,       // FREE to view companies
        'companies.create' => 0.00,      // FREE to view company creation form
        
        // Default cost for any other operation (only for actual work)
        'default' => 0.00               // FREE by default (only charge for specific operations)
    ];

    /**
     * Handle an incoming request and apply global credit restrictions
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        // Skip credit check for guests, admins, super admins, and viewers
        if (!$user || $user->isAdmin() || $user->isSuperAdmin() || $user->isViewer()) {
            return $next($request);
        }

        // Skip credit check for certain routes (login, logout, etc.)
        if ($this->shouldSkipCreditCheck($request)) {
            return $next($request);
        }

        $wallet = $user->wallet;
        
        // Check if user has an active wallet
        if (!$wallet || !$wallet->is_active) {
            return $this->handleNoWallet($request);
        }

        // Get operation cost
        $operationCost = $this->getOperationCost($request);
        
        // Check if user has sufficient balance
        if (!$wallet->hasSufficientBalance($operationCost)) {
            return $this->handleInsufficientBalance($request, $wallet, $operationCost);
        }

        // Process the request
        $response = $next($request);

        // If the request was successful, deduct credits
        if ($response->isSuccessful() && $operationCost > 0) {
            $this->deductCredits($user, $operationCost, $request);
        }

        return $response;
    }

    /**
     * Determine if credit check should be skipped for this request
     */
    protected function shouldSkipCreditCheck(Request $request): bool
    {
        $skipRoutes = [
            'login',
            'logout',
            'register',
            'password.*',
            'verification.*',
            'profile.*',
            'deposit-request.*',
            'api.wallet.*',
            'credits.*',
            'hbl.callback',
            'hbl-konnect.deduct-amount',  // Skip middleware for HBL - let controller handle credits
            'hbl-konnect.get-rider-details',  // Skip middleware for HBL rider details
            'entries.store'  // Skip middleware for manual entries - let controller handle credits
        ];

        $currentRoute = $request->route() ? $request->route()->getName() : '';
        
        foreach ($skipRoutes as $pattern) {
            if (fnmatch($pattern, $currentRoute)) {
                return true;
            }
        }

        // Skip for API routes that are just fetching data
        if ($request->is('api/*') && $request->isMethod('GET')) {
            return true;
        }

        return false;
    }

    /**
     * Get the credit cost for the current operation
     */
    protected function getOperationCost(Request $request): float
    {
        $routeName = $request->route() ? $request->route()->getName() : '';
        
        // Special handling for HBL deduct-amount - cost based on transaction amount
        if ($routeName === 'hbl-konnect.deduct-amount' && $request->has('deduct_amount')) {
            $transactionAmount = floatval($request->input('deduct_amount', 0));
            // Charge 2% of transaction amount as credit cost (minimum 100 PKR) - INCREASED
            return max(100.00, $transactionAmount * 0.02);
        }
        
        // Check if we have a specific cost for this route
        if (isset($this->operationCosts[$routeName])) {
            return $this->operationCosts[$routeName];
        }

        // Check for pattern matches
        foreach ($this->operationCosts as $pattern => $cost) {
            if (fnmatch($pattern, $routeName)) {
                return $cost;
            }
        }

        // Only charge for specific work operations, not general navigation
        // For POST/PUT/PATCH requests that are actual work operations
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH')) {
            // Only charge for actual work operations, not navigation
            if (str_contains($routeName, 'store') || str_contains($routeName, 'update') || str_contains($routeName, 'deduct')) {
                return 100.00; // PKR 100 for actual work operations (increased)
            }
        }

        // For GET requests (viewing/navigation), always free
        return 0.00;
    }

    /**
     * Handle case when user has no wallet
     */
    protected function handleNoWallet(Request $request): Response
    {
        Log::info('User attempted operation without wallet', [
            'user_id' => Auth::id(),
            'route' => $request->route() ? $request->route()->getName() : '',
            'url' => $request->url()
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'error' => 'No active wallet found. Please contact administrator to assign credits.',
                'redirect' => route('deposit-request.create'),
                'wallet_required' => true
            ], 403);
        }

        return redirect()->route('deposit-request.create')
            ->with('error', 'No active wallet found. Please contact administrator to assign credits to your account.');
    }

    /**
     * Handle case when user has insufficient balance
     */
    protected function handleInsufficientBalance(Request $request, $wallet, float $operationCost): Response
    {
        Log::info('User attempted operation with insufficient balance', [
            'user_id' => Auth::id(),
            'route' => $request->route() ? $request->route()->getName() : '',
            'required_amount' => $operationCost,
            'available_balance' => $wallet->remaining_amount
        ]);

        $message = 'Insufficient credits to perform this operation. Available: PKR ' . number_format($wallet->remaining_amount, 2) . ', Required: PKR ' . number_format($operationCost, 2);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'error' => $message,
                'available_balance' => $wallet->remaining_amount,
                'required_amount' => $operationCost,
                'redirect' => route('deposit-request.create'),
                'insufficient_credits' => true
            ], 403);
        }

        return redirect()->route('deposit-request.create')
            ->with('error', $message)
            ->with('required_amount', $operationCost)
            ->with('available_balance', $wallet->remaining_amount);
    }

    /**
     * Deduct credits from user's wallet using direct database operations
     */
    protected function deductCredits($user, float $amount, Request $request): void
    {
        try {
            $wallet = $user->wallet;
            if (!$wallet || !$wallet->is_active) {
                return;
            }

            // Direct wallet update
            if ($wallet->deductAmount($amount)) {
                // Create transaction record
                $routeName = $request->route() ? $request->route()->getName() : 'unknown';
                $description = $this->getOperationDescription($routeName, $request);
                
                \App\Models\Transaction::create([
                    'wallet_id' => $wallet->id,
                    'user_id' => $user->id,
                    'transaction_id' => 'TXN-' . time() . '-' . rand(1000, 9999),
                    'amount' => $amount,
                    'type' => 'debit',
                    'description' => $description,
                    'status' => 'success',
                ]);

                Log::info('Credits deducted successfully', [
                    'user_id' => $user->id,
                    'amount' => $amount,
                    'operation' => $routeName,
                    'remaining_balance' => $wallet->fresh()->remaining_amount
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Credit deduction error', [
                'user_id' => $user->id,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get a human-readable description for the operation
     */
    protected function getOperationDescription(string $routeName, Request $request): string
    {
        $descriptions = [
            'entries.store' => 'Form Entry Submission',
            'entries.create' => 'View Entry Form',
            'hbl-konnect.deduct-amount' => 'HBL Transaction Processing',
            'hbl-konnect.get-rider-details' => 'Rider Details Inquiry',
            'dashboard' => 'Dashboard Access',
            'summary' => 'Summary Page Access'
        ];

        if (isset($descriptions[$routeName])) {
            return $descriptions[$routeName];
        }

        // Try to generate a description from route name
        $parts = explode('.', $routeName);
        return 'Operation: ' . ucwords(str_replace(['-', '_'], ' ', implode(' ', $parts)));
    }
}