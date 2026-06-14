@extends('layouts.admin')
@section('content')
<x-ui.page-header :title="$serviceProvider->name" subtitle="Provider profile, compliance documents, user access, and recent claims." />
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card aidplus-surface p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small mb-1">Provider UUID</div>
                    <div class="font-monospace small">{{ $serviceProvider->uuid }}</div>
                </div>
                <x-ui.status-badge :status="$serviceProvider->status" />
            </div>
            <dl class="row mb-0">
                <dt class="col-sm-5">Provider Type</dt><dd class="col-sm-7">{{ App\Models\ServiceProvider::PROVIDER_TYPE_SELECT[$serviceProvider->provider_type] ?? $serviceProvider->provider_type }}</dd>
                <dt class="col-sm-5">Ownership</dt><dd class="col-sm-7">{{ App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT[$serviceProvider->ownership_type] ?? $serviceProvider->ownership_type }}</dd>
                <dt class="col-sm-5">Registration Number</dt><dd class="col-sm-7">{{ $serviceProvider->registration_number ?: 'Not provided' }}</dd>
                <dt class="col-sm-5">Phone</dt><dd class="col-sm-7">{{ $serviceProvider->phone ?: 'Not provided' }}</dd>
                <dt class="col-sm-5">Email</dt><dd class="col-sm-7">{{ $serviceProvider->email ?: 'Not provided' }}</dd>
                <dt class="col-sm-5">District / City</dt><dd class="col-sm-7">{{ trim(($serviceProvider->district ?: '').', '.($serviceProvider->city ?: ''), ', ') ?: 'Not provided' }}</dd>
                <dt class="col-sm-5">Address</dt><dd class="col-sm-7">{{ $serviceProvider->address ?: 'Not provided' }}</dd>
                <dt class="col-sm-5">Issuing Authority</dt><dd class="col-sm-7">{{ $serviceProvider->license_issuing_authority ?: 'Not applicable' }}</dd>
                <dt class="col-sm-5">License</dt>
                <dd class="col-sm-7">
                    @if($serviceProvider->hasPracticingLicense())
                        <a href="{{ route('admin.service-providers.license', $serviceProvider) }}">{{ $serviceProvider->practicing_license_original_name }}</a>
                    @else
                        Not uploaded
                    @endif
                </dd>
                <dt class="col-sm-5">Notes</dt><dd class="col-sm-7">{{ $serviceProvider->notes ?: 'None' }}</dd>
            </dl>
            <div class="mt-4 d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{ route('admin.service-providers.edit', $serviceProvider) }}">Edit Provider</a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.organization-users.index', ['service-providers', $serviceProvider]) }}">Manage Users</a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.module-roles.index', ['service-providers', $serviceProvider]) }}">Manage Roles</a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.wallets.show', $serviceProvider) }}">View Wallet</a>
            </div>
        </div>
    </div>
    <div class="col-lg-7 d-grid gap-4">
        <div class="card aidplus-surface p-4">
            <h5 class="mb-3">Owner Qualifications</h5>
            @if(!empty($serviceProvider->owner_qualifications))
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Owner Name</th><th>Qualification Level</th></tr></thead>
                        <tbody>
                        @foreach($serviceProvider->owner_qualifications as $owner)
                            <tr>
                                <td>{{ data_get($owner, 'name', 'Not provided') }}</td>
                                <td>{{ data_get($owner, 'qualification_level', 'Not provided') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">No owner qualifications recorded.</p>
            @endif
        </div>
        <div class="card aidplus-surface p-4">
            <h5 class="mb-3">Provider Users</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Name</th><th>Email</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($serviceProvider->users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td><x-ui.status-badge :status="$user->status == '1' ? 'active' : 'inactive'" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">No provider users yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card aidplus-surface p-4">
            <h5 class="mb-3">Recent Claims</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Claim</th><th>Service Date</th><th>Claimed</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($serviceProvider->claims->take(10) as $claim)
                        <tr>
                            <td><a href="{{ route('admin.claims.show', $claim) }}">{{ $claim->claim_number }}</a></td>
                            <td>{{ $claim->service_date }}</td>
                            <td>{{ number_format((float) $claim->amount_claimed, 2) }}</td>
                            <td><x-ui.status-badge :status="$claim->status" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">No claims recorded.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
