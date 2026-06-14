@extends('layouts.admin')

@section('content')
<x-ui.page-header
    title="{{ trans('cruds.serviceProvider.title_singular') }} {{ trans('global.list') }}"
    subtitle="Maintain provider records, ownership models, and operational access."
>
    <x-slot name="actions">
        @can('service_provider_create')
            <a class="btn btn-primary" href="{{ route('admin.service-providers.create') }}">
                <i class="fas fa-plus me-2"></i>{{ trans('global.add') }} {{ trans('cruds.serviceProvider.title_singular') }}
            </a>
        @endcan
    </x-slot>
</x-ui.page-header>

<div class="card aidplus-surface">
    <div class="card-header">
        <div>
            <h2 class="h5 mb-1">{{ trans('cruds.serviceProvider.title_singular') }} directory</h2>
            <div class="text-muted small">{{ $serviceProviders->count() }} records on this page.</div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive aidplus-table-shell">
            <table class="table table-hover align-middle datatable datatable-ServiceProvider aidplus-table">
                <thead>
                    <tr>
                        <th width="10"></th>
                        <th>{{ trans('cruds.serviceProvider.fields.id') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.name') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.provider_type') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.ownership_type') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.registration_number') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.phone') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.email') }}</th>
                        <th>{{ trans('cruds.serviceProvider.fields.status') }}</th>
                        <th class="text-end">&nbsp;</th>
                    </tr>
                    <tr class="aidplus-table-filters">
                        <td></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\ServiceProvider::PROVIDER_TYPE_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT as $key => $item)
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
                                @foreach(App\Models\ServiceProvider::STATUS_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td></td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($serviceProviders as $key => $serviceProvider)
                        <tr data-entry-id="{{ $serviceProvider->id }}">
                            <td></td>
                            <td><span class="font-monospace small">{{ $serviceProvider->uuid ?? '' }}</span></td>
                            <td><div class="fw-semibold">{{ $serviceProvider->name ?? '' }}</div></td>
                            <td>{{ App\Models\ServiceProvider::PROVIDER_TYPE_SELECT[$serviceProvider->provider_type] ?? '' }}</td>
                            <td>{{ App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT[$serviceProvider->ownership_type] ?? '' }}</td>
                            <td>{{ $serviceProvider->registration_number ?? '' }}</td>
                            <td>{{ $serviceProvider->phone ?? '' }}</td>
                            <td>{{ $serviceProvider->email ?? '' }}</td>
                            <td><x-ui.status-badge :status="$serviceProvider->status" /></td>
                            <td class="text-end">
                                @can('service_provider_show')
                                    <a class="btn btn-xs btn-outline-secondary" href="{{ route('admin.service-providers.show', $serviceProvider) }}">{{ trans('global.view') }}</a>
                                @endcan
                                <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.organization-users.index', ['service-providers', $serviceProvider]) }}">Access</a>

                                @can('service_provider_edit')
                                    <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.service-providers.edit', $serviceProvider) }}">{{ trans('global.edit') }}</a>
                                @endcan

                                @can('service_provider_delete')
                                    <form action="{{ route('admin.service-providers.destroy', $serviceProvider) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ trans('global.areYouSure') }}');">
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
@can('service_provider_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.service-providers.massDestroy') }}",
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
  let table = $('.datatable-ServiceProvider:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
@can('service_provider_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.service-providers.massDestroy') }}",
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
  let table = $('.datatable-ServiceProvider:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
