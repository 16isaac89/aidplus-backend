@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Provider Profile" subtitle="Maintain registration, license, and owner qualification records for your organisation." />
<form method="POST" action="{{ route('service-provider.profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.service-providers.partials.form', ['serviceProvider' => $provider])
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Save changes</button>
        @if($provider->hasPracticingLicense())
            <a class="btn btn-outline-secondary" href="{{ route('service-provider.profile.license') }}">Download current license</a>
        @endif
    </div>
</form>
@endsection
