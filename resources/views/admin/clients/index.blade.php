@extends('layouts.admin')

@section('content')
<x-ui.page-header
    title="{{ trans('cruds.client.title_singular') }} {{ trans('global.list') }}"
    subtitle="Track client records, classification, and channel ownership."
>
    <x-slot name="actions">
        @can('client_create')
            <a class="btn btn-primary" href="{{ route('admin.clients.create') }}">
                <i class="fas fa-plus me-2"></i>{{ trans('global.add') }} {{ trans('cruds.client.title_singular') }}
            </a>
        @endcan
    </x-slot>
</x-ui.page-header>

<div class="card aidplus-surface">
    <div class="card-header">
        <div>
            <h2 class="h5 mb-1">{{ trans('cruds.client.title_singular') }} directory</h2>
            <div class="text-muted small">{{ $clients->count() }} records on this page.</div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive aidplus-table-shell">
            <table class="table table-hover align-middle datatable datatable-Client aidplus-table">
                <thead>
                    <tr>
                        <th width="10"></th>
                        <th>{{ trans('cruds.client.fields.id') }}</th>
                        <th>{{ trans('cruds.client.fields.name') }}</th>
                        <th>{{ trans('cruds.client.fields.client_type') }}</th>
                        <th>{{ trans('cruds.client.fields.phone') }}</th>
                        <th>{{ trans('cruds.client.fields.email') }}</th>
                        <th>{{ trans('cruds.client.fields.broker') }}</th>
                        <th>{{ trans('cruds.client.fields.status') }}</th>
                        <th class="text-end">&nbsp;</th>
                    </tr>
                    <tr class="aidplus-table-filters">
                        <td></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\Client::CLIENT_TYPE_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\Client::STATUS_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td></td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($clients as $key => $client)
                        <tr data-entry-id="{{ $client->id }}">
                            <td></td>
                            <td><span class="font-monospace small">{{ $client->uuid ?? '' }}</span></td>
                            <td>
                                <div class="fw-semibold">{{ $client->display_name ?? '' }}</div>
                            </td>
                            <td>{{ App\Models\Client::CLIENT_TYPE_SELECT[$client->client_type] ?? '' }}</td>
                            <td>{{ $client->phone ?? '' }}</td>
                            <td>{{ $client->email ?? '' }}</td>
                            <td>{{ $client->broker->name ?? '' }}</td>
                            <td><x-ui.status-badge :status="$client->status" /></td>
                            <td class="text-end">
                                @can('client_show')
                                    <a class="btn btn-xs btn-outline-secondary" href="{{ route('admin.clients.show', $client) }}">{{ trans('global.view') }}</a>
                                @endcan
                                <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.organization-users.index', ['clients', $client]) }}">Access</a>

                                @can('client_edit')
                                    <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.clients.edit', $client) }}">{{ trans('global.edit') }}</a>
                                @endcan

                                @can('client_delete')
                                    <form action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ trans('global.areYouSure') }}');">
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
@can('client_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.clients.massDestroy') }}",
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
  let table = $('.datatable-Client:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('client_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.clients.massDestroy') }}",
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
  let table = $('.datatable-Client:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
