<?php

namespace App\Policies;

use App\Models\User;
use App\Models\knowledge_areas;
use Illuminate\Auth\Access\Response;

class KnowledgeAreasPolicy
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
    public function view(User $user, knowledge_areas $knowledgeAreas): bool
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
    public function update(User $user, knowledge_areas $knowledgeAreas): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, knowledge_areas $knowledgeAreas): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, knowledge_areas $knowledgeAreas): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, knowledge_areas $knowledgeAreas): bool
    {
        return false;
    }
}
