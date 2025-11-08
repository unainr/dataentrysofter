<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        // STEP 1: Check credentials first
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // STEP 2: Get user and current session info
        $user = Auth::user();
        $currentSessionId = session()->getId();
        
        Log::info('User attempting login - credentials verified', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'current_session_id' => $currentSessionId,
            'stored_session_id' => $user->session_id,
            'is_logged_in' => $user->is_logged_in,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        // STEP 3: Check time-based login restrictions
        if (!$user->canLoginAtCurrentTime()) {
            // Log the user out immediately
            Auth::logout();
            
            // Get time range for error message
            $timeRange = $user->login_time_range;
            
            Log::info('User login blocked due to time restrictions', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'allowed_time_range' => $timeRange,
                'current_time' => now()->setTimezone($user->timezone ?? 'Asia/Karachi')->format('g:i A'),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);

            throw ValidationException::withMessages([
                'email' => "Login is restricted to specific hours. Your allowed login time is: {$timeRange}",
            ]);
        }

        // STEP 4: ULTRA-AGGRESSIVE SINGLE SESSION ENFORCEMENT
        // Check if user is already logged in from another session
        if ($user->is_logged_in && $user->session_id && $user->session_id !== $currentSessionId) {
            // Check if the stored session actually exists and is active
            $existingSessionExists = DB::table('sessions')
                ->where('id', $user->session_id)
                ->where('user_id', $user->id)
                ->exists();
            
            if ($existingSessionExists) {
                // User is already logged in from another browser - BLOCK this login attempt
                Auth::logout();
                
                Log::warning('Login blocked - user already logged in from another browser', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'existing_session_id' => $user->session_id,
                    'blocked_session_id' => $currentSessionId,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);

                throw ValidationException::withMessages([
                    'email' => 'This account is already logged in from another browser or device. Only one active session is allowed per user. Please logout from the other device first.',
                ]);
            }
        }

        // STEP 5: FORCE CLEANUP ALL OTHER SESSIONS FOR THIS USER
        try {
            // Delete ALL sessions for this user except the current one
            $deletedSessions = DB::table('sessions')
                ->where('user_id', $user->id)
                ->where('id', '!=', $currentSessionId)
                ->delete();
            
            if ($deletedSessions > 0) {
                Log::info('Forcefully terminated all other sessions for user', [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'current_session_id' => $currentSessionId,
                    'deleted_sessions_count' => $deletedSessions,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to cleanup other sessions', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
        
        // STEP 6: UPDATE USER LOGIN STATUS
        $user->is_logged_in = true;
        $user->session_id = $currentSessionId;
        $user->last_login_at = now();
        $user->save();
        
        Log::info('User logged in successfully with ultra-aggressive single session enforcement', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'session_id' => $currentSessionId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}