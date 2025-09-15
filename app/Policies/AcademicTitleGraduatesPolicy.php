<?php

namespace App\Policies;

use App\Models\User;
use App\Models\academic_title_graduates;
use Illuminate\Auth\Access\Response;

class AcademicTitleGraduatesPolicy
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
    public function view(User $user, academic_title_graduates $academicTitleGraduates): bool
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
    public function update(User $user, academic_title_graduates $academicTitleGraduates): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, academic_title_graduates $academicTitleGraduates): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, academic_title_graduates $academicTitleGraduates): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, academic_title_graduates $academicTitleGraduates): bool
    {
        return false;
    }
}
