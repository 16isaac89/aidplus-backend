<?php

namespace App\Policies;

use App\Models\Broker;
use App\Models\User;

class BrokerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdminPortal() || $user->isBrokerUser() || $user->isClientUser();
    }

    public function view(User $user, Broker $broker): bool
    {
        return $user->canAccessAdminPortal()
            || $user->broker_id === $broker->id
            || $broker->clients()->whereKey($user->client_id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPortal();
    }

    public function update(User $user, Broker $broker): bool
    {
        return $user->canAccessAdminPortal() || $user->broker_id === $broker->id;
    }

    public function delete(User $user, Broker $broker): bool
    {
        return $user->canAccessAdminPortal();
    }
}
