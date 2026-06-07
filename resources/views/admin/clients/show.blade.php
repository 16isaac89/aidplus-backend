@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.client.title_singular') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-success" href="{{ route('admin.organization-users.index', ['clients', $client]) }}">
                    Manage Users
                </a>
                <a class="btn btn-warning" href="{{ route('admin.module-roles.index', ['clients', $client]) }}">
                    Manage Roles
                </a>
                <a class="btn btn-default" href="{{ route('admin.clients.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                @if($client->client_type === 'individual')
                                    {{ $client->first_name }} {{ $client->last_name }}
                                @else
                                    {{ $client->company_name }}
                                @endif
                                <span class="badge badge-{{ $client->status === 'active' ? 'success' : ($client->status === 'inactive' ? 'secondary' : 'danger') }}">
                                    {{ App\Models\Client::STATUS_SELECT[$client->status] ?? '' }}
                                </span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%">
                                            {{ trans('cruds.client.fields.id') }}
                                        </th>
                                        <td>
                                            <span class="font-monospace">{{ $client->uuid }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.client_type') }}
                                        </th>
                                        <td>
                                            {{ App\Models\Client::CLIENT_TYPE_SELECT[$client->client_type] ?? '' }}
                                        </td>
                                    </tr>

                                    @if($client->client_type === 'individual')
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.first_name') }}
                                            </th>
                                            <td>
                                                {{ $client->first_name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.last_name') }}
                                            </th>
                                            <td>
                                                {{ $client->last_name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.gender') }}
                                            </th>
                                            <td>
                                                {{ App\Models\Client::GENDER_SELECT[$client->gender] ?? '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.date_of_birth') }}
                                            </th>
                                            <td>
                                                {{ $client->date_of_birth ? $client->date_of_birth->format('d/m/Y') : '' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.national_id') }}
                                            </th>
                                            <td>
                                                {{ $client->national_id }}
                                            </td>
                                        </tr>
                                    @endif

                                    @if($client->client_type === 'company')
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.company_name') }}
                                            </th>
                                            <td>
                                                {{ $client->company_name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.registration_number') }}
                                            </th>
                                            <td>
                                                {{ $client->registration_number }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.contact_person_name') }}
                                            </th>
                                            <td>
                                                {{ $client->contact_person_name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.contact_person_phone') }}
                                            </th>
                                            <td>
                                                {{ $client->contact_person_phone }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                {{ trans('cruds.client.fields.contact_person_email') }}
                                            </th>
                                            <td>
                                                {{ $client->contact_person_email }}
                                            </td>
                                        </tr>
                                    @endif

                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.phone') }}
                                        </th>
                                        <td>
                                            {{ $client->phone }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.email') }}
                                        </th>
                                        <td>
                                            {{ $client->email }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.address') }}
                                        </th>
                                        <td>
                                            {{ $client->address }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.district') }}
                                        </th>
                                        <td>
                                            {{ $client->district }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.city') }}
                                        </th>
                                        <td>
                                            {{ $client->city }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.broker') }}
                                        </th>
                                        <td>
                                            @if($client->broker)
                                                <a href="{{ route('admin.brokers.show', $client->broker) }}">
                                                    {{ $client->broker->name }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.notes') }}
                                        </th>
                                        <td>
                                            {{ $client->notes }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.created_at') }}
                                        </th>
                                        <td>
                                            {{ $client->created_at }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ trans('cruds.client.fields.updated_at') }}
                                        </th>
                                        <td>
                                            {{ $client->updated_at }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    @if($client->broker)
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">{{ trans('cruds.client.broker_info') }}</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-bordered table-striped mb-0">
                                    <tbody>
                                        <tr>
                                            <th>{{ trans('cruds.broker.fields.name') }}</th>
                                            <td>
                                                <a href="{{ route('admin.brokers.show', $client->broker) }}">
                                                    {{ $client->broker->name }}
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans('cruds.broker.fields.phone') }}</th>
                                            <td>{{ $client->broker->phone }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans('cruds.broker.fields.email') }}</th>
                                            <td>{{ $client->broker->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ trans('cruds.broker.fields.status') }}</th>
                                            <td>{{ App\Models\Broker::STATUS_SELECT[$client->broker->status] ?? '' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">{{ trans('cruds.client.claims_stats') }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="text-center">
                                        <h3 class="mb-0">{{ $client->claims->count() }}</h3>
                                        <small class="text-muted">{{ trans('cruds.client.total_claims') }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4 text-center">
                                    <h5 class="mb-0 text-warning">{{ $client->claims->where('status', 'submitted')->count() + $client->claims->where('status', 'under_review')->count() }}</h5>
                                    <small class="text-muted">{{ trans('cruds.client.pending') }}</small>
                                </div>
                                <div class="col-4 text-center">
                                    <h5 class="mb-0 text-success">{{ $client->claims->where('status', 'approved')->count() + $client->claims->where('status', 'partially_approved')->count() }}</h5>
                                    <small class="text-muted">{{ trans('cruds.client.approved') }}</small>
                                </div>
                                <div class="col-4 text-center">
                                    <h5 class="mb-0 text-danger">{{ $client->claims->where('status', 'rejected')->count() }}</h5>
                                    <small class="text-muted">{{ trans('cruds.client.rejected') }}</small>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-12 text-center">
                                    <h5 class="mb-0 text-dark">{{ $client->claims->where('status', 'paid')->count() }}</h5>
                                    <small class="text-muted">{{ trans('cruds.client.paid') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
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
                                @forelse($client->claims as $claim)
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

            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.clients.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection
