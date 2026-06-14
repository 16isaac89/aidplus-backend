@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Insurance Services" subtitle="Manage services under each insurance category." />
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><div class="text-muted">{{ $services->count() }} services configured</div><a class="btn btn-primary" href="{{ route('admin.insurance-services.create') }}">Add Service</a></div>
    <div class="table-responsive">
        <table class="table datatable align-middle mb-0"><thead><tr><th>Service</th><th>Category</th><th>Code</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>@foreach($services as $service)<tr><td><div class="fw-semibold">{{ $service->name }}</div><div class="text-muted small">{{ $service->description }}</div></td><td>{{ $service->category?->name }}</td><td>{{ $service->service_code ?: 'N/A' }}</td><td><x-ui.status-badge :status="$service->status" /></td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.insurance-services.edit', $service) }}">Edit</a><form method="POST" action="{{ route('admin.insurance-services.destroy', $service) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr>@endforeach</tbody></table>
    </div>
</div>
@endsection
