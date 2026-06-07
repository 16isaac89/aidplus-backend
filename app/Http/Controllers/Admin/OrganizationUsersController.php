<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOrganizationUserRequest;
use App\Http\Requests\Admin\UpdateOrganizationUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Support\OrganizationModule;
use Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OrganizationUsersController extends Controller
{
    public function index(string $module, string $organization): View
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $users = User::query()
            ->where($context->foreignKey, $organizationModel->id)
            ->with('roles')
            ->latest()
            ->get();

        return view('admin.module-access.users-index', [
            'context' => $context,
            'organization' => $organizationModel,
            'users' => $users,
        ]);
    }

    public function create(string $module, string $organization): View
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.module-access.users-form', [
            'context' => $context,
            'organization' => $organizationModel,
            'user' => new User(['status' => '1']),
            'roles' => $this->roleOptions($context, $organizationModel->id),
            'action' => route('admin.organization-users.store', [$context->routePrefix, $organizationModel]),
            'method' => 'POST',
        ]);
    }

    public function store(StoreOrganizationUserRequest $request, string $module, string $organization): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user = User::create([
            'name' => $request->string('name')->toString(),
            'second_name' => $request->input('second_name'),
            'email' => $request->string('email')->toString(),
            'username' => $request->input('username'),
            'phonenumber' => $request->input('phonenumber'),
            'password' => $request->string('password')->toString(),
            'status' => $request->string('status')->toString(),
            'type' => 'user',
            'user_type' => $context->userType,
            $context->foreignKey => $organizationModel->id,
        ]);

        $user->roles()->sync($this->validatedRoleIds($request->input('roles', []), $context, $organizationModel->id));

        return redirect()
            ->route('admin.organization-users.index', [$context->routePrefix, $organizationModel])
            ->with('message', $context->label.' user created successfully.');
    }

    public function edit(string $module, string $organization, User $user): View
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureUserMatches($user, $context, $organizationModel->id);

        $user->load('roles');

        return view('admin.module-access.users-form', [
            'context' => $context,
            'organization' => $organizationModel,
            'user' => $user,
            'roles' => $this->roleOptions($context, $organizationModel->id),
            'action' => route('admin.organization-users.update', [$context->routePrefix, $organizationModel, $user]),
            'method' => 'PUT',
        ]);
    }

    public function update(UpdateOrganizationUserRequest $request, string $module, string $organization, User $user): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureUserMatches($user, $context, $organizationModel->id);

        $payload = [
            'name' => $request->string('name')->toString(),
            'second_name' => $request->input('second_name'),
            'email' => $request->string('email')->toString(),
            'username' => $request->input('username'),
            'phonenumber' => $request->input('phonenumber'),
            'status' => $request->string('status')->toString(),
        ];

        if ($request->filled('password')) {
            $payload['password'] = $request->string('password')->toString();
        }

        $user->update($payload);
        $user->roles()->sync($this->validatedRoleIds($request->input('roles', []), $context, $organizationModel->id));

        return redirect()
            ->route('admin.organization-users.index', [$context->routePrefix, $organizationModel])
            ->with('message', $context->label.' user updated successfully.');
    }

    public function toggle(string $module, string $organization, User $user): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureUserMatches($user, $context, $organizationModel->id);

        $user->update([
            'status' => $user->isActive() ? '0' : '1',
        ]);

        return back()->with('message', $context->label.' user status updated successfully.');
    }

    public function destroy(string $module, string $organization, User $user): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->usersPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureUserMatches($user, $context, $organizationModel->id);

        if ((int) auth()->id() === (int) $user->id) {
            throw ValidationException::withMessages(['user' => ['You cannot delete your own account.']]);
        }

        $user->delete();

        return redirect()
            ->route('admin.organization-users.index', [$context->routePrefix, $organizationModel])
            ->with('message', $context->label.' user deleted successfully.');
    }

    protected function resolveContext(string $module, string $organization): array
    {
        $context = OrganizationModule::fromRoutePrefix($module);

        return [$context, $context->resolve($organization)];
    }

    protected function usersPermission(OrganizationModule $context): string
    {
        return match ($context->key) {
            'service_provider' => 'manage_service_provider_users',
            'broker' => 'manage_broker_users',
            'client' => 'manage_client_users',
        };
    }

    protected function roleOptions(OrganizationModule $context, int $organizationId)
    {
        return Role::forModule($context->key, $organizationId)->orderBy('title')->get();
    }

    protected function validatedRoleIds(array $roleIds, OrganizationModule $context, int $organizationId): array
    {
        return $this->roleOptions($context, $organizationId)
            ->whereIn('id', $roleIds)
            ->pluck('id')
            ->all();
    }

    protected function ensureUserMatches(User $user, OrganizationModule $context, int $organizationId): void
    {
        abort_unless(
            $user->user_type === $context->userType && (int) $user->{$context->foreignKey} === $organizationId,
            Response::HTTP_NOT_FOUND,
            'User not found.'
        );
    }
}
