@extends('layouts.admin')
@section('content')
@can('claim_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.claims.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.claim.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.claim.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <form method="GET" action="{{ route('admin.claims.index') }}" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="claim_number">{{ trans('cruds.claim.fields.claim_number') }}</label>
                        <input type="text" class="form-control" name="claim_number" id="claim_number" value="{{ request('claim_number', '') }}" placeholder="{{ trans('cruds.claim.fields.claim_number') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="service_provider_id">{{ trans('cruds.claim.fields.service_provider') }}</label>
                        <select class="form-control select2" name="service_provider_id" id="service_provider_id">
                            <option value="">{{ trans('global.all') }}</option>
                            @foreach($serviceProviders as $provider)
                                <option value="{{ $provider->id }}" {{ request('service_provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="client_id">{{ trans('cruds.claim.fields.client') }}</label>
                        <select class="form-control select2" name="client_id" id="client_id">
                            <option value="">{{ trans('global.all') }}</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="broker_id">{{ trans('cruds.claim.fields.broker') }}</label>
                        <select class="form-control select2" name="broker_id" id="broker_id">
                            <option value="">{{ trans('global.all') }}</option>
                            @foreach($brokers as $broker)
                                <option value="{{ $broker->id }}" {{ request('broker_id') == $broker->id ? 'selected' : '' }}>{{ $broker->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="status">{{ trans('cruds.claim.fields.status') }}</label>
                        <select class="form-control" name="status" id="status">
                            <option value="">{{ trans('global.all') }}</option>
                            @foreach(App\Models\Claim::STATUS_SELECT as $key => $label)
                                <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="service_date_from">{{ trans('cruds.claim.fields.service_date') }} {{ trans('global.from') }}</label>
                        <input type="date" class="form-control" name="service_date_from" id="service_date_from" value="{{ request('service_date_from', '') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="service_date_to">{{ trans('cruds.claim.fields.service_date') }} {{ trans('global.to') }}</label>
                        <input type="date" class="form-control" name="service_date_to" id="service_date_to" value="{{ request('service_date_to', '') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="claim_date_from">{{ trans('cruds.claim.fields.claim_date') }} {{ trans('global.from') }}</label>
                        <input type="date" class="form-control" name="claim_date_from" id="claim_date_from" value="{{ request('claim_date_from', '') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="claim_date_to">{{ trans('cruds.claim.fields.claim_date') }} {{ trans('global.to') }}</label>
                        <input type="date" class="form-control" name="claim_date_to" id="claim_date_to" value="{{ request('claim_date_to', '') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">{{ trans('global.filter') }}</button>
                    <a href="{{ route('admin.claims.index') }}" class="btn btn-default">{{ trans('global.reset') }}</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-Claim">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.claim_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.service_provider') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.client') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.amount_claimed') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.status') }}
                        </th>
                        <th>
                            {{ trans('cruds.claim.fields.service_date') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                    <tr>
                        <td>
                        </td>
                        <td>
                            <input class="search" type="text" placeholder="{{ trans('global.search') }}">
                        </td>
                        <td>
                            <input class="search" type="text" placeholder="{{ trans('global.search') }}">
                        </td>
                        <td>
                            <input class="search" type="text" placeholder="{{ trans('global.search') }}">
                        </td>
                        <td>
                            <input class="search" type="text" placeholder="{{ trans('global.search') }}">
                        </td>
                        <td>
                            <select class="search" strict="true">
                                <option value>{{ trans('global.all') }}</option>
                                @foreach(App\Models\Claim::STATUS_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input class="search" type="text" placeholder="{{ trans('global.search') }}">
                        </td>
                        <td>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($claims as $key => $claim)
                        <tr data-entry-id="{{ $claim->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $claim->claim_number ?? '' }}
                            </td>
                            <td>
                                {{ $claim->serviceProvider->name ?? '' }}
                            </td>
                            <td>
                                {{ $claim->client->display_name ?? '' }}
                            </td>
                            <td>
                                {{ number_format($claim->amount_claimed, 2) ?? '' }}
                            </td>
                            <td>
                                <span class="badge {{ $claim->status_badge }}">
                                    {{ App\Models\Claim::STATUS_SELECT[$claim->status] ?? '' }}
                                </span>
                            </td>
                            <td>
                                {{ $claim->service_date ?? '' }}
                            </td>
                            <td>
                                @can('claim_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.claims.show', $claim) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('claim_edit')
                                    @if($claim->status === 'draft' || $claim->status === 'rejected')
                                        <a class="btn btn-xs btn-info" href="{{ route('admin.claims.edit', $claim) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endif
                                @endcan

                                @can('claim_submit')
                                    @if($claim->status === 'draft')
                                        <form action="{{ route('admin.claims.submit', $claim) }}" method="POST" style="display:inline">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-success" onclick="return confirm('{{ trans('global.areYouSure') }}')">
                                                {{ trans('global.submit') }}
                                            </button>
                                        </form>
                                    @endif
                                @endcan

                                @can('claim_delete')
                                    <form action="{{ route('admin.claims.destroy', $claim) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                    </form>
                                @endcan

                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('claim_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.claims.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
          return $(entry).data('entry-id')
      });

      if (ids.length === 0) {
        alert('{{ trans('global.datatables.zero_selected') }}')

        return
      }

      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }})
          .done(function () { location.reload() })
      }
    }
  }
  dtButtons.push(deleteButton)
@endcan

  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'asc' ]],
    pageLength: 100,
  });
  let table = $('.datatable-Claim:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
let visibleColumnsIndexes = null;
$('.datatable thead').on('input', '.search', function () {
      let strict = $(this).attr('strict') || false
      let value = strict && this.value ? "^" + this.value + "$" : this.value

      let index = $(this).parent().index()
      if (visibleColumnsIndexes !== null) {
        index = visibleColumnsIndexes[index]
      }

      table
        .column(index)
        .search(value, strict)
        .draw()
  });
table.on('column-visibility.dt', function(e, settings, column, state) {
      visibleColumnsIndexes = []
      table.columns(":visible").every(function(colIdx) {
          visibleColumnsIndexes.push(colIdx);
      });
  })
})

</script>
@endsection
