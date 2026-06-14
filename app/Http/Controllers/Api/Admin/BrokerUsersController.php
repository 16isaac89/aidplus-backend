<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Users\StorePortalUserRequest;
use App\Http\Requests\Api\Users\UpdatePortalUserRequest;
use App\Http\Resources\UserResource;
use App\Models\Broker;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class BrokerUsersController extends ApiController
{
    public function index(Broker $broker): JsonResponse
    {
        Gate::authorize('manage_broker_users');

        $users = $broker->users()->with(['roles', 'broker'])->paginate();

        return $this->paginated($users, UserResource::collection($users), 'Broker users list.');
    }

    public function store(StorePortalUserRequest $request, Broker $broker): JsonResponse
    {
        Gate::authorize('manage_broker_users');

        $user = User::create($request->validated() + [
            'service_provider_id' => null,
            'broker_id' => $broker->id,
            'client_id' => null,
            'user_type' => 'broker',
        ]);
        $user->roles()->sync($request->validated('roles', []));

        return $this->success(
            new UserResource($user->load(['roles', 'serviceProvider', 'broker', 'client'])),
            'Broker user created successfully.',
            201
        );
    }

    public function update(UpdatePortalUserRequest $request, Broker $broker, User $user): JsonResponse
    {
        Gate::authorize('manage_broker_users');
        abort_unless($user->broker_id === $broker->id, 404);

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
            'Broker user updated successfully.'
        );
    }

    public function destroy(Broker $broker, User $user): JsonResponse
    {
        Gate::authorize('manage_broker_users');
        abort_unless($user->broker_id === $broker->id, 404);

        $user->delete();

        return $this->success(null, 'Broker user deleted successfully.');
    }
}
