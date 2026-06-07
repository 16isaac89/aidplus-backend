<?php

namespace App\Policies;

use App\Models\ClaimAttachment;
use App\Models\User;

class ClaimAttachmentPolicy
{
    public function view(User $user, ClaimAttachment $attachment): bool
    {
        return $attachment->claim && $user->can('view', $attachment->claim);
    }

    public function create(User $user, ClaimAttachment $attachment): bool
    {
        return $attachment->claim && ($user->canAccessAdminPortal() || $user->isServiceProviderUser()) && $user->can('update', $attachment->claim);
    }

    public function delete(User $user, ClaimAttachment $attachment): bool
    {
        return $attachment->claim && ($user->canAccessAdminPortal() || $user->isServiceProviderUser()) && $user->can('update', $attachment->claim);
    }
}
