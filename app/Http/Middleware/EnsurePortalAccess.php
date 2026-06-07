<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortalAccess
{
    public function handle(Request $request, Closure $next, string $portal): Response
    {
        $user = $request->user();

        abort_unless($user, Response::HTTP_UNAUTHORIZED, 'Unauthenticated.');
        abort_unless($user->isActive(), Response::HTTP_FORBIDDEN, 'This account has been disabled.');

        if (in_array($portal, ['admin']) && $user->canAccessAdminPortal()) {
            return $next($request);
        }

        if ($portal === 'service_provider' && ($user->canAccessAdminPortal() || $user->isServiceProviderUser())) {
            return $next($request);
        }

        if ($portal === 'broker' && ($user->canAccessAdminPortal() || $user->isBrokerUser())) {
            return $next($request);
        }

        if ($portal === 'client' && ($user->canAccessAdminPortal() || $user->isClientUser())) {
            return $next($request);
        }

        abort(Response::HTTP_FORBIDDEN, 'You do not have access to this portal.');
    }
}
