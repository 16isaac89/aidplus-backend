<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\PortalPasswordRequest;
use App\Http\Requests\Api\Auth\PortalProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\PortalAuthService;
use Illuminate\Http\JsonResponse;

trait InteractsWithPortalAuth
{
    abstract protected function portal(): string;

    public function login(LoginRequest $request, PortalAuthService $authService): JsonResponse
    {
        [$user, $token] = $authService->login($request->validated(), $this->portal());

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user->load('roles')),
        ], 'Login successful.');
    }

    public function logout(PortalAuthService $authService): JsonResponse
    {
        $authService->logout(request()->user(), request()->user()?->token()?->id);

        return $this->success(null, 'Logged out successfully.');
    }

    public function refresh(PortalAuthService $authService): JsonResponse
    {
        $token = $authService->refresh(request()->user(), request()->user()?->token()?->id);

        return $this->success([
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Token refreshed successfully.');
    }

    public function me(): JsonResponse
    {
        return $this->success(new UserResource(request()->user()->load('roles')), 'Authenticated user.');
    }

    public function updateProfile(PortalProfileRequest $request): JsonResponse
    {
        $user = $request->user();
        $user->update($request->validated());

        return $this->success(new UserResource($user->fresh('roles')), 'Profile updated successfully.');
    }

    public function updatePassword(PortalPasswordRequest $request): JsonResponse
    {
        $request->user()->update(['password' => $request->validated()['password']]);

        return $this->success(null, 'Password updated successfully.');
    }
}
