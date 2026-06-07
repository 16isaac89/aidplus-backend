<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, User $model): bool
    {
        return User::visibleTo($user)->whereKey($model->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPortal() || $user->isServiceProviderUser() || $user->isBrokerUser();
    }

    public function update(User $user, User $model): bool
    {
        return $user->canAccessAdminPortal()
            || ($user->isServiceProviderUser() && $model->service_provider_id === $user->service_provider_id)
            || ($user->isBrokerUser() && $model->broker_id === $user->broker_id)
            || $user->id === $model->id;
    }

    public function delete(User $user, User $model): bool
    {
        return $user->id !== $model->id && $this->update($user, $model);
    }
}
