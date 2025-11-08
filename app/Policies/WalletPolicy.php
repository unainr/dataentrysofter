<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Access\HandlesAuthorization;

class WalletPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any wallets.
     */
    public function viewAny(User $user): bool
    {
        // Super admin and admin can always view all wallets
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }
        
        // Viewers with wallet_management permission can also view all wallets
        if ($user->isViewer() && $user->canViewWalletManagement()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can view the wallet.
     */
    public function view(User $user, Wallet $wallet): bool
    {
        // Super admin can view all wallets
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Regular admin can only view wallets of users they created
        if ($user->isAdmin()) {
            return $wallet->user->created_by === $user->id;
        }

        // Users can only view their own wallet
        return $user->id === $wallet->user_id;
    }

    /**
     * Determine whether the user can create wallets.
     */
    public function create(User $user): bool
    {
        // Super admin and admin can always create wallets
        if ($user->isSuperAdmin() || $user->isAdmin()) {
            return true;
        }
        
        // Viewers with wallet_management permission can also create wallets
        if ($user->isViewer() && $user->canViewWalletManagement()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can update the wallet.
     */
    public function update(User $user, Wallet $wallet): bool
    {
        // Super admin can update all wallets
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Regular admin can only update wallets of users they created
        if ($user->isAdmin()) {
            return $wallet->user->created_by === $user->id;
        }
        
        // Viewers with wallet_management permission can also update wallets
        if ($user->isViewer() && $user->canViewWalletManagement()) {
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the wallet.
     */
    public function delete(User $user, Wallet $wallet): bool
    {
        // Super admin can delete all wallets
        if ($user->isSuperAdmin()) {
            return true;
        }

        // Regular admin can only delete wallets of users they created
        if ($user->isAdmin()) {
            return $wallet->user->created_by === $user->id;
        }
        
        // Viewers with wallet_management permission can also delete wallets
        if ($user->isViewer() && $user->canViewWalletManagement()) {
            return true;
        }
        
        return false;
    }
}