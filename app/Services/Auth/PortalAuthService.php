<?php

namespace App\Services\Auth;

use App\Exceptions\ApiAuthenticationNotConfiguredException;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Throwable;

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
        $token = $this->issueAccessToken($user, $tokenName, $portal);

        return [$user, $token];
    }

    public function refresh(User $user, ?string $currentTokenId = null): string
    {
        if ($currentTokenId) {
            $user->tokens()->where('id', $currentTokenId)->delete();
        }

        return $this->issueAccessToken($user, 'refresh-'.now()->timestamp, 'refresh');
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

    protected function issueAccessToken(User $user, string $tokenName, string $portal): string
    {
        $this->ensurePassportIsConfigured();

        try {
            return $user->createToken($tokenName)->accessToken;
        } catch (Throwable $exception) {
            Log::error('Aidplus API token issuance failed.', [
                'portal' => $portal,
                'user_id' => $user->id,
                'user_uuid' => $user->uuid,
                'email' => $user->email,
                'exception' => $exception::class,
                'message' => $exception->getMessage(),
            ]);

            if ($this->isPassportConfigurationException($exception)) {
                throw ApiAuthenticationNotConfiguredException::passportClientsMissing($exception);
            }

            throw $exception;
        }
    }

    protected function ensurePassportIsConfigured(): void
    {
        if (! Schema::hasTable('oauth_clients') || ! Schema::hasTable('oauth_personal_access_clients')) {
            throw ApiAuthenticationNotConfiguredException::passportClientsMissing();
        }

        $hasOauthClient = DB::table('oauth_clients')->exists();
        $hasPersonalAccessClient = DB::table('oauth_personal_access_clients')->exists();

        if (! $hasOauthClient || ! $hasPersonalAccessClient) {
            throw ApiAuthenticationNotConfiguredException::passportClientsMissing();
        }
    }

    protected function isPassportConfigurationException(Throwable $exception): bool
    {
        $message = strtolower($exception->getMessage());

        return str_contains($message, 'client authentication failed')
            || str_contains($message, 'personal access client')
            || str_contains($message, 'oauth_personal_access_clients');
    }
}
