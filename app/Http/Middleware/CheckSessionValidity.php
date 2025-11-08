<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionValidity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check for authenticated users
        if (Auth::check()) {
            $user = Auth::user();
            $currentSessionId = session()->getId();
            
            // Check if user is marked as logged out by admin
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

            // Check time-based login restrictions for active sessions
            if (!$user->canLoginAtCurrentTime()) {
                Log::info('User session terminated due to time restrictions', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'allowed_time_range' => $user->login_time_range,
                    'current_time' => now()->setTimezone($user->timezone ?? 'Asia/Karachi')->format('g:i A'),
                    'session_id' => $currentSessionId
                ]);
                
                // Mark user as logged out and clear session
                $user->is_logged_in = false;
                $user->session_id = null;
                $user->save();
                
                // Delete the current session from the database
                DB::table('sessions')->where('id', $currentSessionId)->delete();
                
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect('/login')->with('warning', 'Your login time has expired. You can only login during: ' . $user->login_time_range);
            }
            
            // AGGRESSIVE SESSION VALIDATION
            if ($user->session_id) {
                // Check if current session matches stored session
                if ($user->session_id !== $currentSessionId) {
                    Log::info('Session ID mismatch detected - logging out user', [
                        'user_id' => $user->id,
                        'user_email' => $user->email,
                        'stored_session_id' => $user->session_id,
                        'current_session_id' => $currentSessionId,
                        'ip_address' => request()->ip(),
                        'user_agent' => request()->userAgent()
                    ]);
                    
                    // Mark user as logged out
                    $user->is_logged_in = false;
                    $user->session_id = null;
                    $user->save();
                    
                    // Delete the current session from the database
                    DB::table('sessions')
                        ->where('id', $currentSessionId)
                        ->delete();
                    
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    
                    return redirect('/login')->with('warning', 'This account is already logged in from another browser or device. Multiple logins are not allowed.');
                }
            }
            
            // Verify current session exists in database
            $currentSessionExists = DB::table('sessions')
                ->where('id', $currentSessionId)
                ->exists();
            
            if (!$currentSessionExists) {
                Log::info('Current session not found in database, logging out user', [
                    'user_id' => $user->id,
                    'session_id' => $currentSessionId
                ]);
                
                // Session has been invalidated, log out the user
                $user->is_logged_in = false;
                $user->session_id = null;
                $user->save();
                
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return redirect('/login')->with('warning', 'Your session has expired. Please log in again.');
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
        
        return $next($request);
    }
}