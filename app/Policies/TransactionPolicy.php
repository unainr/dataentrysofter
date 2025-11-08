<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Transaction;
use Illuminate\Auth\Access\HandlesAuthorization;

class TransactionPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any transactions.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine whether the user can view the transaction.
     */
    public function view(User $user, Transaction $transaction): bool
    {
        // Super admin and admin can view all transactions
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }

        // Users can only view their own transactions
        return $user->id === $transaction->user_id;
    }

    /**
     * Determine whether the user can refund the transaction.
     */
    public function refund(User $user, Transaction $transaction): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }
}