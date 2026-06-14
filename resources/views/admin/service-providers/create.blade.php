@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Create Service Provider" subtitle="Register provider details, ownership model, and private-practice compliance data." />
<form method="POST" action="{{ route('admin.service-providers.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.service-providers.partials.form', ['serviceProvider' => new \App\Models\ServiceProvider()])
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save provider</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.service-providers.index') }}">Cancel</a>
    </div>
</form>
@endsection
