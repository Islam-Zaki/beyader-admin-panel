<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Academic;
use Illuminate\Auth\Access\HandlesAuthorization;

class AcademicPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Academic');
    }

    public function view(AuthUser $authUser, Academic $academic): bool
    {
        return $authUser->can('View:Academic');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Academic');
    }

    public function update(AuthUser $authUser, Academic $academic): bool
    {
        return $authUser->can('Update:Academic');
    }

    public function delete(AuthUser $authUser, Academic $academic): bool
    {
        return $authUser->can('Delete:Academic');
    }

}