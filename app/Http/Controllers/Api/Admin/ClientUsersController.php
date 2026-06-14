<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Users\StorePortalUserRequest;
use App\Http\Requests\Api\Users\UpdatePortalUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ClientUsersController extends ApiController
{
    public function index(Client $client): JsonResponse
    {
        Gate::authorize('manage_client_users');

        $users = $client->users()->with(['roles', 'client'])->paginate();

        return $this->paginated($users, UserResource::collection($users), 'Client users list.');
    }

    public function store(StorePortalUserRequest $request, Client $client): JsonResponse
    {
        Gate::authorize('manage_client_users');

        $user = User::create($request->validated() + [
            'service_provider_id' => null,
            'broker_id' => null,
            'client_id' => $client->id,
            'user_type' => 'client',
        ]);
        $user->roles()->sync($request->validated('roles', []));

        return $this->success(
            new UserResource($user->load(['roles', 'serviceProvider', 'broker', 'client'])),
            'Client user created successfully.',
            201
        );
    }

    public function update(UpdatePortalUserRequest $request, Client $client, User $user): JsonResponse
    {
        Gate::authorize('manage_client_users');
        abort_unless($user->client_id === $client->id, 404);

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
            'Client user updated successfully.'
        );
    }

    public function destroy(Client $client, User $user): JsonResponse
    {
        Gate::authorize('manage_client_users');
        abort_unless($user->client_id === $client->id, 404);

        $user->delete();

        return $this->success(null, 'Client user deleted successfully.');
    }
}
