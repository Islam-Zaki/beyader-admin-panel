<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\SubscriptionsPlan;
use Illuminate\Auth\Access\HandlesAuthorization;

class SubscriptionsPlanPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:SubscriptionsPlan');
    }

    public function view(AuthUser $authUser, SubscriptionsPlan $subscriptionsPlan): bool
    {
        return $authUser->can('View:SubscriptionsPlan');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:SubscriptionsPlan');
    }

    public function update(AuthUser $authUser, SubscriptionsPlan $subscriptionsPlan): bool
    {
        return $authUser->can('Update:SubscriptionsPlan');
    }

    public function delete(AuthUser $authUser, SubscriptionsPlan $subscriptionsPlan): bool
    {
        return $authUser->can('Delete:SubscriptionsPlan');
    }

}