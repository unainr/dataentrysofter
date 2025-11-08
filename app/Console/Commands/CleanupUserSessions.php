<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class CleanupUserSessions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sessions:cleanup {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up orphaned sessions and enforce single session policy';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting session cleanup...');
        
        $cleanedUp = 0;
        $usersFixed = 0;
        
        try {
            // Get all users who are marked as logged in
            $loggedInUsers = User::where('is_logged_in', true)->get();
            
            foreach ($loggedInUsers as $user) {
                // Get all sessions for this user
                $userSessions = DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->get();
                
                $sessionCount = $userSessions->count();
                
                if ($sessionCount === 0) {
                    // User is marked as logged in but has no sessions
                    $user->is_logged_in = false;
                    $user->session_id = null;
                    $user->save();
                    
                    $this->warn("Fixed user {$user->email} - marked as logged in but no sessions found");
                    $usersFixed++;
                    
                } elseif ($sessionCount > 1) {
                    // User has multiple sessions - keep only the most recent one
                    $latestSession = $userSessions->sortByDesc('last_activity')->first();
                    
                    // Delete all other sessions
                    $deletedCount = DB::table('sessions')
                        ->where('user_id', $user->id)
                        ->where('id', '!=', $latestSession->id)
                        ->delete();
                    
                    // Update user's session ID to the latest one
                    $user->session_id = $latestSession->id;
                    $user->save();
                    
                    $this->warn("Fixed user {$user->email} - had {$sessionCount} sessions, kept latest, deleted {$deletedCount}");
                    $cleanedUp += $deletedCount;
                    $usersFixed++;
                    
                } elseif ($user->session_id !== $userSessions->first()->id) {
                    // User's stored session ID doesn't match their actual session
                    $actualSession = $userSessions->first();
                    $user->session_id = $actualSession->id;
                    $user->save();
                    
                    $this->info("Updated session ID for user {$user->email}");
                    $usersFixed++;
                }
            }
            
            // Clean up sessions for users who are marked as logged out
            $orphanedSessions = DB::table('sessions')
                ->join('users', 'sessions.user_id', '=', 'users.id')
                ->where('users.is_logged_in', false)
                ->whereNotNull('sessions.user_id')
                ->count();
            
            if ($orphanedSessions > 0) {
                $deletedOrphaned = DB::table('sessions')
                    ->join('users', 'sessions.user_id', '=', 'users.id')
                    ->where('users.is_logged_in', false)
                    ->whereNotNull('sessions.user_id')
                    ->delete();
                
                $this->warn("Cleaned up {$deletedOrphaned} orphaned sessions for logged-out users");
                $cleanedUp += $deletedOrphaned;
            }
            
            // Clean up expired sessions (older than 2 hours)
            $expiredTime = now()->subHours(2)->timestamp;
            $expiredSessions = DB::table('sessions')
                ->where('last_activity', '<', $expiredTime)
                ->count();
            
            if ($expiredSessions > 0) {
                // Mark users as logged out if their sessions are expired
                $expiredUserIds = DB::table('sessions')
                    ->where('last_activity', '<', $expiredTime)
                    ->whereNotNull('user_id')
                    ->pluck('user_id')
                    ->unique();
                
                foreach ($expiredUserIds as $userId) {
                    User::where('id', $userId)->update([
                        'is_logged_in' => false,
                        'session_id' => null
                    ]);
                }
                
                $deletedExpired = DB::table('sessions')
                    ->where('last_activity', '<', $expiredTime)
                    ->delete();
                
                $this->warn("Cleaned up {$deletedExpired} expired sessions (older than 2 hours)");
                $cleanedUp += $deletedExpired;
            }
            
            $this->info("Session cleanup completed!");
            $this->info("- Sessions cleaned up: {$cleanedUp}");
            $this->info("- Users fixed: {$usersFixed}");
            
            // Log the cleanup activity
            Log::info('Session cleanup completed', [
                'sessions_cleaned' => $cleanedUp,
                'users_fixed' => $usersFixed,
                'timestamp' => now()
            ]);
            
        } catch (\Exception $e) {
            $this->error('Error during session cleanup: ' . $e->getMessage());
            Log::error('Session cleanup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return 1;
        }
        
        return 0;
    }
}