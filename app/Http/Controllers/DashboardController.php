<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entry;
use App\Models\User;
use App\Models\Company;
use Carbon\Carbon;

class DashboardController extends Controller
{
     public function index(Request $request)
    {
        $user = auth()->user();
        
        // Check if viewer has permission to access manual entries
        if ($user->isViewer() && !$user->canViewManualEntries()) {
            return redirect()->route('summary')->with('error', 'You do not have permission to view manual entries. Please contact your administrator to request access.');
        }
        
        $query = Entry::with(['company', 'creator']);
        
        // Apply user-based filtering
        if ($user->isSuperAdmin()) {
            // Super admin sees all entries
        } elseif ($user->isViewer()) {
            // Viewer sees all entries (if they have permission)
        } elseif ($user->isAdmin()) {
            // Admin sees entries created by themselves and their users
            $userIds = $user->createdUsers()->pluck('id')->push($user->id);
            $query->whereIn('created_by', $userIds);
        } else {
            // User sees only their own entries
            $query->where('created_by', $user->id);
        }
        
        // Apply time-based filtering - SAME AS HBL KONNECT (show entries from today including after midnight)
        $showAllEntries = $request->has('show_all') || 
                         $request->has('date_filter') || 
                         $request->filled('dateFilter') ||
                         $request->filled('from_date') || 
                         $request->filled('to_date') ||
                         $request->filled('date_from') ||
                         $request->filled('date_to');
        
        // Apply date filtering - SAME LOGIC AS HBL KONNECT
        if ($request->filled('dateFilter')) {
            // Handle quick date filters
            switch ($request->dateFilter) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today('Asia/Karachi'));
                    break;
                case 'week':
                    $query->where('created_at', '>=', Carbon::now('Asia/Karachi')->subWeek());
                    break;
                case 'month':
                    $query->whereMonth('created_at', Carbon::now('Asia/Karachi')->month)
                          ->whereYear('created_at', Carbon::now('Asia/Karachi')->year);
                    break;
            }
        } elseif ($request->filled('from_date') || $request->filled('to_date')) {
            // Handle custom date range
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }
        } elseif ($request->filled('date_from') || $request->filled('date_to')) {
            // Legacy support for old parameter names
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
        } elseif ($request->has('show_all')) {
            // Show all entries - no date filtering
        } else {
            // DEFAULT: Show entries from today (including after midnight) - SAME AS HBL KONNECT
            $today = Carbon::now('Asia/Karachi')->startOfDay();
            $query->where('created_at', '>=', $today);
        }
        
        $entries = $query->orderBy('created_at', 'desc')->get();
        
        // Get current Pakistan time for display
        $currentTime = Carbon::now('Asia/Karachi');
        $isAfterMidnight = $currentTime->hour >= 0 && $currentTime->hour < 12;
        
        return view('dashboard', compact('entries', 'showAllEntries', 'currentTime', 'isAfterMidnight'));
    }
}
