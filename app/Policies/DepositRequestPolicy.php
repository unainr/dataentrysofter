<?php

namespace App\Policies;

use App\Models\DepositRequest;
use App\Models\User;

class DepositRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DepositRequest $depositRequest): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin() || $user->id === $depositRequest->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isUser();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DepositRequest $depositRequest): bool
    {
        return ($user->isAdmin() || $user->isSuperAdmin()) && $depositRequest->isPending();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DepositRequest $depositRequest): bool
    {
        return $user->isSuperAdmin();
    }
}