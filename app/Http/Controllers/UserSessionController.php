<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class UserSessionController extends Controller
{
    /**
     * Display a listing of user sessions with enhanced activity tracking.
     */
    public function index()
    {
        try {
            $user = Auth::user();
            
            // Debug information
            \Log::info('UserSessionController@index called', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'user_name' => $user->name
            ]);
            
            if ($user->isSuperAdmin()) {
                // Super admin sees all users with additional statistics
                $users = User::with(['creator', 'createdUsers'])
                    ->orderBy('role', 'desc')
                    ->orderBy('name')
                    ->get();
                    
                $stats = [
                    'total_users' => User::count(),
                    'online_users' => User::where('is_logged_in', true)->count(),
                    'offline_users' => User::where('is_logged_in', false)->count(),
                    'admins' => User::where('role', 'admin')->count(),
                    'regular_users' => User::where('role', 'user')->count(),
                    'superadmins' => User::where('role', 'superadmin')->count(),
                    'never_logged_in' => User::whereNull('last_login_at')->count(),
                    'logged_in_today' => User::whereDate('last_login_at', today())->count(),
                ];
                
                \Log::info('SuperAdmin view', [
                    'users_count' => $users->count(),
                    'stats' => $stats
                ]);
                
            } elseif ($user->isAdmin()) {
                // Admin sees only users they created and themselves
                $adminUsers = User::where('created_by', $user->id)
                    ->with(['creator', 'createdUsers'])
                    ->orderBy('name')
                    ->get();
                    
                // Add the admin user to the collection if not already included
                if (!$adminUsers->contains('id', $user->id)) {
                    $adminUsers->push($user);
                }
                
                $users = $adminUsers;
                $stats = [
                    'total_users' => $adminUsers->count(),
                    'online_users' => $adminUsers->where('is_logged_in', true)->count(),
                    'offline_users' => $adminUsers->where('is_logged_in', false)->count(),
                    'my_users' => User::where('created_by', $user->id)->count(),
                    'never_logged_in' => $adminUsers->whereNull('last_login_at')->count(),
                    'logged_in_today' => $adminUsers->filter(function($u) {
                        return $u->last_login_at && $u->last_login_at->isToday();
                    })->count(),
                ];
                
                \Log::info('Admin view', [
                    'users_count' => $users->count(),
                    'stats' => $stats
                ]);
                
            } else {
                \Log::error('Unauthorized access attempt', [
                    'user_id' => $user->id,
                    'user_role' => $user->role
                ]);
                abort(403, 'Unauthorized');
            }
            
            // Ensure we have data
            if (!isset($users) || !isset($stats)) {
                \Log::error('Missing users or stats data');
                $users = collect([]);
                $stats = [
                    'total_users' => 0,
                    'online_users' => 0,
                    'offline_users' => 0,
                    'admins' => 0,
                    'regular_users' => 0,
                    'superadmins' => 0,
                    'never_logged_in' => 0,
                    'logged_in_today' => 0,
                ];
            }
            
            \Log::info('Final data before view', [
                'users_count' => $users->count(),
                'stats' => $stats
            ]);
            
            return view('users.user-management', compact('users', 'stats'));
            
        } catch (\Exception $e) {
            \Log::error('Error in UserSessionController@index', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return with empty data in case of error
            $users = collect([]);
            $stats = [
                'total_users' => 0,
                'online_users' => 0,
                'offline_users' => 0,
                'admins' => 0,
                'regular_users' => 0,
                'superadmins' => 0,
                'never_logged_in' => 0,
                'logged_in_today' => 0,
            ];
            
            return view('users.user-management', compact('users', 'stats'));
        }
    }
    
    /**
     * Log out a specific user and invalidate their session.
     */
    public function logout($id)
    {
        $currentUser = Auth::user();
        $targetUser = User::findOrFail($id);
        
        // Check permissions
        if ($currentUser->isSuperAdmin() || 
            ($currentUser->isAdmin() && $targetUser->created_by == $currentUser->id) || 
            $currentUser->id == $targetUser->id) {
            
            // Store the session ID before clearing it
            $sessionId = $targetUser->session_id;
            
            // Update user login status
            $targetUser->is_logged_in = false;
            $targetUser->session_id = null;
            $targetUser->save();
            
            // If user is logging themselves out, also invalidate their session
            if ($currentUser->id == $targetUser->id) {
                Auth::logout();
                session()->invalidate();
                session()->regenerateToken();
                return redirect('/login')->with('success', 'You have been logged out successfully');
            }
            
            // For other users, invalidate their session by deleting it from sessions table
            if ($sessionId) {
                try {
                    // Delete the user's session from the sessions table
                    DB::table('sessions')->where('id', $sessionId)->delete();
                    
                    // Also delete any sessions for this user (in case of multiple sessions)
                    DB::table('sessions')->where('user_id', $targetUser->id)->delete();
                    
                    \Log::info('Session invalidated for user', [
                        'user_id' => $targetUser->id,
                        'user_name' => $targetUser->name,
                        'session_id' => $sessionId,
                        'logged_out_by' => $currentUser->name
                    ]);
                } catch (\Exception $e) {
                    \Log::error('Failed to invalidate session', [
                        'user_id' => $targetUser->id,
                        'session_id' => $sessionId,
                        'error' => $e->getMessage()
                    ]);
                }
            }
            
            return redirect()->back()->with('success', 'User has been logged out successfully and their session has been terminated');
        }
        
        abort(403, 'Unauthorized');
    }
    
    /**
     * Show form to update user password.
     */
    public function showPasswordForm($id)
    {
        $currentUser = Auth::user();
        $targetUser = User::findOrFail($id);
        
        // Check permissions
        if ($currentUser->isSuperAdmin() || 
            ($currentUser->isAdmin() && $targetUser->created_by == $currentUser->id) ||
            $currentUser->id == $targetUser->id) {
            
            return view('users.change-password', compact('targetUser'));
        }
        
        abort(403, 'Unauthorized');
    }
    
    /**
     * Update user password and invalidate their session.
     */
    public function updatePassword(Request $request, $id)
    {
        $currentUser = Auth::user();
        $targetUser = User::findOrFail($id);
        
        // Check permissions
        if ($currentUser->isSuperAdmin() || 
            ($currentUser->isAdmin() && $targetUser->created_by == $currentUser->id) ||
            $currentUser->id == $targetUser->id) {
            
            $validated = $request->validate([
                'password' => 'required|min:8|confirmed',
            ], [
                'password.min' => 'The password must be at least 8 characters long.',
                'password.confirmed' => 'The password confirmation does not match.'
            ]);
            
            // Store the session ID before clearing it
            $sessionId = $targetUser->session_id;
            
            $targetUser->password = Hash::make($validated['password']);
            
            // If the user was logged in, log them out when password is changed
            if ($targetUser->is_logged_in) {
                $targetUser->is_logged_in = false;
                $targetUser->session_id = null;
                
                // Invalidate their session by deleting it from sessions table
                if ($sessionId) {
                    try {
                        // Delete the user's session from the sessions table
                        DB::table('sessions')->where('id', $sessionId)->delete();
                        
                        // Also delete any sessions for this user (in case of multiple sessions)
                        DB::table('sessions')->where('user_id', $targetUser->id)->delete();
                        
                        \Log::info('Session invalidated after password change', [
                            'user_id' => $targetUser->id,
                            'user_name' => $targetUser->name,
                            'session_id' => $sessionId,
                            'changed_by' => $currentUser->name
                        ]);
                    } catch (\Exception $e) {
                        \Log::error('Failed to invalidate session after password change', [
                            'user_id' => $targetUser->id,
                            'session_id' => $sessionId,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
            }
            
            $targetUser->save();
            
            return redirect()->route('users.management')->with('success', 'User password updated successfully. User has been logged out and their session terminated.');
        }
        
        abort(403, 'Unauthorized');
    }
    
    /**
     * Show form to reassign users from one admin to another.
     * Only accessible by superadmin.
     */
    public function showReassignForm($id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $sourceAdmin = User::findOrFail($id);
        
        if ($sourceAdmin->role !== 'admin') {
            return redirect()->route('users.sessions')->with('error', 'Only admin users can be reassigned');
        }
        
        $targetAdmins = User::where('role', 'admin')
                            ->where('id', '!=', $sourceAdmin->id)
                            ->get();
        
        $usersToReassign = User::where('created_by', $sourceAdmin->id)->get();
        
        return view('users.reassign', compact('sourceAdmin', 'targetAdmins', 'usersToReassign'));
    }
    
    /**
     * Reassign users from one admin to another.
     * Only accessible by superadmin.
     */
    public function reassignUsers(Request $request, $id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $validated = $request->validate([
            'target_admin_id' => 'required|exists:users,id',
        ]);
        
        $sourceAdmin = User::findOrFail($id);
        $targetAdmin = User::findOrFail($validated['target_admin_id']);
        
        if ($sourceAdmin->role !== 'admin' || $targetAdmin->role !== 'admin') {
            return redirect()->route('users.sessions')->with('error', 'Both source and target must be admin users');
        }
        
        // Count users before reassignment
        $userCount = User::where('created_by', $sourceAdmin->id)->count();
        
        if ($userCount === 0) {
            return redirect()->route('users.sessions')->with('info', 'No users to reassign from this admin');
        }
        
        // Reassign all users from source admin to target admin
        User::where('created_by', $sourceAdmin->id)
            ->update(['created_by' => $targetAdmin->id]);
        
        return redirect()->route('users.sessions')
            ->with('success', $userCount . ' user(s) have been reassigned successfully from ' . $sourceAdmin->name . ' to ' . $targetAdmin->name);
    }
    
    /**
     * Promote a user to admin role.
     * Only accessible by superadmin.
     */
    public function promoteToAdmin($id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $targetUser = User::findOrFail($id);
        
        if ($targetUser->role === 'admin') {
            return redirect()->back()->with('error', 'User is already an admin');
        }
        
        if ($targetUser->role === 'superadmin') {
            return redirect()->back()->with('error', 'Cannot modify superadmin role');
        }
        
        $targetUser->role = 'admin';
        $targetUser->save();
        
        return redirect()->back()->with('success', $targetUser->name . ' has been promoted to admin successfully');
    }
    
    /**
     * Demote an admin to user role.
     * Only accessible by superadmin.
     */
    public function demoteToUser($id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $targetUser = User::findOrFail($id);
        
        if ($targetUser->role === 'user') {
            return redirect()->back()->with('error', 'User is already a regular user');
        }
        
        if ($targetUser->role === 'superadmin') {
            return redirect()->back()->with('error', 'Cannot modify superadmin role');
        }
        
        // Before demoting, reassign all users created by this admin to the superadmin
        $usersToReassign = User::where('created_by', $targetUser->id)->count();
        if ($usersToReassign > 0) {
            User::where('created_by', $targetUser->id)
                ->update(['created_by' => $currentUser->id]);
        }
        
        $targetUser->role = 'user';
        $targetUser->save();
        
        $message = $targetUser->name . ' has been demoted to regular user successfully';
        if ($usersToReassign > 0) {
            $message .= '. ' . $usersToReassign . ' user(s) have been reassigned to you.';
        }
        
        return redirect()->back()->with('success', $message);
    }
    
    /**
     * Delete an admin and reassign their users.
     * Only accessible by superadmin.
     */
    public function deleteAdmin($id)
    {
        $currentUser = Auth::user();
        
        if (!$currentUser->isSuperAdmin()) {
            abort(403, 'Unauthorized');
        }
        
        $targetAdmin = User::findOrFail($id);
        
        if ($targetAdmin->role !== 'admin') {
            return redirect()->back()->with('error', 'Only admin users can be deleted');
        }
        
        if ($targetAdmin->role === 'superadmin') {
            return redirect()->back()->with('error', 'Cannot delete superadmin');
        }
        
        // Before deleting, reassign all users created by this admin to the superadmin
        $usersToReassign = User::where('created_by', $targetAdmin->id)->count();
        if ($usersToReassign > 0) {
            User::where('created_by', $targetAdmin->id)
                ->update(['created_by' => $currentUser->id]);
        }
        
        $adminName = $targetAdmin->name;
        $targetAdmin->delete();
        
        $message = $adminName . ' has been deleted successfully';
        if ($usersToReassign > 0) {
            $message .= '. ' . $usersToReassign . ' user(s) have been reassigned to you.';
        }
        
        return redirect()->back()->with('success', $message);
    }
}