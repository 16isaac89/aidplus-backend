<?php

namespace App\Policies;

use App\Models\ServiceProvider;
use App\Models\User;

class ServiceProviderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdminPortal() || $user->isServiceProviderUser();
    }

    public function view(User $user, ServiceProvider $serviceProvider): bool
    {
        return $user->canAccessAdminPortal() || $user->service_provider_id === $serviceProvider->id;
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPortal();
    }

    public function update(User $user, ServiceProvider $serviceProvider): bool
    {
        return $user->canAccessAdminPortal() || $user->service_provider_id === $serviceProvider->id;
    }

    public function delete(User $user, ServiceProvider $serviceProvider): bool
    {
        return $user->canAccessAdminPortal();
    }
}
