<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AcademicLevel;
use Illuminate\Auth\Access\HandlesAuthorization;

class AcademicLevelPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AcademicLevel');
    }

    public function view(AuthUser $authUser, AcademicLevel $academicLevel): bool
    {
        return $authUser->can('View:AcademicLevel');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AcademicLevel');
    }

    public function update(AuthUser $authUser, AcademicLevel $academicLevel): bool
    {
        return $authUser->can('Update:AcademicLevel');
    }

    public function delete(AuthUser $authUser, AcademicLevel $academicLevel): bool
    {
        return $authUser->can('Delete:AcademicLevel');
    }

}