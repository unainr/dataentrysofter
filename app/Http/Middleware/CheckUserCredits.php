<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserCredits
{
    /**
     * Handle an incoming request.
     * This middleware checks if user has sufficient credits for operations
     */
    public function handle(Request $request, Closure $next, float $requiredAmount = 0): Response
    {
        $user = Auth::user();
        
        // Skip check for admins and super admins
        if ($user && ($user->isAdmin() || $user->isSuperAdmin())) {
            return $next($request);
        }
        
        // Skip check if no amount required
        if ($requiredAmount <= 0) {
            return $next($request);
        }
        
        $wallet = $user ? $user->wallet : null;
        
        // Check if user has active wallet
        if (!$wallet || !$wallet->is_active) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'No active wallet found. Please contact administrator to assign credits.',
                    'redirect' => route('deposit-request.create')
                ], 403);
            }
            
            return redirect()->route('deposit-request.create')
                ->with('error', 'No active wallet found. Please request credits from administrator.');
        }
        
        // Check if user has sufficient balance
        if (!$wallet->hasSufficientBalance($requiredAmount)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Insufficient credits. Available: PKR ' . number_format($wallet->remaining_amount, 2) . ', Required: PKR ' . number_format($requiredAmount, 2),
                    'available_balance' => $wallet->remaining_amount,
                    'required_amount' => $requiredAmount,
                    'redirect' => route('deposit-request.create')
                ], 403);
            }
            
            return redirect()->route('deposit-request.create')
                ->with('error', 'Insufficient credits. Available: PKR ' . number_format($wallet->remaining_amount, 2) . ', Required: PKR ' . number_format($requiredAmount, 2));
        }
        
        return $next($request);
    }
}