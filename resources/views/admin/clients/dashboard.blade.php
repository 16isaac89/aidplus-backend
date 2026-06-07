@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ trans('cruds.client.profile_summary') }}</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="avatar avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center">
                        <span class="h3 mb-0">
                            @if($client->client_type === 'individual')
                                {{ strtoupper(substr($client->first_name, 0, 1) . substr($client->last_name, 0, 1)) }}
                            @else
                                {{ strtoupper(substr($client->company_name, 0, 2)) }}
                            @endif
                        </span>
                    </div>
                    <h5 class="mt-2 mb-0">
                        @if($client->client_type === 'individual')
                            {{ $client->first_name }} {{ $client->last_name }}
                        @else
                            {{ $client->company_name }}
                        @endif
                    </h5>
                    <span class="badge badge-{{ $client->status === 'active' ? 'success' : ($client->status === 'inactive' ? 'secondary' : 'danger') }}">
                        {{ App\Models\Client::STATUS_SELECT[$client->status] ?? '' }}
                    </span>
                    <p class="text-muted mt-1">{{ App\Models\Client::CLIENT_TYPE_SELECT[$client->client_type] ?? '' }}</p>
                </div>
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted" style="width: 40%"><i class="fas fa-phone mr-2"></i>{{ trans('cruds.client.fields.phone') }}</td>
                            <td>{{ $client->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-envelope mr-2"></i>{{ trans('cruds.client.fields.email') }}</td>
                            <td>{{ $client->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted"><i class="fas fa-map-marker-alt mr-2"></i>{{ trans('cruds.client.fields.city') }}</td>
                            <td>{{ $client->city ?? '-' }}{{ $client->district ? ', ' . $client->district : '' }}</td>
                        </tr>
                        @if($client->client_type === 'individual')
                            <tr>
                                <td class="text-muted"><i class="fas fa-id-card mr-2"></i>{{ trans('cruds.client.fields.national_id') }}</td>
                                <td>{{ $client->national_id ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted"><i class="fas fa-birthday-cake mr-2"></i>{{ trans('cruds.client.fields.date_of_birth') }}</td>
                                <td>{{ $client->date_of_birth ? $client->date_of_birth->format('d/m/Y') : '-' }}</td>
                            </tr>
                        @endif
                        @if($client->client_type === 'company')
                            <tr>
                                <td class="text-muted"><i class="fas fa-file-alt mr-2"></i>{{ trans('cruds.client.fields.registration_number') }}</td>
                                <td>{{ $client->registration_number ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted"><i class="fas fa-user-tie mr-2"></i>{{ trans('cruds.client.fields.contact_person_name') }}</td>
                                <td>{{ $client->contact_person_name ?? '-' }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <a class="btn btn-sm btn-info" href="{{ route('admin.clients.show', $client) }}">
                    <i class="fas fa-eye mr-1"></i>{{ trans('global.view') }}
                </a>
                @can('client_edit')
                    <a class="btn btn-sm btn-warning" href="{{ route('admin.clients.edit', $client) }}">
                        <i class="fas fa-edit mr-1"></i>{{ trans('global.edit') }}
                    </a>
                @endcan
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if($client->broker)
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-shield mr-2"></i>{{ trans('cruds.client.linked_broker') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" style="width: 45%">{{ trans('cruds.broker.fields.name') }}</td>
                                        <td>
                                            <a href="{{ route('admin.brokers.show', $client->broker) }}">
                                                {{ $client->broker->name }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">{{ trans('cruds.broker.fields.phone') }}</td>
                                        <td>{{ $client->broker->phone ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <td class="text-muted" style="width: 45%">{{ trans('cruds.broker.fields.email') }}</td>
                                        <td>{{ $client->broker->email ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">{{ trans('cruds.broker.fields.status') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $client->broker->status === 'active' ? 'success' : ($client->broker->status === 'inactive' ? 'secondary' : 'danger') }}">
                                                {{ App\Models\Broker::STATUS_SELECT[$client->broker->status] ?? '' }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0">{{ $totalClaims }}</h3>
                        <small class="text-muted">{{ trans('cruds.client.total_claims') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0 text-warning">{{ $pendingClaims }}</h3>
                        <small class="text-muted">{{ trans('cruds.client.pending') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0 text-success">{{ $approvedClaims }}</h3>
                        <small class="text-muted">{{ trans('cruds.client.approved') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h3 class="mb-0 text-danger">{{ $rejectedClaims }}</h3>
                        <small class="text-muted">{{ trans('cruds.client.rejected') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">{{ trans('cruds.client.claims_history') }}</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>{{ trans('cruds.claim.fields.claim_number') }}</th>
                                <th>{{ trans('cruds.claim.fields.service_date') }}</th>
                                <th>{{ trans('cruds.claim.fields.service_description') }}</th>
                                <th>{{ trans('cruds.claim.fields.amount_claimed') }}</th>
                                <th>{{ trans('cruds.claim.fields.amount_approved') }}</th>
                                <th>{{ trans('cruds.claim.fields.status') }}</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($claims as $claim)
                                <tr>
                                    <td>{{ $claim->claim_number }}</td>
                                    <td>{{ $claim->service_date ? $claim->service_date->format('d/m/Y') : '' }}</td>
                                    <td>{{ $claim->service_description }}</td>
                                    <td>{{ number_format($claim->amount_claimed, 2) }}</td>
                                    <td>{{ $claim->amount_approved ? number_format($claim->amount_approved, 2) : '-' }}</td>
                                    <td>
                                        <span class="badge {{ $claim->status_badge }}">
                                            {{ App\Models\Claim::STATUS_SELECT[$claim->status] ?? '' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a class="btn btn-xs btn-primary" href="{{ route('admin.claims.show', $claim) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">{{ trans('global.no_records') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
