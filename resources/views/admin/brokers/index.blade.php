@extends('layouts.admin')
@section('content')
@can('broker_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.brokers.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.broker.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.broker.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-Broker">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.name') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.company_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.broker_type') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.registration_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.phone') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.email') }}
                        </th>
                        <th>
                            {{ trans('cruds.broker.fields.status') }}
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
                            <select class="search" strict="true">
                                <option value>{{ trans('global.all') }}</option>
                                @foreach(App\Models\Broker::BROKER_TYPE_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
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
                                @foreach(App\Models\Broker::STATUS_SELECT as $key => $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                        </td>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brokers as $key => $broker)
                        <tr data-entry-id="{{ $broker->id }}">
                            <td>

                            </td>
                            <td>
                            <span class="font-monospace small">{{ $broker->uuid ?? '' }}</span>
                            </td>
                            <td>
                                {{ $broker->name ?? '' }}
                            </td>
                            <td>
                                {{ $broker->company_name ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\Broker::BROKER_TYPE_SELECT[$broker->broker_type] ?? '' }}
                            </td>
                            <td>
                                {{ $broker->registration_number ?? '' }}
                            </td>
                            <td>
                                {{ $broker->phone ?? '' }}
                            </td>
                            <td>
                                {{ $broker->email ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\Broker::STATUS_SELECT[$broker->status] ?? '' }}
                            </td>
                            <td>
                                @can('broker_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.brokers.show', $broker) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan
                                <a class="btn btn-xs btn-warning" href="{{ route('admin.organization-users.index', ['brokers', $broker]) }}">
                                    Access
                                </a>

                                @can('broker_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.brokers.edit', $broker) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('broker_delete')
                                    <form action="{{ route('admin.brokers.destroy', $broker) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
@can('broker_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.brokers.massDestroy') }}",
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
  let table = $('.datatable-Broker:not(.ajaxTable)').DataTable({ buttons: dtButtons })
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
