<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\RoleResource;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RolesController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('role_access');

        $roles = Role::with(['permissions', 'serviceProvider', 'broker', 'client'])->paginate();

        return $this->paginated($roles, RoleResource::collection($roles), 'Roles list.');
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('role_create');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::create(['title' => $validated['title']]);
        $role->permissions()->sync($validated['permissions'] ?? []);

        return $this->success(new RoleResource($role->load(['permissions', 'serviceProvider', 'broker', 'client'])), 'Role created successfully.', 201);
    }

    public function show(Role $role): JsonResponse
    {
        Gate::authorize('role_show');

        return $this->success(new RoleResource($role->load(['permissions', 'serviceProvider', 'broker', 'client'])), 'Role details.');
    }

    public function update(Request $request, Role $role): JsonResponse
    {
        Gate::authorize('role_edit');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update(['title' => $validated['title']]);
        $role->permissions()->sync($validated['permissions'] ?? []);

        return $this->success(new RoleResource($role->load(['permissions', 'serviceProvider', 'broker', 'client'])), 'Role updated successfully.');
    }

    public function destroy(Role $role): JsonResponse
    {
        Gate::authorize('role_delete');
        $role->delete();

        return $this->success(null, 'Role deleted successfully.');
    }
}
