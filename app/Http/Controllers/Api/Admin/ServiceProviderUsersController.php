<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Users\StorePortalUserRequest;
use App\Http\Requests\Api\Users\UpdatePortalUserRequest;
use App\Http\Resources\UserResource;
use App\Models\ServiceProvider;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ServiceProviderUsersController extends ApiController
{
    public function index(ServiceProvider $serviceProvider): JsonResponse
    {
        Gate::authorize('manage_service_provider_users');

        $users = $serviceProvider->users()->with(['roles', 'serviceProvider'])->paginate();

        return $this->paginated($users, UserResource::collection($users), 'Service provider users list.');
    }

    public function store(StorePortalUserRequest $request, ServiceProvider $serviceProvider): JsonResponse
    {
        Gate::authorize('manage_service_provider_users');

        $user = User::create($request->validated() + [
            'service_provider_id' => $serviceProvider->id,
            'broker_id' => null,
            'client_id' => null,
            'user_type' => 'service_provider',
        ]);
        $user->roles()->sync($request->validated('roles', []));

        return $this->success(
            new UserResource($user->load(['roles', 'serviceProvider', 'broker', 'client'])),
            'Service provider user created successfully.',
            201
        );
    }

    public function update(UpdatePortalUserRequest $request, ServiceProvider $serviceProvider, User $user): JsonResponse
    {
        Gate::authorize('manage_service_provider_users');
        abort_unless($user->service_provider_id === $serviceProvider->id, 404);

        $payload = $request->validated();
        if (empty($payload['password'])) {
            unset($payload['password']);
        }

        $user->update($payload);
        if ($request->has('roles')) {
            $user->roles()->sync($request->validated('roles', []));
        }

        return $this->success(
            new UserResource($user->fresh(['roles', 'serviceProvider', 'broker', 'client'])),
            'Service provider user updated successfully.'
        );
    }

    public function destroy(ServiceProvider $serviceProvider, User $user): JsonResponse
    {
        Gate::authorize('manage_service_provider_users');
        abort_unless($user->service_provider_id === $serviceProvider->id, 404);

        $user->delete();

        return $this->success(null, 'Service provider user deleted successfully.');
    }
}
