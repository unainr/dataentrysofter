<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
     public function index()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            $users = User::with('creator')->get();
        } elseif ($user->isAdmin()) {
            $users = $user->createdUsers()->with('creator')->get();
        } elseif ($user->isViewer() && $user->canViewUserManagement()) {
            $users = User::with('creator')->get();
        } elseif ($user->isViewer()) {
            return redirect()->route('summary')->with('error', 'You do not have permission to view user management. Please contact your administrator to request access.');
        } else {
            abort(403, 'Unauthorized');
        }

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $user = auth()->user();
        if (!($user->isSuperAdmin() || $user->isAdmin())) {
            abort(403, 'Unauthorized');
        }
        
        return view('users.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (!($user->isSuperAdmin() || $user->isAdmin())) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,user,viewer',
            'time_restriction_enabled' => 'boolean',
            'login_start_time' => 'nullable|date_format:H:i|required_if:time_restriction_enabled,1',
            'login_end_time' => 'nullable|date_format:H:i|required_if:time_restriction_enabled,1',
            'timezone' => 'nullable|string|in:Asia/Karachi,UTC',
        ]);

        if ($user->isAdmin() && ($validated['role'] === 'admin' || $validated['role'] === 'viewer')) {
            return back()->withErrors(['role' => 'Admins cannot create other admins or viewer admins']);
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'created_by' => $user->id,
            'time_restriction_enabled' => $validated['time_restriction_enabled'] ?? false,
            'login_start_time' => $validated['login_start_time'] ?? null,
            'login_end_time' => $validated['login_end_time'] ?? null,
            'timezone' => $validated['timezone'] ?? 'Asia/Karachi',
        ]);

        return redirect('/users')->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        $currentUser = auth()->user();
        
        // Check permissions
        if (!($currentUser->isSuperAdmin() || 
              ($currentUser->isAdmin() && $user->created_by == $currentUser->id))) {
            abort(403, 'Unauthorized');
        }
        
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();
        
        // Check permissions
        if (!($currentUser->isSuperAdmin() || 
              ($currentUser->isAdmin() && $user->created_by == $currentUser->id))) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed',
            'role' => 'required|in:admin,user,viewer',
            'time_restriction_enabled' => 'boolean',
            'login_start_time' => 'nullable|date_format:H:i|required_if:time_restriction_enabled,1',
            'login_end_time' => 'nullable|date_format:H:i|required_if:time_restriction_enabled,1',
            'timezone' => 'nullable|string|in:Asia/Karachi,UTC',
        ]);

        // Admin cannot change role to admin or viewer
        if ($currentUser->isAdmin() && ($validated['role'] === 'admin' || $validated['role'] === 'viewer')) {
            return back()->withErrors(['role' => 'Admins cannot change user role to admin or viewer']);
        }

        // Prepare update data
        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'time_restriction_enabled' => $validated['time_restriction_enabled'] ?? false,
            'login_start_time' => $validated['login_start_time'] ?? null,
            'login_end_time' => $validated['login_end_time'] ?? null,
            'timezone' => $validated['timezone'] ?? 'Asia/Karachi',
        ];

        // Only update password if provided
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect('/users')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        $currentUser = auth()->user();
        
        // Check permissions
        if ($currentUser->isSuperAdmin() || 
            ($currentUser->isAdmin() && $user->created_by == $currentUser->id)) {
            
            $user->delete();
            return redirect('/users')->with('success', 'User deleted successfully');
        }
        
        abort(403, 'Unauthorized');
    }

    /**
     * Update viewer permissions for a user
     */
    public function updateViewerPermissions(Request $request, User $user)
    {
        $currentUser = auth()->user();
        
        // Only superadmin and admin can update viewer permissions
        if (!$currentUser->isSuperAdmin() && !$currentUser->isAdmin()) {
            abort(403, 'Unauthorized to update viewer permissions.');
        }
        
        // Admin can only update permissions for users they created
        if ($currentUser->isAdmin() && $user->created_by !== $currentUser->id) {
            abort(403, 'You can only update permissions for users you created.');
        }
        
        // Only update permissions for viewer users
        if (!$user->isViewer()) {
            return redirect()->back()->with('error', 'Permissions can only be updated for viewer users.');
        }
        
        $request->validate([
            'viewer_permissions' => 'nullable|array',
            'viewer_permissions.*' => 'string|in:' . implode(',', array_keys(User::getAvailableViewerPermissions()))
        ]);
        
        $user->update([
            'viewer_permissions' => $request->viewer_permissions ?? []
        ]);
        
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Viewer permissions updated successfully.'
            ]);
        }
        
        return redirect()->back()->with('success', 'Viewer permissions updated successfully.');
    }
}
