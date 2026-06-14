@extends('layouts.admin')

@section('content')
@php
    $organizationName = $context->key === 'service_provider'
        ? $organization->name
        : ($context->key === 'broker' ? ($organization->company_name ?: $organization->name) : $organization->display_name);
    $selectedRoles = old('roles', $user->exists ? $user->roles->pluck('id')->all() : []);
@endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <p class="aidplus-eyebrow mb-1">{{ $context->label }} Access</p>
        <h2 class="h4 mb-1">{{ $user->exists ? 'Edit User' : 'Create User' }}</h2>
        <p class="text-muted mb-0">{{ $organizationName }}</p>
    </div>
    <a href="{{ route('admin.organization-users.index', [$context->routePrefix, $organization]) }}" class="btn btn-outline-secondary">Back to Users</a>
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
                        <h5>Identity and Access</h5>
                        <div class="aidplus-form-section-hint">Create a clean account profile and assign application roles.</div>
                    </div>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">First Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Second Name</label>
                        <input type="text" name="second_name" class="form-control" value="{{ old('second_name', $user->second_name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phonenumber" class="form-control" value="{{ old('phonenumber', $user->phonenumber) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach(App\Models\User::STATUS_SELECT as $key => $label)
                                <option value="{{ $key }}" {{ old('status', (string) $user->status ?: '1') === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password {{ $user->exists ? '(Leave blank to keep current password)' : '' }}</label>
                        <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Roles</label>
                        <select name="roles[]" class="form-select select2" multiple>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" {{ in_array($role->id, $selectedRoles) ? 'selected' : '' }}>{{ $role->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex justify-content-end">
        <button type="submit" class="btn btn-primary">{{ $user->exists ? 'Update User' : 'Create User' }}</button>
    </div>
</form>
@endsection
