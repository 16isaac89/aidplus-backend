@extends('layouts.admin')

@section('content')
@php
    $organizationName = $context->key === 'service_provider'
        ? $organization->name
        : ($context->key === 'broker' ? ($organization->company_name ?: $organization->name) : $organization->display_name);
@endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">{{ $context->label }} Access</p>
        <h2 class="h4 mb-1">{{ $organizationName }} Users</h2>
        <p class="text-muted mb-0">Create, disable, and assign scoped roles for this {{ strtolower($context->label) }} account.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.module-roles.index', [$context->routePrefix, $organization]) }}" class="btn btn-outline-secondary">Roles</a>
        <a href="{{ route('admin.organization-users.create', [$context->routePrefix, $organization]) }}" class="btn btn-primary">Add User</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle aidplus-datatable">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Roles</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="text-muted small">{{ $user->second_name }}</div>
                                <div class="text-muted small font-monospace">{{ $user->uuid }}</div>
                            </td>
                            <td>
                                <div>{{ $user->email }}</div>
                                <div class="text-muted small">{{ $user->phonenumber ?: 'No phone number' }}</div>
                                <div class="text-muted small">{{ $user->username ?: 'No username' }}</div>
                            </td>
                            <td>
                                <span class="badge {{ $user->isActive() ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $user->isActive() ? 'Active' : 'Disabled' }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($user->roles as $role)
                                        <span class="badge text-bg-light border">{{ $role->title }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.organization-users.edit', [$context->routePrefix, $organization, $user]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.organization-users.toggle', [$context->routePrefix, $organization, $user]) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning">{{ $user->isActive() ? 'Disable' : 'Enable' }}</button>
                                </form>
                                <form action="{{ route('admin.organization-users.destroy', [$context->routePrefix, $organization, $user]) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">No users linked to this {{ strtolower($context->label) }} yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
