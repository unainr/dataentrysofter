<?php

namespace App\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletService
{
    /**
     * Get wallet statistics for admin dashboard
     */
    public function getWalletStatistics(): array
    {
        return [
            'total_wallets' => Wallet::count(),
            'active_wallets' => Wallet::where('is_active', true)->count(),
            'total_assigned' => Wallet::where('is_active', true)->sum('assigned_amount'),
            'total_spent' => Wallet::where('is_active', true)->sum('spent_amount'),
            'total_remaining' => Wallet::where('is_active', true)->sum('remaining_amount'),
        ];
    }

    /**
     * Get wallet statistics for specific admin (only their users)
     */
    public function getWalletStatisticsForAdmin(int $adminId): array
    {
        $query = Wallet::whereHas('user', function($q) use ($adminId) {
            $q->where('created_by', $adminId);
        });

        return [
            'total_wallets' => (clone $query)->count(),
            'active_wallets' => (clone $query)->where('is_active', true)->count(),
            'total_assigned' => (clone $query)->where('is_active', true)->sum('assigned_amount'),
            'total_spent' => (clone $query)->where('is_active', true)->sum('spent_amount'),
            'total_remaining' => (clone $query)->where('is_active', true)->sum('remaining_amount'),
        ];
    }

    /**
     * Get transaction history for user
     */
    public function getTransactionHistory(User $user, int $limit = 20): array
    {
        $wallet = $user->wallet;
        
        $transactions = collect();
        if ($wallet) {
            $transactions = $wallet->transactions()
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        }

        return [
            'wallet' => $wallet,
            'transactions' => $transactions,
            'user' => $user
        ];
    }

    /**
     * Process a refund for a transaction
     */
    public function refundTransaction(Transaction $transaction): array
    {
        if ($transaction->status !== 'success' || $transaction->type !== 'debit') {
            return [
                'success' => false,
                'error' => 'Transaction cannot be refunded'
            ];
        }

        try {
            DB::beginTransaction();

            $wallet = $transaction->wallet;
            
            // Add amount back to wallet
            $wallet->addAmount($transaction->amount);

            // Create refund transaction
            $refundTransaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $transaction->user_id,
                'transaction_id' => 'REF-' . time() . '-' . rand(1000, 9999),
                'amount' => $transaction->amount,
                'type' => 'credit',
                'description' => 'Refund for: ' . $transaction->description,
                'status' => 'success',
                'reference_number' => $transaction->transaction_id,
            ]);

            // Update original transaction status
            $transaction->update(['status' => 'refunded']);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Transaction refunded successfully',
                'refund_transaction' => $refundTransaction,
                'wallet_balance' => $wallet->fresh()->remaining_amount
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Refund processing error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Failed to process refund: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create a new wallet for user
     */
    public function createWallet(User $user, float $amount, User $assignedBy): Wallet
    {
        // Deactivate any existing wallets
        Wallet::where('user_id', $user->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return Wallet::create([
            'user_id' => $user->id,
            'assigned_amount' => $amount,
            'spent_amount' => 0,
            'remaining_amount' => $amount,
            'is_active' => true,
            'assigned_by' => $assignedBy->id,
            'assigned_at' => now()
        ]);
    }

    /**
     * Update wallet amount
     */
    public function updateWalletAmount(Wallet $wallet, float $newAmount): bool
    {
        $difference = $newAmount - $wallet->assigned_amount;
        
        $wallet->update([
            'assigned_amount' => $newAmount,
            'remaining_amount' => $wallet->remaining_amount + $difference
        ]);

        return true;
    }

    /**
     * Process payment transaction
     */
    public function processPayment(User $user, float $amount, string $description = ''): array
    {
        $wallet = $user->wallet;

        if (!$wallet || !$wallet->is_active) {
            return [
                'success' => false,
                'error' => 'No active wallet found'
            ];
        }

        if (!$wallet->hasSufficientBalance($amount)) {
            return [
                'success' => false,
                'error' => 'Insufficient wallet balance'
            ];
        }

        try {
            DB::beginTransaction();

            // Create transaction
            $transaction = Transaction::create([
                'wallet_id' => $wallet->id,
                'user_id' => $user->id,
                'transaction_id' => 'TXN-' . time() . '-' . rand(1000, 9999),
                'amount' => $amount,
                'type' => 'debit',
                'description' => $description ?: 'Payment transaction',
                'status' => 'success',
            ]);

            // Deduct from wallet
            $wallet->deductAmount($amount);

            DB::commit();

            return [
                'success' => true,
                'transaction' => $transaction,
                'remaining_balance' => $wallet->fresh()->remaining_amount
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment processing error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => 'Payment processing failed: ' . $e->getMessage()
            ];
        }
    }
}