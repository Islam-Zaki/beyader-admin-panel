<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\AcademicOwner;
use Illuminate\Auth\Access\HandlesAuthorization;

class AcademicOwnerPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:AcademicOwner');
    }

    public function view(AuthUser $authUser, AcademicOwner $academicOwner): bool
    {
        return $authUser->can('View:AcademicOwner');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:AcademicOwner');
    }

    public function update(AuthUser $authUser, AcademicOwner $academicOwner): bool
    {
        return $authUser->can('Update:AcademicOwner');
    }

    public function delete(AuthUser $authUser, AcademicOwner $academicOwner): bool
    {
        return $authUser->can('Delete:AcademicOwner');
    }

}