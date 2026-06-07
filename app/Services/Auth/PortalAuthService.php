<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PortalAuthService
{
    public function login(array $credentials, string $portal): array
    {
        if (! Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are incorrect.']]);
        }

        /** @var User $user */
        $user = Auth::user();

        if (! $user->isActive()) {
            Auth::logout();

            throw ValidationException::withMessages(['email' => ['This account has been disabled.']]);
        }

        if (! $this->userMatchesPortal($user, $portal)) {
            Auth::logout();

            throw ValidationException::withMessages(['email' => ['This account does not have access to the selected portal.']]);
        }

        $tokenName = ($credentials['device_name'] ?? $portal).'-'.now()->timestamp;
        $token = $user->createToken($tokenName)->accessToken;

        return [$user, $token];
    }

    public function refresh(User $user, ?string $currentTokenId = null): string
    {
        if ($currentTokenId) {
            $user->tokens()->where('id', $currentTokenId)->delete();
        }

        return $user->createToken('refresh-'.now()->timestamp)->accessToken;
    }

    public function logout(User $user, ?string $currentTokenId = null): void
    {
        if ($currentTokenId) {
            $user->tokens()->where('id', $currentTokenId)->delete();

            return;
        }

        $user->token()?->revoke();
    }

    public function userMatchesPortal(User $user, string $portal): bool
    {
        return match ($portal) {
            'admin' => $user->canAccessAdminPortal(),
            'service_provider' => $user->isServiceProviderUser() || $user->canAccessAdminPortal(),
            'broker' => $user->isBrokerUser() || $user->canAccessAdminPortal(),
            'client' => $user->isClientUser() || $user->canAccessAdminPortal(),
            default => false,
        };
    }
}
