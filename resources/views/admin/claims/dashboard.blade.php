@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('cruds.claim.dashboard.title') }}
    </div>

    <div class="card-body">
        {{-- Stats Row --}}
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-secondary"><i class="fas fa-file-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans('cruds.claim.dashboard.total_claims') }}</span>
                        <span class="info-box-number">{{ $stats['total'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-secondary"><i class="fas fa-pencil-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['draft'] }}</span>
                        <span class="info-box-number">{{ $stats['draft'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-info"><i class="fas fa-paper-plane"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['submitted'] }}</span>
                        <span class="info-box-number">{{ $stats['submitted'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-warning"><i class="fas fa-search"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['under_review'] }}</span>
                        <span class="info-box-number">{{ $stats['under_review'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['approved'] }}</span>
                        <span class="info-box-number">{{ $stats['approved'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-primary"><i class="fas fa-check-double"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['partially_approved'] }}</span>
                        <span class="info-box-number">{{ $stats['partially_approved'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-danger"><i class="fas fa-times-circle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['rejected'] }}</span>
                        <span class="info-box-number">{{ $stats['rejected'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box">
                    <span class="info-box-icon bg-dark"><i class="fas fa-money-bill-wave"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">{{ App\Models\Claim::STATUS_SELECT['paid'] }}</span>
                        <span class="info-box-number">{{ $stats['paid'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Amount Row --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ number_format($amounts['total_claimed'], 2) }}</h3>
                        <p>{{ trans('cruds.claim.dashboard.total_amount_claimed') }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ number_format($amounts['total_approved'], 2) }}</h3>
                        <p>{{ trans('cruds.claim.dashboard.total_amount_approved') }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ number_format($amounts['total_paid'], 2) }}</h3>
                        <p>{{ trans('cruds.claim.dashboard.total_amount_paid') }}</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-money-check-alt"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Claims Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ trans('cruds.claim.dashboard.recent_claims') }}</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>{{ trans('cruds.claim.fields.claim_number') }}</th>
                            <th>{{ trans('cruds.claim.fields.service_provider') }}</th>
                            <th>{{ trans('cruds.claim.fields.client') }}</th>
                            <th>{{ trans('cruds.claim.fields.amount_claimed') }}</th>
                            <th>{{ trans('cruds.claim.fields.status') }}</th>
                            <th>{{ trans('cruds.claim.fields.service_date') }}</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentClaims as $claim)
                            <tr>
                                <td>{{ $claim->claim_number }}</td>
                                <td>{{ $claim->serviceProvider->name ?? '' }}</td>
                                <td>{{ $claim->client->display_name ?? '' }}</td>
                                <td>{{ number_format($claim->amount_claimed, 2) }}</td>
                                <td>
                                    <span class="badge {{ $claim->status_badge }}">
                                        {{ App\Models\Claim::STATUS_SELECT[$claim->status] ?? '' }}
                                    </span>
                                </td>
                                <td>{{ $claim->service_date ?? '' }}</td>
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
        </div>
    </div>
</div>

@endsection
