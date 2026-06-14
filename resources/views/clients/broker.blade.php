@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Linked Broker" subtitle="Broker organisation details and the other clients managed under the same broker." />
@if($broker)
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <div class="fw-semibold fs-5">{{ $broker->display_name }}</div>
            <div class="text-muted mb-3">{{ ucfirst($broker->broker_type) }} broker</div>
            <dl class="row mb-0">
                <dt class="col-sm-4">Phone</dt><dd class="col-sm-8">{{ $broker->phone ?: 'Not provided' }}</dd>
                <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $broker->email ?: 'Not provided' }}</dd>
                <dt class="col-sm-4">District</dt><dd class="col-sm-8">{{ $broker->district ?: 'Not provided' }}</dd>
                <dt class="col-sm-4">City</dt><dd class="col-sm-8">{{ $broker->city ?: 'Not provided' }}</dd>
                <dt class="col-sm-4">Address</dt><dd class="col-sm-8">{{ $broker->address ?: 'Not provided' }}</dd>
            </dl>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="mb-3">Other Clients Under This Broker</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Client</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach($broker->clients->take(10) as $linkedClient)
                        <tr>
                            <td>{{ $linkedClient->display_name }} @if($linkedClient->is($client))<span class="badge bg-primary ms-2">You</span>@endif</td>
                            <td><x-ui.status-badge :status="$linkedClient->status" /></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@else
<div class="card p-4"><p class="text-muted mb-0">No broker is linked to your client profile.</p></div>
@endif
@endsection
