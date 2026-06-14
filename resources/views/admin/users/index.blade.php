@extends('layouts.admin')

@section('content')
<x-ui.page-header
    title="{{ trans('cruds.user.title_singular') }} {{ trans('global.list') }}"
    subtitle="Manage portal users, roles, and account status."
>
    <x-slot name="actions">
        @can('user_create')
            <a class="btn btn-primary" href="{{ route('admin.users.create') }}">
                <i class="fas fa-plus me-2"></i>{{ trans('global.add') }} {{ trans('cruds.user.title_singular') }}
            </a>
            <button class="btn btn-outline-secondary" data-toggle="modal" data-target="#csvImportModal">
                <i class="fas fa-file-import me-2"></i>{{ trans('global.app_csvImport') }}
            </button>
        @endcan
    </x-slot>
</x-ui.page-header>

@include('csvImport.modal', ['model' => 'User', 'route' => 'admin.users.parseCsvImport'])

<div class="card aidplus-surface">
    <div class="card-header">
        <div>
            <h2 class="h5 mb-1">{{ trans('cruds.user.title_singular') }} directory</h2>
            <div class="text-muted small">{{ $users->count() }} records on this page.</div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive aidplus-table-shell">
            <table class="table table-hover align-middle datatable datatable-User aidplus-table">
                <thead>
                    <tr>
                        <th width="10"></th>
                        <th>{{ trans('cruds.user.fields.id') }}</th>
                        <th>{{ trans('cruds.user.fields.name') }}</th>
                        <th>{{ trans('cruds.user.fields.second_name') }}</th>
                        <th>{{ trans('cruds.user.fields.email') }}</th>
                        <th>{{ trans('cruds.user.fields.email_verified_at') }}</th>
                        <th>{{ trans('cruds.user.fields.roles') }}</th>
                        <th>{{ trans('cruds.user.fields.username') }}</th>
                        <th>{{ trans('cruds.user.fields.phonenumber') }}</th>
                        <th>{{ trans('cruds.user.fields.status') }}</th>
                        <th>{{ trans('cruds.user.fields.type') }}</th>
                        <th>{{ trans('cruds.user.fields.picture') }}</th>
                        <th class="text-end">&nbsp;</th>
                    </tr>
                    <tr class="aidplus-table-filters">
                        <td></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td>
                            <select class="search form-select form-select-sm">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach($roles as $key => $item)
                                    <option value="{{ $item->title }}">{{ $item->title }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td><input class="search form-control form-control-sm" type="text" placeholder="{{ trans('global.search') }}"></td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\User::STATUS_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select class="search form-select form-select-sm" strict="true">
                                <option value="">{{ trans('global.all') }}</option>
                                @foreach(App\Models\User::TYPE_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td></td>
                        <td></td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $key => $user)
                        <tr data-entry-id="{{ $user->id }}">
                            <td></td>
                            <td><span class="font-monospace small">{{ $user->uuid ?? '' }}</span></td>
                            <td><div class="fw-semibold">{{ $user->name ?? '' }}</div></td>
                            <td>{{ $user->second_name ?? '' }}</td>
                            <td>{{ $user->email ?? '' }}</td>
                            <td>{{ $user->email_verified_at ?? '' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($user->roles as $key => $item)
                                        <span class="aidplus-status-badge tone-info">{{ $item->title }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>{{ $user->username ?? '' }}</td>
                            <td>{{ $user->phonenumber ?? '' }}</td>
                            <td><x-ui.status-badge :status="$user->status" /></td>
                            <td>{{ App\Models\User::TYPE_SELECT[$user->type] ?? '' }}</td>
                            <td>
                                @if($user->picture)
                                    <a href="{{ $user->picture->getUrl() }}" target="_blank" class="d-inline-flex">
                                        <img class="rounded-3" src="{{ $user->picture->getUrl('thumb') }}" alt="{{ $user->name }}">
                                    </a>
                                @endif
                            </td>
                            <td class="text-end">
                                @can('user_show')
                                    <a class="btn btn-xs btn-outline-secondary" href="{{ route('admin.users.show', $user) }}">{{ trans('global.view') }}</a>
                                @endcan

                                @can('user_edit')
                                    <a class="btn btn-xs btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">{{ trans('global.edit') }}</a>
                                @endcan

                                @can('user_delete')
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ trans('global.areYouSure') }}');">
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
@can('user_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.users.massDestroy') }}",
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
  let table = $('.datatable-User:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
@can('user_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.users.massDestroy') }}",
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
  let table = $('.datatable-User:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
