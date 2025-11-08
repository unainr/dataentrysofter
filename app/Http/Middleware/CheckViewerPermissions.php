<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckViewerPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = auth()->user();
        
        // Non-viewers always have access
        if (!$user || !$user->isViewer()) {
            return $next($request);
        }
        
        // Check if viewer has the required permission
        if (!$user->hasViewerPermission($permission)) {
            // For AJAX requests, return JSON error
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to access this section. Please contact your administrator to request access.',
                    'permission_required' => $permission
                ], 403);
            }
            
            // For regular requests, redirect with toast message
            return redirect()->route('summary')->with('error', 'You do not have permission to access this section. Please contact your administrator to request access.');
        }
        
        return $next($request);
    }
}