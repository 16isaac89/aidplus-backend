@extends('layouts.admin')

@section('content')
@php
    $organizationName = $context->key === 'service_provider'
        ? $organization->name
        : ($context->key === 'broker' ? ($organization->company_name ?: $organization->name) : $organization->display_name);
    $selectedPermissions = old('permissions', $role->exists ? $role->permissions->pluck('id')->all() : []);
@endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">{{ $context->label }} Access</p>
        <h2 class="h4 mb-1">{{ $role->exists ? 'Edit Role' : 'Create Role' }}</h2>
        <p class="text-muted mb-0">{{ $organizationName }}</p>
    </div>
    <a href="{{ route('admin.module-roles.index', [$context->routePrefix, $organization]) }}" class="btn btn-outline-secondary">Back to Roles</a>
</div>

<form action="{{ $action }}" method="POST" class="card aidplus-surface">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif
    <div class="card-body row g-4">
        <div class="col-12">
            <div class="aidplus-form-section">
                <div class="aidplus-form-section-title">
                    <div>
                        <h5>Role Definition</h5>
                        <div class="aidplus-form-section-hint">Group permissions into a clear operational access profile.</div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Role Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $role->title) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" value="{{ old('description', $role->description) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Permissions</label>
                        <select name="permissions[]" class="form-select select2" multiple>
                            @foreach($permissions as $permission)
                                <option value="{{ $permission->id }}" {{ in_array($permission->id, $selectedPermissions) ? 'selected' : '' }}>{{ $permission->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ $role->exists ? 'Update Role' : 'Create Role' }}</button>
    </div>
</form>
@endsection
