@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Broker Dashboard" subtitle="Monitor broker clients and related claims." />
<div class="row g-4 mb-4">
    <x-ui.stat-card title="Clients" :value="$stats['total_clients']" icon="fa-people-group" tone="primary" />
    <x-ui.stat-card title="Active Clients" :value="$stats['active_clients']" icon="fa-user-check" tone="success" />
</div>
<div class="row g-4"><div class="col-lg-4"><div class="card p-4"><h5>Status Mix</h5>@foreach($stats['claims_by_status'] as $status => $count)<div class="d-flex justify-content-between py-2 border-bottom"><span><x-ui.status-badge :status="$status" /></span><strong>{{ $count }}</strong></div>@endforeach</div></div><div class="col-lg-4"><div class="card p-4"><h5>Recent Clients</h5>@forelse($stats['recent_clients'] as $client)<div class="py-2 border-bottom"><a href="{{ route('broker.clients.show', $client) }}">{{ $client->display_name }}</a><div class="small text-muted">{{ $client->email }}</div></div>@empty<div class="text-muted small">No clients yet.</div>@endforelse</div></div><div class="col-lg-4"><div class="card p-4"><h5>Recent Claims</h5>@forelse($stats['recent_claims'] as $claim)<div class="py-2 border-bottom"><a href="{{ route('broker.claims.show', $claim) }}">{{ $claim->claim_number }}</a><div class="small text-muted">{{ $claim->client->display_name }} · {{ $claim->serviceProvider->name ?? '' }}</div></div>@empty<div class="text-muted small">No claims yet.</div>@endforelse</div></div></div>
@endsection
