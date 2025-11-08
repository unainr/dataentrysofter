<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entry;
use App\Models\Company;

class EntryController extends Controller
{
    public function index()
    {
        return redirect('/dashboard');
    }

    public function show(Entry $entry)
    {
        $user = auth()->user();
        
        // Check permissions - users can view their own entries, admins can view entries from their users
        if ($user->isSuperAdmin() || 
            ($user->isAdmin() && in_array($entry->created_by, $user->createdUsers()->pluck('id')->push($user->id)->toArray())) ||
            ($user->isUser() && $entry->created_by == $user->id) ||
            $user->isViewer()) {
            
            $entry->load(['company', 'creator']);
            return view('entries.show', compact('entry'));
        }
        
        abort(403, 'Unauthorized');
    }

    public function create()
    {
        $companies = Company::all();
        return view('entries.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Validate form data (removed rider fields)
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'phone' => 'required|string|max:255',
        ]);

        // Get user entered amount for credit deduction
        $userEnteredAmount = floatval($validated['amount']); // Use user's entered amount as credit cost
        
        // Credit deduction based on user's entered amount for non-admin users
        if ($user && !$user->isAdmin() && !$user->isSuperAdmin()) {
            $wallet = $user->wallet;
            
            \Log::info('Manual Entry - Credit deduction attempt', [
                'user_id' => $user->id,
                'user_entered_amount' => $userEnteredAmount,
                'wallet_exists' => $wallet ? 'yes' : 'no',
                'wallet_active' => $wallet ? ($wallet->is_active ? 'yes' : 'no') : 'n/a',
                'wallet_balance' => $wallet ? $wallet->remaining_amount : 'n/a'
            ]);
            
            // Check if user has active wallet
            if (!$wallet || !$wallet->is_active) {
                return redirect()->route('deposit-request.create')
                    ->with('error', 'No active wallet found. Please contact administrator to assign credits.');
            }
            
            // Check if user has sufficient balance for the entered amount
            if (!$wallet->hasSufficientBalance($userEnteredAmount)) {
                return redirect()->route('deposit-request.create')
                    ->with('error', 'Insufficient credits to submit entry. Available: PKR ' . number_format($wallet->remaining_amount, 2) . ', Required: PKR ' . number_format($userEnteredAmount, 2));
            }
            
            // Deduct credits equal to user's entered amount
            if ($wallet->deductAmount($userEnteredAmount)) {
                // Create transaction record
                \App\Models\Transaction::create([
                    'wallet_id' => $wallet->id,
                    'user_id' => $user->id,
                    'transaction_id' => 'TXN-' . time() . '-' . rand(1000, 9999),
                    'amount' => $userEnteredAmount,
                    'type' => 'debit',
                    'description' => 'Manual Entry Submission - Amount: PKR ' . number_format($userEnteredAmount, 2),
                    'status' => 'success',
                ]);
                
                \Log::info('Manual Entry - Credits deducted successfully', [
                    'user_id' => $user->id,
                    'user_entered_amount' => $userEnteredAmount,
                    'credits_deducted' => $userEnteredAmount,
                    'remaining_balance' => $wallet->fresh()->remaining_amount
                ]);
            } else {
                \Log::error('Manual Entry - Failed to deduct credits', [
                    'user_id' => $user->id,
                    'user_entered_amount' => $userEnteredAmount,
                    'wallet_balance' => $wallet->remaining_amount,
                    'wallet_active' => $wallet->is_active
                ]);
                return redirect()->route('deposit-request.create')
                    ->with('error', 'Failed to deduct credits. Please try again.');
            }
        }

        $validated['created_by'] = auth()->id();

        Entry::create($validated);

        return redirect('/dashboard')->with('success', 'Entry created successfully! Amount: PKR ' . number_format($validated['amount'], 2) . ' (Credits deducted: PKR ' . number_format($userEnteredAmount, 2) . ')');
    }

    public function destroy(Entry $entry)
    {
        $user = auth()->user();
        
        // Check permissions
        if ($user->isSuperAdmin() || 
            ($user->isAdmin() && in_array($entry->created_by, $user->createdUsers()->pluck('id')->push($user->id)->toArray())) ||
            ($user->isUser() && $entry->created_by == $user->id)) {
            
            $entry->delete();
            return redirect('/dashboard')->with('success', 'Entry deleted successfully');
        }
        
        abort(403, 'Unauthorized');
    }
}