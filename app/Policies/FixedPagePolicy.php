<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\FixedPage;
use Illuminate\Auth\Access\HandlesAuthorization;

class FixedPagePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:FixedPage');
    }

    public function view(AuthUser $authUser, FixedPage $fixedPage): bool
    {
        return $authUser->can('View:FixedPage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:FixedPage');
    }

    public function update(AuthUser $authUser, FixedPage $fixedPage): bool
    {
        return $authUser->can('Update:FixedPage');
    }

    public function delete(AuthUser $authUser, FixedPage $fixedPage): bool
    {
        return $authUser->can('Delete:FixedPage');
    }

}