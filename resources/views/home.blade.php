@extends('layouts.admin')
@section('content')
<x-ui.page-header title="Admin Dashboard" subtitle="Operational visibility across providers, brokers, clients, and claims." />
<div class="row g-4 mb-4">
    <x-ui.stat-card title="Service Providers" :value="$totalServiceProviders ?? 0" icon="fa-hospital" tone="primary" />
    <x-ui.stat-card title="Brokers" :value="$totalBrokers ?? 0" icon="fa-briefcase-medical" tone="success" />
    <x-ui.stat-card title="Clients" :value="$totalClients ?? 0" icon="fa-id-card" tone="warning" />
    <x-ui.stat-card title="Claims" :value="$totalClaims ?? 0" icon="fa-file-waveform" tone="dark" />
</div>
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h5 class="mb-3">Claims Overview</h5>
            <div class="row g-3">
                <div class="col-md-3"><div class="p-3 rounded-4 bg-light"><div class="text-muted small">Pending</div><div class="h3 mb-0">{{ $pendingClaims ?? 0 }}</div></div></div>
                <div class="col-md-3"><div class="p-3 rounded-4 bg-light"><div class="text-muted small">Approved</div><div class="h3 mb-0">{{ $approvedClaims ?? 0 }}</div></div></div>
                <div class="col-md-3"><div class="p-3 rounded-4 bg-light"><div class="text-muted small">Rejected</div><div class="h3 mb-0">{{ $rejectedClaims ?? 0 }}</div></div></div>
                <div class="col-md-3"><div class="p-3 rounded-4 bg-light"><div class="text-muted small">Paid</div><div class="h3 mb-0">{{ $paidClaims ?? 0 }}</div></div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h5 class="mb-3">Financial Snapshot</h5>
            <div class="d-flex flex-column gap-3">
                <div class="p-3 rounded-4 bg-light"><div class="text-muted small">Claimed</div><div class="h4 mb-0">{{ number_format($totalAmountClaimed ?? 0, 2) }}</div></div>
                <div class="p-3 rounded-4 bg-light"><div class="text-muted small">Approved</div><div class="h4 mb-0">{{ number_format($totalAmountApproved ?? 0, 2) }}</div></div>
                <div class="p-3 rounded-4 bg-light"><div class="text-muted small">Paid</div><div class="h4 mb-0">{{ number_format($totalAmountPaid ?? 0, 2) }}</div></div>
            </div>
        </div>
    </div>
</div>
<div class="card p-4">
    <h5 class="mb-3">Recent Claims Activity</h5>
    @if(($recentClaims ?? collect())->count())
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Claim</th><th>Provider</th><th>Client</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                @foreach($recentClaims as $claim)
                    <tr>
                        <td><a href="{{ route('admin.claims.show', $claim->id) }}">{{ $claim->claim_number }}</a></td>
                        <td>{{ $claim->serviceProvider->name ?? '' }}</td>
                        <td>{{ $claim->client->display_name ?? '' }}</td>
                        <td>{{ number_format($claim->amount_claimed, 2) }}</td>
                        <td><x-ui.status-badge :status="$claim->status" /></td>
                        <td>{{ optional($claim->created_at)->format('M d, Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">No recent claims activity yet.</div>
    @endif
</div>
@endsection
