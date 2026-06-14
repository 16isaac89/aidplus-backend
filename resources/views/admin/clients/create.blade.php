@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Create Client" subtitle="Register an individual or company client and assign broker and coverage geography." />
<form method="POST" action="{{ route('admin.clients.store') }}">
    @csrf
    @include('admin.clients.partials.form', ['client' => new \App\Models\Client()])
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save client</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.clients.index') }}">Cancel</a>
    </div>
</form>
@endsection
