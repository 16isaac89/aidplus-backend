@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Create Zone" subtitle="Add a client coverage zone." />
<div class="card p-4"><form method="POST" action="{{ route('admin.zones.store') }}" class="row g-3">@csrf<div class="col-md-6"><label class="form-label">Zone Name</label><input class="form-control" name="name" value="{{ old('name') }}"></div><div class="col-md-3"><label class="form-label">Code</label><input class="form-control" name="code" value="{{ old('code') }}"></div><div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div><div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="4">{{ old('notes') }}</textarea></div><div class="col-12"><button class="btn btn-primary">Save zone</button></div></form></div>
@endsection
