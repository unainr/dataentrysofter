<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entry;
use App\Models\Company;

class SummaryController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $query = Entry::with(['company', 'creator']);

        if ($user->isSuperAdmin()) {
            $entries = $query->get();
        } elseif ($user->isAdmin()) {
            $userIds = $user->createdUsers()->pluck('id')->push($user->id);
            $entries = $query->whereIn('created_by', $userIds)->get();
        } else {
            $entries = $query->where('created_by', $user->id)->get();
        }

        $totalEntries = $entries->count();
        $totalAmount = $entries->sum('amount');
        $totalRiderAmount = $entries->sum('rider_amount');
        $totalCompanies = $user->isSuperAdmin() ? Company::count() : null;

        return view('summary.index', compact(
            'entries',
            'totalEntries',
            'totalAmount',
            'totalRiderAmount',
            'totalCompanies',
            'user'
        ));
    }
}
