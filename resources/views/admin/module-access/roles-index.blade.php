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
        <h2 class="h4 mb-1">{{ $organizationName }} Roles</h2>
        <p class="text-muted mb-0">Manage custom roles for this {{ strtolower($context->label) }} account.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.organization-users.index', [$context->routePrefix, $organization]) }}" class="btn btn-outline-secondary">Users</a>
        <a href="{{ route('admin.module-roles.create', [$context->routePrefix, $organization]) }}" class="btn btn-primary">Add Role</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle aidplus-datatable">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Description</th>
                        <th>Permissions</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $role->title }}</div>
                                <div class="text-muted small font-monospace">{{ $role->uuid }}</div>
                            </td>
                            <td>{{ $role->description ?: 'No description provided.' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($role->permissions as $permission)
                                        <span class="badge text-bg-light border">{{ $permission->title }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.module-roles.edit', [$context->routePrefix, $organization, $role]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.module-roles.destroy', [$context->routePrefix, $organization, $role]) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this role?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">No custom roles defined yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
