<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpensePolicy
{
    use HandlesAuthorization;

    /**
     * Grant all permissions to Admins.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return null; // Let other methods decide for non-admins
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Expense $expense): bool
    {
        return $user->id === $expense->user_id
            || ($user->hasRole('Manager') && $user->department_id === $expense->department_id);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * A user may delete their own expense. Managers may delete
     * expenses within their own department. Admins are handled
     * by the 'before' method.
     */
    public function delete(User $user, Expense $expense): bool
    {
        return $user->id === $expense->user_id
            || ($user->hasRole('Manager') && $user->department_id === $expense->department_id);
    }
}