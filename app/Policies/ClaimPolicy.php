<?php

namespace App\Policies;

use App\Models\Claim;
use App\Models\User;

class ClaimPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAccessAdminPortal() || in_array($user->user_type, ['service_provider', 'broker', 'client'], true);
    }

    public function view(User $user, Claim $claim): bool
    {
        return Claim::visibleTo($user)->whereKey($claim->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->canAccessAdminPortal() || $user->isServiceProviderUser();
    }

    public function update(User $user, Claim $claim): bool
    {
        return $this->view($user, $claim) && in_array($claim->status, ['draft', 'rejected'], true);
    }

    public function submit(User $user, Claim $claim): bool
    {
        return ($user->canAccessAdminPortal() || $user->isServiceProviderUser()) && $this->view($user, $claim);
    }

    public function review(User $user, Claim $claim): bool
    {
        return $user->canAccessAdminPortal() && $this->view($user, $claim);
    }

    public function approve(User $user, Claim $claim): bool
    {
        return $user->canAccessAdminPortal() && $this->view($user, $claim);
    }

    public function reject(User $user, Claim $claim): bool
    {
        return $user->canAccessAdminPortal() && $this->view($user, $claim);
    }

    public function markPaid(User $user, Claim $claim): bool
    {
        return $user->canAccessAdminPortal() && $this->view($user, $claim);
    }

    public function delete(User $user, Claim $claim): bool
    {
        return ($user->canAccessAdminPortal() || $user->isServiceProviderUser()) && $this->update($user, $claim);
    }
}
