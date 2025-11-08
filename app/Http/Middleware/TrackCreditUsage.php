<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;
use App\Services\WalletService;
use Symfony\Component\HttpFoundation\Response;

class TrackCreditUsage
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Handle an incoming request and track credit usage
     */
    public function handle(Request $request, Closure $next, string $operation = 'general', float $cost = 0): Response
    {
        $user = Auth::user();
        
        // Skip tracking for admins and super admins
        if (!$user || $user->isAdmin() || $user->isSuperAdmin()) {
            return $next($request);
        }
        
        // Skip if no cost
        if ($cost <= 0) {
            return $next($request);
        }
        
        $response = $next($request);
        
        // Only deduct credits if the operation was successful
        if ($response->isSuccessful()) {
            try {
                $wallet = $user->wallet;
                
                if ($wallet && $wallet->is_active && $wallet->hasSufficientBalance($cost)) {
                    // Deduct credits
                    $result = $this->walletService->processPayment(
                        $user, 
                        $cost, 
                        "Credit usage for: {$operation}"
                    );
                    
                    if ($result['success']) {
                        Log::info('Credit usage tracked', [
                            'user_id' => $user->id,
                            'operation' => $operation,
                            'cost' => $cost,
                            'remaining_balance' => $result['remaining_balance']
                        ]);
                        
                        // Add credit info to response if it's JSON
                        if ($response->headers->get('content-type') === 'application/json') {
                            $data = json_decode($response->getContent(), true);
                            if (is_array($data)) {
                                $data['credit_info'] = [
                                    'cost' => $cost,
                                    'remaining_balance' => $result['remaining_balance'],
                                    'operation' => $operation
                                ];
                                $response->setContent(json_encode($data));
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Credit usage tracking failed', [
                    'user_id' => $user->id,
                    'operation' => $operation,
                    'cost' => $cost,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return $response;
    }
}