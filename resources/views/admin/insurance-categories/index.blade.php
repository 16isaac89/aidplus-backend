@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Insurance Categories" subtitle="Define top-level insurance service groupings used across Aidplus." />
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted">{{ $categories->count() }} categories configured</div>
        <a class="btn btn-primary" href="{{ route('admin.insurance-categories.create') }}">Add Category</a>
    </div>
    <div class="table-responsive">
        <table class="table datatable align-middle mb-0">
            <thead><tr><th>Name</th><th>Services</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @foreach($categories as $category)
                <tr>
                    <td><div class="fw-semibold">{{ $category->name }}</div><div class="text-muted small">{{ $category->description }}</div></td>
                    <td>{{ $category->services_count }}</td>
                    <td><x-ui.status-badge :status="$category->status" /></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.insurance-categories.edit', $category) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.insurance-categories.destroy', $category) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
