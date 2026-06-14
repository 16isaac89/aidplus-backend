@extends('layouts.admin')

@section('content')
@php
    $claimsByStatus = collect([
        'pending' => (int) ($pendingClaims ?? 0),
        'approved' => (int) ($approvedClaims ?? 0),
        'rejected' => (int) ($rejectedClaims ?? 0),
        'paid' => (int) ($paidClaims ?? 0),
    ]);
    $claimsTotal = max($claimsByStatus->sum(), 1);
@endphp

<x-ui.page-header
    title="Admin Dashboard"
    subtitle="Operational visibility across providers, brokers, clients, claims, and cash movement."
>
    <x-slot name="actions">
        @can('claim_create')
            <a href="{{ route('admin.claims.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Claim
            </a>
        @endcan
        @can('client_create')
            <a href="{{ route('admin.clients.create') }}" class="btn btn-outline-secondary">
                <i class="fas fa-user-plus me-2"></i>New Client
            </a>
        @endcan
    </x-slot>
</x-ui.page-header>

<div class="row g-4 mb-4">
    <x-ui.stat-card title="Service Providers" :value="$totalServiceProviders ?? 0" icon="fa-hospital" tone="primary" detail="Registered organisations" />
    <x-ui.stat-card title="Brokers" :value="$totalBrokers ?? 0" icon="fa-briefcase-medical" tone="success" detail="Active distribution partners" />
    <x-ui.stat-card title="Clients" :value="$totalClients ?? 0" icon="fa-id-card" tone="warning" detail="Connected members and entities" />
    <x-ui.stat-card title="Claims" :value="$totalClaims ?? 0" icon="fa-file-waveform" tone="dark" detail="Across all workflow stages" />
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <div class="card aidplus-surface h-100">
            <div class="card-header">
                <div>
                    <h2 class="h5 mb-1">Claims Pipeline</h2>
                    <div class="text-muted small">Current distribution across the claim lifecycle.</div>
                </div>
                <a href="{{ route('admin.claims.index') }}" class="btn btn-sm btn-outline-secondary">Open Claims</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($claimsByStatus as $label => $count)
                        @php($percent = round(($count / $claimsTotal) * 100))
                        <div class="col-md-6">
                            <div class="aidplus-pipeline-row">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-capitalize fw-semibold">{{ str_replace('_', ' ', $label) }}</span>
                                    <span class="text-muted small">{{ $count }} claims</span>
                                </div>
                                <div class="progress aidplus-progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card aidplus-surface h-100">
            <div class="card-header">
                <div>
                    <h2 class="h5 mb-1">Financial Snapshot</h2>
                    <div class="text-muted small">Claimed, approved, and disbursed value.</div>
                </div>
            </div>
            <div class="card-body d-grid gap-3">
                <div class="aidplus-mini-metric">
                    <span class="aidplus-mini-metric-label">Claimed</span>
                    <strong>{{ number_format($totalAmountClaimed ?? 0, 2) }}</strong>
                </div>
                <div class="aidplus-mini-metric">
                    <span class="aidplus-mini-metric-label">Approved</span>
                    <strong>{{ number_format($totalAmountApproved ?? 0, 2) }}</strong>
                </div>
                <div class="aidplus-mini-metric">
                    <span class="aidplus-mini-metric-label">Paid</span>
                    <strong>{{ number_format($totalAmountPaid ?? 0, 2) }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card aidplus-surface h-100">
            <div class="card-header">
                <div>
                    <h2 class="h5 mb-1">Recent Claims Activity</h2>
                    <div class="text-muted small">Latest operational events entering the review flow.</div>
                </div>
            </div>
            <div class="card-body">
                @if(($recentClaims ?? collect())->count())
                    <div class="table-responsive aidplus-table-shell">
                        <table class="table aidplus-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Claim</th>
                                    <th>Provider</th>
                                    <th>Client</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentClaims as $claim)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                <a href="{{ route('admin.claims.show', $claim->id) }}">{{ $claim->claim_number }}</a>
                                            </div>
                                        </td>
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
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-inbox"></i></div>
                        <h3 class="h5 mb-2">No recent activity</h3>
                        <p class="mb-0">Claims will appear here once providers begin submitting work.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card aidplus-surface h-100">
            <div class="card-header">
                <div>
                    <h2 class="h5 mb-1">Quick Actions</h2>
                    <div class="text-muted small">Shortcuts for common admin tasks.</div>
                </div>
            </div>
            <div class="card-body d-grid gap-2">
                @can('service_provider_create')
                    <a class="aidplus-quick-action" href="{{ route('admin.service-providers.create') }}">
                        <span><i class="fas fa-hospital"></i></span>
                        <div>
                            <strong>Add provider</strong>
                            <small>Register a new organisation</small>
                        </div>
                    </a>
                @endcan
                @can('broker_create')
                    <a class="aidplus-quick-action" href="{{ route('admin.brokers.create') }}">
                        <span><i class="fas fa-briefcase-medical"></i></span>
                        <div>
                            <strong>Add broker</strong>
                            <small>Open a new distribution partner</small>
                        </div>
                    </a>
                @endcan
                @can('client_create')
                    <a class="aidplus-quick-action" href="{{ route('admin.clients.create') }}">
                        <span><i class="fas fa-user-plus"></i></span>
                        <div>
                            <strong>Add client</strong>
                            <small>Onboard a new account</small>
                        </div>
                    </a>
                @endcan
                @can('claim_create')
                    <a class="aidplus-quick-action" href="{{ route('admin.claims.create') }}">
                        <span><i class="fas fa-file-circle-plus"></i></span>
                        <div>
                            <strong>Create claim</strong>
                            <small>Start a fresh submission</small>
                        </div>
                    </a>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection
