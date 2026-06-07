@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.broker.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-success" href="{{ route('admin.organization-users.index', ['brokers', $broker]) }}">
                    Manage Users
                </a>
                <a class="btn btn-warning" href="{{ route('admin.module-roles.index', ['brokers', $broker]) }}">
                    Manage Roles
                </a>
                <a class="btn btn-default" href="{{ route('admin.brokers.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.id') }}
                        </th>
                        <td>
                            <span class="font-monospace">{{ $broker->uuid }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.broker_type') }}
                        </th>
                        <td>
                            {{ App\Models\Broker::BROKER_TYPE_SELECT[$broker->broker_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.name') }}
                        </th>
                        <td>
                            {{ $broker->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.company_name') }}
                        </th>
                        <td>
                            {{ $broker->company_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.registration_number') }}
                        </th>
                        <td>
                            {{ $broker->registration_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.national_id') }}
                        </th>
                        <td>
                            {{ $broker->national_id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.phone') }}
                        </th>
                        <td>
                            {{ $broker->phone }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.email') }}
                        </th>
                        <td>
                            {{ $broker->email }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.address') }}
                        </th>
                        <td>
                            {{ $broker->address }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.district') }}
                        </th>
                        <td>
                            {{ $broker->district }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.city') }}
                        </th>
                        <td>
                            {{ $broker->city }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\Broker::STATUS_SELECT[$broker->status] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.broker.fields.notes') }}
                        </th>
                        <td>
                            {{ $broker->notes }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.brokers.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        {{ trans('cruds.broker.relations.users') }}
    </div>

    <div class="card-body">
        @if($broker->users->count())
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>{{ trans('cruds.user.fields.id') }}</th>
                            <th>{{ trans('cruds.user.fields.name') }}</th>
                            <th>{{ trans('cruds.user.fields.email') }}</th>
                            <th>{{ trans('cruds.user.fields.phonenumber') }}</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($broker->users as $user)
                            <tr>
                                <td><span class="font-monospace small">{{ $user->uuid }}</span></td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phonenumber }}</td>
                                <td>
                                    @can('user_show')
                                        <a class="btn btn-xs btn-primary" href="{{ route('admin.users.show', $user) }}">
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

<div class="card">
    <div class="card-header">
        {{ trans('cruds.broker.relations.recent_clients') }}
    </div>

    <div class="card-body">
        @if($broker->clients->count())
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
                        @foreach($broker->clients->take(10) as $client)
                            <tr>
                                <td><span class="font-monospace small">{{ $client->uuid }}</span></td>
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

<div class="form-group">
    @can('broker_edit')
        <a class="btn btn-info" href="{{ route('admin.brokers.edit', $broker) }}">
            {{ trans('global.edit') }}
        </a>
    @endcan
    @can('broker_show')
        <a class="btn btn-success" href="{{ route('admin.brokers.manageUsers', $broker) }}">
            {{ trans('global.manage_users') }}
        </a>
    @endcan
</div>



@endsection
