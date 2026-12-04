<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\ScaleModel;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ScaleModelPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ScaleModel $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('createModel');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ScaleModel $model): bool
    {
        if ($user->can('updateModel')) {
            return true;
        }


        return $user->can('updateOwnModel')
            && $model->author?->email === $user->email;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ScaleModel $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ScaleModel $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ScaleModel $model): bool
    {
        return false;
    }
}
