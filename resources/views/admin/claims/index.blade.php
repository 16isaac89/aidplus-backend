@extends('layouts.admin')

@section('content')
<x-ui.page-header
    title="{{ trans('cruds.claim.title_singular') }} {{ trans('global.list') }}"
    subtitle="Review, filter, and progress claims through the operational workflow."
>
    <x-slot name="actions">
        @can('claim_create')
            <a class="btn btn-primary" href="{{ route('admin.claims.create') }}">
                <i class="fas fa-plus me-2"></i>{{ trans('global.add') }} {{ trans('cruds.claim.title_singular') }}
            </a>
        @endcan
    </x-slot>
</x-ui.page-header>

<div class="card aidplus-surface mb-4">
    <div class="card-header">
        <div>
            <h2 class="h5 mb-1">Filters</h2>
            <div class="text-muted small">Search by provider, client, status, and date window.</div>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.claims.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.claim_number') }}</label>
                <input type="text" class="form-control" name="claim_number" id="claim_number" value="{{ request('claim_number', '') }}" placeholder="{{ trans('cruds.claim.fields.claim_number') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.service_provider') }}</label>
                <select class="form-select select2" name="service_provider_id" id="service_provider_id">
                    <option value="">{{ trans('global.all') }}</option>
                    @foreach($serviceProviders as $provider)
                        <option value="{{ $provider->id }}" {{ request('service_provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.client') }}</label>
                <select class="form-select select2" name="client_id" id="client_id">
                    <option value="">{{ trans('global.all') }}</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>{{ $client->display_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.broker') }}</label>
                <select class="form-select select2" name="broker_id" id="broker_id">
                    <option value="">{{ trans('global.all') }}</option>
                    @foreach($brokers as $broker)
                        <option value="{{ $broker->id }}" {{ request('broker_id') == $broker->id ? 'selected' : '' }}>{{ $broker->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.status') }}</label>
                <select class="form-select" name="status" id="status">
                    <option value="">{{ trans('global.all') }}</option>
                    @foreach(App\Models\Claim::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.service_date') }} {{ trans('global.from') }}</label>
                <input type="date" class="form-control" name="service_date_from" id="service_date_from" value="{{ request('service_date_from', '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.service_date') }} {{ trans('global.to') }}</label>
                <input type="date" class="form-control" name="service_date_to" id="service_date_to" value="{{ request('service_date_to', '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.claim_date') }} {{ trans('global.from') }}</label>
                <input type="date" class="form-control" name="claim_date_from" id="claim_date_from" value="{{ request('claim_date_from', '') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ trans('cruds.claim.fields.claim_date') }} {{ trans('global.to') }}</label>
                <input type="date" class="form-control" name="claim_date_to" id="claim_date_to" value="{{ request('claim_date_to', '') }}">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2 pt-1">
                <button type="submit" class="btn btn-primary">{{ trans('global.filter') }}</button>
                <a href="{{ route('admin.claims.index') }}" class="btn btn-outline-secondary">{{ trans('global.reset') }}</a>
            </div>
        </form>
    </div>
</div>

<div class="card aidplus-surface">
    <div class="card-header">
        <div>
            <h2 class="h5 mb-1">{{ trans('cruds.claim.title_singular') }} results</h2>
            <div class="text-muted small">{{ $claims->count() }} records on the current page.</div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive aidplus-table-shell">
            <table class="table table-hover align-middle datatable datatable-Claim aidplus-table">
                <thead>
                    <tr>
                        <th width="10"></th>
                        <th>{{ trans('cruds.claim.fields.claim_number') }}</th>
                        <th>{{ trans('cruds.claim.fields.service_provider') }}</th>
                        <th>{{ trans('cruds.claim.fields.client') }}</th>
                        <th>{{ trans('cruds.claim.fields.amount_claimed') }}</th>
                        <th>{{ trans('cruds.claim.fields.status') }}</th>
                        <th>{{ trans('cruds.claim.fields.service_date') }}</th>
                        <th class="text-end">&nbsp;</th>
                    </tr>
                    <tr class="aidplus-table-filters">
                        <td></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\Claim::STATUS_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td></td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($claims as $key => $claim)
                        <tr data-entry-id="{{ $claim->id }}">
                            <td></td>
                            <td class="fw-semibold">{{ $claim->claim_number ?? '' }}</td>
                            <td>{{ $claim->serviceProvider->name ?? '' }}</td>
                            <td>{{ $claim->client->display_name ?? '' }}</td>
                            <td>{{ number_format($claim->amount_claimed, 2) ?? '' }}</td>
                            <td><x-ui.status-badge :status="$claim->status" /></td>
                            <td>{{ $claim->service_date ?? '' }}</td>
                            <td class="text-end">
                                @can('claim_show')
                                    <a class="btn btn-xs btn-outline-secondary" href="{{ route('admin.claims.show', $claim) }}">{{ trans('global.view') }}</a>
                                @endcan

                                @can('claim_edit')
                                    @if($claim->status === 'draft' || $claim->status === 'rejected')
                                        <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.claims.edit', $claim) }}">{{ trans('global.edit') }}</a>
                                    @endif
                                @endcan

                                @can('claim_submit')
                                    @if($claim->status === 'draft')
                                        <form action="{{ route('admin.claims.submit', $claim) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-success" onclick="return confirm('{{ trans('global.areYouSure') }}')">{{ trans('global.submit') }}</button>
                                        </form>
                                    @endif
                                @endcan

                                @can('claim_delete')
                                    <form action="{{ route('admin.claims.destroy', $claim) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ trans('global.areYouSure') }}');">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-outline-danger" value="{{ trans('global.delete') }}">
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
