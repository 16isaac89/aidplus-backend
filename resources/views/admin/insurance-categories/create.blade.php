@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Create Insurance Category" subtitle="Add a top-level category for insurance services." />
<div class="card p-4"><form method="POST" action="{{ route('admin.insurance-categories.store') }}" class="row g-3">@csrf<div class="col-md-8"><label class="form-label">Name</label><input class="form-control" name="name" value="{{ old('name') }}"></div><div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div><div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4">{{ old('description') }}</textarea></div><div class="col-12"><button class="btn btn-primary">Save category</button></div></form></div>
@endsection
