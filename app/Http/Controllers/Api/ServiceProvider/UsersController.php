<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Users\StorePortalUserRequest;
use App\Http\Requests\Api\Users\UpdatePortalUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UsersController extends ApiController
{
    public function index(): JsonResponse
    {
        $users = User::visibleTo(request()->user())->with('roles')->latest()->paginate();

        return $this->paginated($users, UserResource::collection($users), 'Provider users list.');
    }

    public function store(StorePortalUserRequest $request): JsonResponse
    {
        $user = User::create($request->validated() + [
            'service_provider_id' => $request->user()->service_provider_id,
            'broker_id' => null,
            'client_id' => null,
            'user_type' => 'service_provider',
        ]);
        $user->roles()->sync($request->validated('roles', []));

        return $this->success(new UserResource($user->load('roles')), 'Provider user created successfully.', 201);
    }

    public function show(User $user): JsonResponse
    {
        $this->authorize('view', $user);

        return $this->success(new UserResource($user->load('roles')), 'Provider user details.');
    }

    public function update(UpdatePortalUserRequest $request, User $user): JsonResponse
    {
        $this->authorize('update', $user);

        $payload = $request->validated();
        if (empty($payload['password'])) {
            unset($payload['password']);
        }

        $user->update($payload);
        if ($request->has('roles')) {
            $user->roles()->sync($request->validated('roles', []));
        }

        return $this->success(new UserResource($user->fresh('roles')), 'Provider user updated successfully.');
    }

    public function destroy(User $user): JsonResponse
    {
        $this->authorize('delete', $user);
        $user->delete();

        return $this->success(null, 'Provider user deleted successfully.');
    }
}
