<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Users\StorePortalUserRequest;
use App\Models\Role;
use App\Models\User;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class UsersController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('manage_service_provider_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $users = User::visibleTo(auth()->user())->with('roles')->latest()->paginate(15);

        return view('service-providers.users', compact('users'));
    }

    public function store(StorePortalUserRequest $request)
    {
        abort_if(Gate::denies('manage_service_provider_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user = User::create($request->validated() + [
            'service_provider_id' => $request->user()->service_provider_id,
            'user_type' => 'service_provider',
        ]);
        $roleIds = Role::forModule('service_provider', $request->user()->service_provider_id)
            ->whereIn('id', $request->validated('roles', []))
            ->pluck('id');
        $user->roles()->sync($roleIds);

        return back()->with('message', 'User created successfully.');
    }
}
