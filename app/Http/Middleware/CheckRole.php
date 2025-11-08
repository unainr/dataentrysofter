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
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user has a role property and it's not null or empty
        if (!isset($user->role) || is_null($user->role) || empty($user->role)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'User role not defined',
                    'debug' => 'Role value: ' . ($user->role ?? 'NULL')
                ], 403);
            }
            abort(403, 'User role not defined. Role value: ' . ($user->role ?? 'NULL'));
        }

        // Check if user has any of the required roles
        if (!in_array($user->role, $roles)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthorized access',
                    'message' => 'You do not have permission to access this resource.'
                ], 403);
            }

            // For web requests, redirect to dashboard with error message
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this resource.');
        }

        return $next($request);
    }
}