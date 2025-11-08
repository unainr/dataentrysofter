<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionValiditySimple
{
    /**
     * Handle an incoming request - Simple version for testing.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check for authenticated users
        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = session()->getId();
            
            // Only check if user is marked as logged out by admin
            if (!$user->is_logged_in) {
                Log::info('User marked as logged out by admin, terminating session', [
                    'user_id' => $user->id,
                    'session_id' => $currentSessionId
                ]);
                
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect('/login')->with('warning', 'Your session has been terminated by an administrator. Please log in again.');
            }
            
            // Update session ID if not set or different (but don't log out)
            if (!$user->session_id || $user->session_id !== $currentSessionId) {
                $user->session_id = $currentSessionId;
                $user->save();
                
                Log::info('Updated session ID for user', [
                    'user_id' => $user->id,
                    'session_id' => $currentSessionId
                ]);
            }
        }
        
        return $next($request);
    }
}