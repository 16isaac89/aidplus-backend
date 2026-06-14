@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Edit Service Provider" subtitle="Maintain compliance, contact details, and owner qualification records." />
<form method="POST" action="{{ route('admin.service-providers.update', $serviceProvider) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.service-providers.partials.form', ['serviceProvider' => $serviceProvider])
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save changes</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.service-providers.show', $serviceProvider) }}">Back</a>
    </div>
</form>
@endsection
