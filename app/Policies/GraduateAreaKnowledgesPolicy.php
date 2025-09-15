<?php

namespace App\Policies;

use App\Models\User;
use App\Models\graduate_area_knowledges;
use Illuminate\Auth\Access\Response;

class GraduateAreaKnowledgesPolicy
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
    public function view(User $user, graduate_area_knowledges $graduateAreaKnowledges): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, graduate_area_knowledges $graduateAreaKnowledges): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, graduate_area_knowledges $graduateAreaKnowledges): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, graduate_area_knowledges $graduateAreaKnowledges): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, graduate_area_knowledges $graduateAreaKnowledges): bool
    {
        return false;
    }
}
