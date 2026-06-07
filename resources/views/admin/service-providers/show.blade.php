@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('cruds.serviceProvider.title_singular') }} {{ trans('global.profile') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.service-providers.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.id') }}
                        </th>
                        <td>
                            <span class="font-monospace">{{ $serviceProvider->uuid }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.name') }}
                        </th>
                        <td>
                            {{ $serviceProvider->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.provider_type') }}
                        </th>
                        <td>
                            {{ App\Models\ServiceProvider::PROVIDER_TYPE_SELECT[$serviceProvider->provider_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.ownership_type') }}
                        </th>
                        <td>
                            {{ App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT[$serviceProvider->ownership_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.registration_number') }}
                        </th>
                        <td>
                            {{ $serviceProvider->registration_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.phone') }}
                        </th>
                        <td>
                            {{ $serviceProvider->phone }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.email') }}
                        </th>
                        <td>
                            {{ $serviceProvider->email }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.address') }}
                        </th>
                        <td>
                            {{ $serviceProvider->address }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.district') }}
                        </th>
                        <td>
                            {{ $serviceProvider->district }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.city') }}
                        </th>
                        <td>
                            {{ $serviceProvider->city }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\ServiceProvider::STATUS_SELECT[$serviceProvider->status] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.serviceProvider.fields.notes') }}
                        </th>
                        <td>
                            {{ $serviceProvider->notes }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('global.created_at') }}
                        </th>
                        <td>
                            {{ $serviceProvider->created_at }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('global.updated_at') }}
                        </th>
                        <td>
                            {{ $serviceProvider->updated_at }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="form-group">
                @can('service_provider_edit')
                    <a class="btn btn-info" href="{{ route('admin.service-providers.edit', $serviceProvider) }}">
                        {{ trans('global.edit') }}
                    </a>
                @endcan
                <a class="btn btn-success" href="{{ route('admin.organization-users.index', ['service-providers', $serviceProvider]) }}">
                    Manage Users
                </a>
                <a class="btn btn-warning" href="{{ route('admin.module-roles.index', ['service-providers', $serviceProvider]) }}">
                    Manage Roles
                </a>
                <a class="btn btn-dark" href="{{ route('admin.wallets.show', $serviceProvider) }}">
                    View Wallet
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        {{ trans('cruds.user.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>
                            {{ trans('cruds.user.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.user.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.user.fields.email') }}
                        </th>
                        <th>
                            {{ trans('cruds.user.fields.status') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceProvider->users as $user)
                        <tr>
                            <td>
                                <span class="font-monospace small">{{ $user->uuid }}</span>
                            </td>
                            <td>
                                {{ $user->name }}
                            </td>
                            <td>
                                {{ $user->email }}
                            </td>
                            <td>
                                {{ App\Models\User::STATUS_SELECT[$user->status] ?? '' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                {{ trans('global.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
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
                    @forelse($serviceProvider->claims->take(10) as $claim)
                        <tr>
                            <td>
                                <span class="font-monospace small">{{ $claim->uuid }}</span>
                            </td>
                            <td>
                                {{ $claim->claim_number }}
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
                            <td colspan="6">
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
