<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            // Redirect to login route (Laravel Breeze compatible)
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user has a role property
        if (!property_exists($user, 'role') || is_null($user->role)) {
            abort(403, 'User role not defined');
        }

        // Check if user has any of the required roles
        if (!in_array($user->role, $roles)) {
            // Better error handling for different request types
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthorized access',
                    'message' => 'You do not have permission to access this resource.'
                ], 403);
            }

            // For web requests, you can redirect to dashboard with error message
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this resource.');
            
            // Or use abort for a 403 page (uncomment if preferred)
            // abort(403, 'Unauthorized access');
        }

        return $next($request);
    }
}