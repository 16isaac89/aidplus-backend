@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Service Provider Dashboard" subtitle="Provider-scoped claim operations and performance." />
<div class="row g-4 mb-4">
    <x-ui.stat-card title="Claims Submitted" :value="$stats['claims_submitted']" icon="fa-file-medical" tone="primary" />
    <x-ui.stat-card title="Total Claimed" :value="number_format($stats['total_claimed'], 2)" icon="fa-money-bill-wave" tone="warning" />
    <x-ui.stat-card title="Total Approved" :value="number_format($stats['total_approved'], 2)" icon="fa-check-circle" tone="success" />
    <x-ui.stat-card title="Total Paid" :value="number_format($stats['total_paid'], 2)" icon="fa-wallet" tone="dark" />
</div>
<div class="row g-4">
    <div class="col-lg-4"><div class="card p-4"><h5>Status Mix</h5>@foreach($stats['claims_by_status'] as $status => $count)<div class="d-flex justify-content-between py-2 border-bottom"><span><x-ui.status-badge :status="$status" /></span><strong>{{ $count }}</strong></div>@endforeach</div></div>
    <div class="col-lg-8"><div class="card p-4"><h5 class="mb-3">Recent Claims</h5><div class="table-responsive"><table class="table"><thead><tr><th>Claim</th><th>Client</th><th>Amount</th><th>Status</th></tr></thead><tbody>@forelse($stats['recent_claims'] as $claim)<tr><td><a href="{{ route('service-provider.claims.show', $claim) }}">{{ $claim->claim_number }}</a></td><td>{{ $claim->client->display_name }}</td><td>{{ number_format($claim->amount_claimed, 2) }}</td><td><x-ui.status-badge :status="$claim->status" /></td></tr>@empty<tr><td colspan="4" class="text-center text-muted">No recent claims.</td></tr>@endforelse</tbody></table></div></div></div>
</div>
@endsection
