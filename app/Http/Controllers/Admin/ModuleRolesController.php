<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreModuleRoleRequest;
use App\Http\Requests\Admin\UpdateModuleRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Support\OrganizationModule;
use Gate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ModuleRolesController extends Controller
{
    public function index(string $module, string $organization): View
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->rolesPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $roles = Role::with('permissions')
            ->forModule($context->key, $organizationModel->id)
            ->orderBy('title')
            ->get();

        return view('admin.module-access.roles-index', [
            'context' => $context,
            'organization' => $organizationModel,
            'roles' => $roles,
        ]);
    }

    public function create(string $module, string $organization): View
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->rolesPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.module-access.roles-form', [
            'context' => $context,
            'organization' => $organizationModel,
            'role' => new Role(['module' => $context->key]),
            'permissions' => $this->permissionOptions($context),
            'action' => route('admin.module-roles.store', [$context->routePrefix, $organizationModel]),
            'method' => 'POST',
        ]);
    }

    public function store(StoreModuleRoleRequest $request, string $module, string $organization): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->rolesPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->ensureUniqueTitle($request->string('title')->toString(), $context, $organizationModel->id);

        $role = Role::create([
            'title' => $request->string('title')->toString(),
            'module' => $context->key,
            $context->roleRelationshipColumn() => $organizationModel->id,
            'description' => $request->input('description'),
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        $role->permissions()->sync($this->filterPermissionIds($request->input('permissions', []), $context));

        return redirect()
            ->route('admin.module-roles.index', [$context->routePrefix, $organizationModel])
            ->with('message', $context->label.' role created successfully.');
    }

    public function edit(string $module, string $organization, Role $role): View
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->rolesPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureRoleMatches($role, $context, $organizationModel->id);

        $role->load('permissions');

        return view('admin.module-access.roles-form', [
            'context' => $context,
            'organization' => $organizationModel,
            'role' => $role,
            'permissions' => $this->permissionOptions($context),
            'action' => route('admin.module-roles.update', [$context->routePrefix, $organizationModel, $role]),
            'method' => 'PUT',
        ]);
    }

    public function update(UpdateModuleRoleRequest $request, string $module, string $organization, Role $role): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->rolesPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureRoleMatches($role, $context, $organizationModel->id);
        $this->ensureUniqueTitle($request->string('title')->toString(), $context, $organizationModel->id, $role->id);

        $role->update([
            'title' => $request->string('title')->toString(),
            'description' => $request->input('description'),
            'updated_by' => $request->user()->id,
        ]);

        $role->permissions()->sync($this->filterPermissionIds($request->input('permissions', []), $context));

        return redirect()
            ->route('admin.module-roles.index', [$context->routePrefix, $organizationModel])
            ->with('message', $context->label.' role updated successfully.');
    }

    public function destroy(Request $request, string $module, string $organization, Role $role): RedirectResponse
    {
        [$context, $organizationModel] = $this->resolveContext($module, $organization);
        abort_if(Gate::denies($this->rolesPermission($context)), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $this->ensureRoleMatches($role, $context, $organizationModel->id);

        if ($role->users()->exists()) {
            return back()->withErrors(['role' => 'This role is still assigned to users.']);
        }

        $role->delete();

        return redirect()
            ->route('admin.module-roles.index', [$context->routePrefix, $organizationModel])
            ->with('message', $context->label.' role deleted successfully.');
    }

    protected function resolveContext(string $module, string $organization): array
    {
        $context = OrganizationModule::fromRoutePrefix($module);

        return [$context, $context->resolve($organization)];
    }

    protected function rolesPermission(OrganizationModule $context): string
    {
        return match ($context->key) {
            'service_provider' => 'manage_service_provider_roles',
            'broker' => 'manage_broker_roles',
            'client' => 'manage_client_roles',
        };
    }

    protected function permissionOptions(OrganizationModule $context)
    {
        return Permission::query()
            ->where(function ($query) use ($context) {
                $prefix = $context->key.'_';
                $query->where('title', 'like', $prefix.'%')
                    ->orWhere('title', 'like', 'claim_%');

                if ($context->key === 'service_provider') {
                    $query->orWhereIn('title', ['manage_service_provider_users', 'manage_service_provider_roles', 'goods_order_access', 'goods_order_create', 'service_provider_wallet_access']);
                }

                if ($context->key === 'broker') {
                    $query->orWhereIn('title', ['manage_broker_users', 'manage_broker_roles']);
                }

                if ($context->key === 'client') {
                    $query->orWhereIn('title', ['manage_client_users', 'manage_client_roles']);
                }
            })
            ->orderBy('title')
            ->get();
    }

    protected function filterPermissionIds(array $permissionIds, OrganizationModule $context): array
    {
        return $this->permissionOptions($context)
            ->whereIn('id', $permissionIds)
            ->pluck('id')
            ->all();
    }

    protected function ensureUniqueTitle(string $title, OrganizationModule $context, int $organizationId, ?int $ignoreRoleId = null): void
    {
        $query = Role::forModule($context->key, $organizationId)->whereRaw('LOWER(title) = ?', [mb_strtolower($title)]);

        if ($ignoreRoleId) {
            $query->where('id', '!=', $ignoreRoleId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'title' => ['A role with this title already exists for this module.'],
            ]);
        }
    }

    protected function ensureRoleMatches(Role $role, OrganizationModule $context, int $organizationId): void
    {
        abort_unless(
            $role->module === $context->key && (int) $role->{$context->roleRelationshipColumn()} === $organizationId,
            Response::HTTP_NOT_FOUND,
            'Role not found.'
        );
    }
}
