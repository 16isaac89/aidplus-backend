@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Edit Client" subtitle="Update client identity, broker linkage, and zone assignment." />
<form method="POST" action="{{ route('admin.clients.update', $client) }}">
    @csrf
    @method('PUT')
    @include('admin.clients.partials.form', ['client' => $client])
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save changes</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.clients.show', $client) }}">Back</a>
    </div>
</form>
@endsection
