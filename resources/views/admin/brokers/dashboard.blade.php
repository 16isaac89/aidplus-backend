@extends('layouts.admin')
@section('content')

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.broker.dashboard.total_clients') }}</h5>
                <h2 class="card-text">{{ $totalClients }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.broker.dashboard.active_clients') }}</h5>
                <h2 class="card-text">{{ $activeClients }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.broker.dashboard.total_claims') }}</h5>
                <h2 class="card-text">{{ $totalClaims }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.broker.dashboard.recent_claims_activity') }}</h5>
                <h2 class="card-text">{{ $recentClaimsCount }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                {{ trans('cruds.broker.dashboard.recent_clients') }}
            </div>

            <div class="card-body">
                @if($recentClients->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>{{ trans('cruds.client.fields.id') }}</th>
                                    <th>{{ trans('cruds.client.fields.name') }}</th>
                                    <th>{{ trans('cruds.client.fields.phone') }}</th>
                                    <th>{{ trans('cruds.client.fields.email') }}</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentClients as $client)
                                    <tr>
                                        <td>{{ $client->id }}</td>
                                        <td>{{ $client->name ?? '' }}</td>
                                        <td>{{ $client->phone ?? '' }}</td>
                                        <td>{{ $client->email ?? '' }}</td>
                                        <td>
                                            @can('client_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('admin.clients.show', $client) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>{{ trans('global.no_results') }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                {{ trans('cruds.broker.dashboard.recent_claims') }}
            </div>

            <div class="card-body">
                @if($recentClaims->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>{{ trans('cruds.claim.fields.id') }}</th>
                                    <th>{{ trans('cruds.claim.fields.client') }}</th>
                                    <th>{{ trans('cruds.claim.fields.claim_number') }}</th>
                                    <th>{{ trans('cruds.claim.fields.status') }}</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentClaims as $claim)
                                    <tr>
                                        <td>{{ $claim->id }}</td>
                                        <td>{{ $claim->client->name ?? '' }}</td>
                                        <td>{{ $claim->claim_number ?? '' }}</td>
                                        <td>{{ $claim->status ?? '' }}</td>
                                        <td>
                                            @can('claim_show')
                                                <a class="btn btn-xs btn-primary" href="{{ route('admin.claims.show', $claim) }}">
                                                    {{ trans('global.view') }}
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>{{ trans('global.no_results') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
