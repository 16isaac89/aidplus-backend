<?php

namespace App\Http\Controllers\Broker;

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
        abort_if(Gate::denies('manage_broker_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $users = User::visibleTo(auth()->user())->with('roles')->latest()->paginate(15);

        return view('brokers.users', compact('users'));
    }

    public function store(StorePortalUserRequest $request)
    {
        abort_if(Gate::denies('manage_broker_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user = User::create($request->validated() + [
            'broker_id' => $request->user()->broker_id,
            'user_type' => 'broker',
        ]);
        $roleIds = Role::forModule('broker', $request->user()->broker_id)
            ->whereIn('id', $request->validated('roles', []))
            ->pluck('id');
        $user->roles()->sync($roleIds);

        return back()->with('message', 'User created successfully.');
    }
}
