@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Provider Users" subtitle="Manage users attached to this service provider." />
<div class="row g-4">
    <div class="col-lg-8"><div class="card p-4"><div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Email</th><th>Type</th><th>Status</th></tr></thead><tbody>@forelse($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ str($user->user_type)->replace('_',' ')->title() }}</td><td>{{ $user->status }}</td></tr>@empty<tr><td colspan="4" class="text-center text-muted">No provider users yet.</td></tr>@endforelse</tbody></table></div>{{ $users->links() }}</div></div>
    <div class="col-lg-4"><div class="card p-4"><h5 class="mb-3">Add User</h5><form method="POST" action="{{ route('service-provider.users.store') }}" class="row g-3">@csrf<div class="col-12"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ old('name') }}"></div><div class="col-12"><label class="form-label">Email</label><input class="form-control" name="email" value="{{ old('email') }}"></div><div class="col-12"><label class="form-label">Phone</label><input class="form-control" name="phonenumber" value="{{ old('phonenumber') }}"></div><div class="col-12"><label class="form-label">Password</label><input class="form-control" type="password" name="password"></div><div class="col-12"><button class="btn btn-primary w-100">Create user</button></div></form></div></div>
</div>
@endsection
