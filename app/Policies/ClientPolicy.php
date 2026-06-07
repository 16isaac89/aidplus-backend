<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdminPortal() || in_array($user->user_type, ['service_provider', 'broker', 'client'], true);
    }

    public function view(User $user, Client $client): bool
    {
        return Client::visibleTo($user)->whereKey($client->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPortal() || $user->isBrokerUser();
    }

    public function update(User $user, Client $client): bool
    {
        return $user->canAccessAdminPortal() || ($user->isBrokerUser() && $client->broker_id === $user->broker_id) || ($user->isClientUser() && $client->id === $user->client_id);
    }

    public function delete(User $user, Client $client): bool
    {
        return $user->canAccessAdminPortal() || ($user->isBrokerUser() && $client->broker_id === $user->broker_id);
    }
}
