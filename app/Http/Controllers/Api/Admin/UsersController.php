<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Users\StorePortalUserRequest;
use App\Http\Requests\Api\Users\UpdatePortalUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class UsersController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('user_access');

        $users = User::with(['roles', 'serviceProvider', 'broker', 'client'])->latest()->paginate();

        return $this->paginated($users, UserResource::collection($users), 'Users list.');
    }

    public function store(StorePortalUserRequest $request): JsonResponse
    {
        Gate::authorize('user_create');

        $user = User::create($request->validated());
        $user->roles()->sync($request->validated('roles', []));

        return $this->success(
            new UserResource($user->load(['roles', 'serviceProvider', 'broker', 'client'])),
            'User created successfully.',
            201
        );
    }

    public function show(User $user): JsonResponse
    {
        Gate::authorize('user_show');

        return $this->success(new UserResource($user->load(['roles', 'serviceProvider', 'broker', 'client'])), 'User details.');
    }

    public function update(UpdatePortalUserRequest $request, User $user): JsonResponse
    {
        Gate::authorize('user_edit');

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
            'User updated successfully.'
        );
    }

    public function destroy(User $user): JsonResponse
    {
        Gate::authorize('user_delete');
        $user->delete();

        return $this->success(null, 'User deleted successfully.');
    }
}
