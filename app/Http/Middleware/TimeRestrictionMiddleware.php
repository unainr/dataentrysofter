<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class TimeRestrictionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip validation for login/logout routes to prevent redirect loops
        if ($request->routeIs('login') || $request->routeIs('logout') || 
            $request->is('login') || $request->is('logout') || 
            $request->is('api/*')) {
            return $next($request);
        }

        // Only check for authenticated users
        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = session()->getId();
            
            // Refresh user data from database to get latest state
            $user = $user->fresh();
            
            // Check if user is marked as logged out by admin
            if (!$user->is_logged_in) {
                Log::info('User marked as logged out by admin, terminating session', [
                    'user_id' => $user->id,
                    'session_id' => $currentSessionId,
                    'route' => $request->route()?->getName(),
                    'url' => $request->url()
                ]);
                
                $this->forceLogout($request, $user, $currentSessionId);
                return $this->redirectWithMessage('Your session has been terminated by an administrator. Please log in again.');
            }

            // CRITICAL: Check time-based login restrictions for active sessions
            if (!$user->canLoginAtCurrentTime()) {
                Log::warning('User session terminated due to time restrictions', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'allowed_time_range' => $user->login_time_range,
                    'current_time' => now()->setTimezone($user->timezone ?? 'Asia/Karachi')->format('g:i A'),
                    'session_id' => $currentSessionId,
                    'route' => $request->route()?->getName(),
                    'url' => $request->url(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                
                $this->forceLogout($request, $user, $currentSessionId);
                return $this->redirectWithMessage('Your login time has expired. You can only login during: ' . $user->login_time_range);
            }
            
            // Session validation
            $this->validateSession($request, $user, $currentSessionId);
        }
        
        return $next($request);
    }

    /**
     * Validate user session
     */
    private function validateSession(Request $request, $user, $currentSessionId): void
    {
        // Check for multiple sessions for this user
        $userSessionsCount = DB::table('sessions')
            ->where('user_id', $user->id)
            ->count();
        
        if ($userSessionsCount > 1) {
            Log::warning('Multiple sessions detected for user - cleaning up', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'sessions_count' => $userSessionsCount,
                'current_session_id' => $currentSessionId,
                'stored_session_id' => $user->session_id
            ]);
            
            // Delete ALL sessions for this user except the current one
            $deletedCount = DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentSessionId)
                ->delete();
            
            Log::info('Cleaned up multiple sessions', [
                'user_id' => $user->id,
                'deleted_sessions' => $deletedCount
            ]);
            
            // Update user's session ID to current
            $user->session_id = $currentSessionId;
            $user->save();
        }
        
        // Check if stored session ID matches current session
        if ($user->session_id && $user->session_id !== $currentSessionId) {
            // Check if the stored session actually exists in database
            $storedSessionExists = DB::table('sessions')
                ->where('id', $user->session_id)
                ->where('user_id', $user->id)
                ->exists();
            
            if ($storedSessionExists) {
                // Another session is active, terminate this one IMMEDIATELY
                Log::warning('Session ID mismatch - terminating unauthorized session', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'authorized_session_id' => $user->session_id,
                    'unauthorized_session_id' => $currentSessionId,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
                
                $this->forceLogout($request, $user, $currentSessionId);
                throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                    401, 
                    'This account is already logged in from another browser or device. Multiple logins are not allowed.'
                );
            } else {
                // Stored session doesn't exist, update to current session
                Log::info('Stored session expired, updating to current session', [
                    'user_id' => $user->id,
                    'expired_session_id' => $user->session_id,
                    'new_session_id' => $currentSessionId
                ]);
                
                $user->session_id = $currentSessionId;
                $user->save();
            }
        }
        
        // Verify current session exists in database
        $currentSessionExists = DB::table('sessions')
            ->where('id', $currentSessionId)
            ->where('user_id', $user->id)
            ->exists();
        
        if (!$currentSessionExists) {
            Log::info('Current session not found in database, logging out user', [
                'user_id' => $user->id,
                'session_id' => $currentSessionId
            ]);
            
            $this->forceLogout($request, $user, $currentSessionId);
            throw new \Symfony\Component\HttpKernel\Exception\HttpException(
                401, 
                'Your session has expired. Please log in again.'
            );
        }
        
        // Ensure session ID is properly tracked
        if (!$user->session_id) {
            $user->session_id = $currentSessionId;
            $user->save();
            
            Log::info('Set missing session ID for user', [
                'user_id' => $user->id,
                'session_id' => $currentSessionId
            ]);
        }
    }

    /**
     * Force logout user and clean up session data
     */
    private function forceLogout(Request $request, $user, $currentSessionId): void
    {
        try {
            // Mark user as logged out
            $user->is_logged_in = false;
            $user->session_id = null;
            $user->save();
            
            // Delete ALL sessions for this user from the database
            DB::table('sessions')->where('user_id', $user->id)->delete();
            
            // Logout from Laravel Auth
            Auth::logout();
            
            // Invalidate and regenerate session
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Clear all cookies
            $this->clearAuthCookies();
            
        } catch (\Exception $e) {
            Log::error('Error during force logout', [
                'user_id' => $user->id,
                'session_id' => $currentSessionId,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Clear authentication cookies
     */
    private function clearAuthCookies(): void
    {
        try {
            // Clear Laravel session cookie
            setcookie(config('session.cookie'), '', time() - 3600, '/', '', true, true);
            
            // Clear remember token cookie
            setcookie('remember_web_' . sha1(config('app.key')), '', time() - 3600, '/', '', true, true);
            
            // Clear any other auth-related cookies
            setcookie('laravel_session', '', time() - 3600, '/', '', true, true);
            
        } catch (\Exception $e) {
            Log::error('Error clearing auth cookies', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Redirect with message
     */
    private function redirectWithMessage(string $message): Response
    {
        return redirect('/login')->with('warning', $message);
    }
}