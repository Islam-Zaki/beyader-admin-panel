<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\ReferingPlan;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReferingPlanPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:ReferingPlan');
    }

    public function view(AuthUser $authUser, ReferingPlan $referingPlan): bool
    {
        return $authUser->can('View:ReferingPlan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:ReferingPlan');
    }

    public function update(AuthUser $authUser, ReferingPlan $referingPlan): bool
    {
        return $authUser->can('Update:ReferingPlan');
    }

    public function delete(AuthUser $authUser, ReferingPlan $referingPlan): bool
    {
        return $authUser->can('Delete:ReferingPlan');
    }

}