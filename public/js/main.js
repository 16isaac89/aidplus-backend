document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-toggle]').forEach((element) => {
    element.setAttribute('data-bs-toggle', element.getAttribute('data-toggle'))
  })

  document.querySelectorAll('[data-target]').forEach((element) => {
    element.setAttribute('data-bs-target', element.getAttribute('data-target'))
  })

  document.querySelectorAll('[data-dismiss]').forEach((element) => {
    element.setAttribute('data-bs-dismiss', element.getAttribute('data-dismiss'))
  })
})

$(function () {
  window._token = $('meta[name="csrf-token"]').attr('content')

  if ($.fn.select2) {
    $('.select2').select2()
  }

  const globalSearchUrl = $('.aidplus-search-shell').data('global-search-url') || '/admin/global-search'

  if ($.fn.select2) {
    $('.searchable-field').select2({
      minimumInputLength: 3,
      ajax: {
        url: globalSearchUrl,
        dataType: 'json',
        delay: 200,
        data: function (params) {
          return { search: params.term }
        },
        processResults: function (data) {
          return { results: data.map((item) => ({ id: item.url || item.id, text: item.title || item.name || item.text || item.id, url: item.url || '#' })) }
        }
      }
    }).on('select2:select', function (event) {
      const selection = event.params.data
      if (selection.url) {
        window.location.href = selection.url
      }
    })
  }

  if ($.fn.dataTable) {
    $.extend(true, $.fn.dataTable.defaults, {
      autoWidth: false,
      responsive: true,
      fixedHeader: true,
      scrollX: true,
      pageLength: 25,
      dom: '<"aidplus-datatable-toolbar row g-3 align-items-center mb-3"<"col-md-4"l><"col-md-8 d-flex justify-content-md-end flex-wrap gap-2"Bf>>rt<"row g-3 align-items-center mt-3"<"col-md-5"i><"col-md-7 d-flex justify-content-md-end"p>>',
      buttons: [
        { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
        { extend: 'csv', className: 'btn btn-sm btn-outline-secondary' },
        { extend: 'excel', className: 'btn btn-sm btn-outline-secondary' },
        { extend: 'pdf', className: 'btn btn-sm btn-outline-secondary' },
        { extend: 'print', className: 'btn btn-sm btn-outline-secondary' },
        { extend: 'colvis', className: 'btn btn-sm btn-outline-secondary' }
      ],
      language: {
        search: '',
        searchPlaceholder: 'Search records'
      }
    })

    window.AidplusDataTables = {
      initTable: function (selector, options = {}) {
        const $table = $(selector)

        if (! $table.length) {
          return null
        }

        if ($.fn.DataTable.isDataTable($table[0])) {
          return $table.DataTable()
        }

        return $table.DataTable(options)
      }
    }

    $('.aidplus-datatable').each(function () {
      window.AidplusDataTables.initTable(this, {
        order: []
      })
    })
  }

  if (window.Dropzone) {
    Dropzone.autoDiscover = false
  }
})
