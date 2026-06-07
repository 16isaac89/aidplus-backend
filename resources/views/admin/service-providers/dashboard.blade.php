@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('cruds.serviceProvider.title_singular') }} {{ trans('global.dashboard') }}
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.total_claims') }}</h5>
                <h2 class="card-text">{{ $totalClaims }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.pending') }}</h5>
                <h2 class="card-text">{{ $pendingClaims }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.approved') }}</h5>
                <h2 class="card-text">{{ $approvedClaims }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.rejected') }}</h5>
                <h2 class="card-text">{{ $rejectedClaims }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row" style="margin-top: 10px;">
    <div class="col-lg-6 col-md-6">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.paid') }}</h5>
                <h2 class="card-text">{{ $paidClaims }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row" style="margin-top: 10px;">
    <div class="col-lg-6 col-md-6">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.total_claimed_amount') }}</h5>
                <h2 class="card-text">{{ number_format($totalClaimedAmount, 2) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6">
        <div class="card text-white bg-secondary">
            <div class="card-body">
                <h5 class="card-title">{{ trans('cruds.claim.total_approved_amount') }}</h5>
                <h2 class="card-text">{{ number_format($totalApprovedAmount, 2) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 10px;">
    <div class="card-header">
        {{ trans('cruds.claim.title_singular') }} {{ trans('global.recent_list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.claim_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.client') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.service_date') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.amount_claimed') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.amount_approved') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.status') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentClaims as $claim)
                        <tr>
                            <td>
                                {{ $claim->id }}
                            </td>
                            <td>
                                {{ $claim->claim_number }}
                            </td>
                            <td>
                                {{ $claim->client->name ?? '' }}
                            </td>
                            <td>
                                {{ $claim->service_date }}
                            </td>
                            <td>
                                {{ $claim->amount_claimed }}
                            </td>
                            <td>
                                {{ $claim->amount_approved }}
                            </td>
                            <td>
                                <span class="badge {{ $claim->status_badge }}">{{ ucfirst(str_replace('_', ' ', $claim->status)) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                {{ trans('global.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@section('scripts')

@endsection
