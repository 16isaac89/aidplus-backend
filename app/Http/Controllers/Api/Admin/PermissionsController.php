<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class PermissionsController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('permission_access');

        return $this->success(PermissionResource::collection(Permission::query()->orderBy('title')->get()), 'Permissions list.');
    }
}
