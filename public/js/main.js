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

  const enqueueMicrotask = window.queueMicrotask
    ? window.queueMicrotask.bind(window)
    : (callback) => Promise.resolve().then(callback)

  const wireFormLoaders = () => {
    const loaderMarkup = `
      <div class="aidplus-form-loader" aria-live="polite" aria-busy="true">
        <span class="aidplus-form-loader-spinner" aria-hidden="true"></span>
        <span class="aidplus-form-loader-text">Processing...</span>
      </div>
    `

    const attachLoader = (form) => {
      if (!(form instanceof HTMLFormElement)) {
        return
      }

      if (form.dataset.aidplusFormLoaderBound === '1' || form.matches('[data-no-form-loader], .d-none, [hidden]')) {
        return
      }

      form.dataset.aidplusFormLoaderBound = '1'

      form.addEventListener('submit', (event) => {
        if (event.defaultPrevented || form.dataset.aidplusFormLoading === '1') {
          return
        }

        enqueueMicrotask(() => {
          if (event.defaultPrevented || form.dataset.aidplusFormLoading === '1') {
            return
          }

          form.dataset.aidplusFormLoading = '1'
          form.classList.add('aidplus-form-loading')
          form.setAttribute('aria-busy', 'true')

          if (!form.querySelector('.aidplus-form-loader')) {
            form.insertAdjacentHTML('beforeend', loaderMarkup)
          }

          Array.from(form.querySelectorAll('button, input[type="submit"], input[type="button"], input[type="image"]')).forEach((control) => {
            if (!(control instanceof HTMLElement) || !('disabled' in control)) {
              return
            }

            control.disabled = true
          })
        })
      })
    }

    document.querySelectorAll('form').forEach(attachLoader)

    if (window.MutationObserver && document.body) {
      const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
          mutation.addedNodes.forEach((node) => {
            if (!(node instanceof HTMLElement)) {
              return
            }

            if (node.matches('form')) {
              attachLoader(node)
            }

            node.querySelectorAll?.('form').forEach(attachLoader)
          })
        })
      })

      observer.observe(document.body, { childList: true, subtree: true })
    }
  }

  wireFormLoaders()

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

  const sidebar = document.querySelector('[data-aidplus-sidebar]')
  const sidebarBackdrop = document.querySelector('[data-sidebar-backdrop]')

  if (sidebar) {
    const body = document.body
    const compactKey = 'aidplus.sidebar.compact'
    const groupsKey = 'aidplus.sidebar.groups'
    const compactToggleButtons = document.querySelectorAll('[data-sidebar-collapse-toggle]')
    const groupPanels = Array.from(sidebar.querySelectorAll('[data-sidebar-group-panel]'))
    const interactiveSidebarItems = Array.from(
      sidebar.querySelectorAll('.aidplus-nav-link[href], .aidplus-nav-group-toggle, .aidplus-sidebar-collapse-toggle, .aidplus-account-summary')
    )

    const safeParse = (value, fallback) => {
      if (!value) {
        return fallback
      }

      try {
        return JSON.parse(value)
      } catch (error) {
        return fallback
      }
    }

    const readMap = (storageKey) => {
      const value = safeParse(localStorage.getItem(storageKey), {})
      return value && typeof value === 'object' ? value : {}
    }

    const writeMap = (storageKey, map) => {
      localStorage.setItem(storageKey, JSON.stringify(map))
    }

    const getNavLabel = (element) => {
      const label = element.dataset.sidebarLabel || element.getAttribute('aria-label') || element.getAttribute('title')

      if (label) {
        return label.replace(/\s+/g, ' ').trim()
      }

      const labelNode = element.querySelector('.aidplus-nav-group-title, span:last-child, span')
      return (labelNode ? labelNode.textContent : element.textContent).replace(/\s+/g, ' ').trim()
    }

    const updateCompactTitles = () => {
      const compact = body.classList.contains('aidplus-sidebar-collapsed')

      interactiveSidebarItems.forEach((element) => {
        const label = getNavLabel(element)
        if (compact) {
          element.setAttribute('title', label)
          element.setAttribute('aria-label', label)
        } else {
          element.removeAttribute('title')
        }
      })

      compactToggleButtons.forEach((button) => {
        button.setAttribute('aria-pressed', compact ? 'true' : 'false')
      })
    }

    const setCompactMode = (compact, persist = true) => {
      if (window.innerWidth < 992) {
        return
      }

      body.classList.toggle('aidplus-sidebar-collapsed', compact)

      if (persist) {
        localStorage.setItem(compactKey, compact ? '1' : '0')
      }

      updateCompactTitles()
    }

    const syncMobileBackdrop = () => {
      if (!sidebarBackdrop) {
        return
      }

      body.classList.toggle('aidplus-sidebar-mobile-open', sidebar.classList.contains('show'))
    }

    const restoreGroupState = () => {
      const savedGroupState = readMap(groupsKey)

      groupPanels.forEach((panel) => {
        const panelId = panel.id
        const activeInside = panel.querySelector('.aidplus-nav-link.active')
        const hasSavedState = Object.prototype.hasOwnProperty.call(savedGroupState, panelId)
        const shouldShow = activeInside ? true : (hasSavedState ? Boolean(savedGroupState[panelId]) : panel.classList.contains('show'))

        if (window.bootstrap && window.bootstrap.Collapse) {
          const instance = window.bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false })
          if (shouldShow) {
            instance.show()
          } else {
            instance.hide()
          }
        } else {
          panel.classList.toggle('show', shouldShow)
        }

        panel.addEventListener('shown.bs.collapse', () => {
          const map = readMap(groupsKey)
          map[panelId] = true
          writeMap(groupsKey, map)
        })

        panel.addEventListener('hidden.bs.collapse', () => {
          const map = readMap(groupsKey)
          map[panelId] = false
          writeMap(groupsKey, map)
        })
      })
    }

    const applySavedCompactPreference = () => {
      const savedCompact = localStorage.getItem(compactKey)
      const autoCompact = window.matchMedia('(min-width: 992px) and (max-width: 1199.98px)').matches

      if (window.innerWidth < 992) {
        body.classList.remove('aidplus-sidebar-collapsed')
        updateCompactTitles()
        return
      }

      if (savedCompact === null) {
        setCompactMode(autoCompact, false)
      } else {
        setCompactMode(savedCompact === '1', false)
      }
    }

    applySavedCompactPreference()
    restoreGroupState()
    updateCompactTitles()

    compactToggleButtons.forEach((button) => {
      button.addEventListener('click', () => {
        if (window.innerWidth < 992) {
          return
        }

        setCompactMode(! body.classList.contains('aidplus-sidebar-collapsed'))
      })
    })

    sidebar.querySelectorAll('.aidplus-nav-link[href]').forEach((link) => {
      link.addEventListener('click', () => {
        if (window.innerWidth < 992 && window.bootstrap && window.bootstrap.Collapse) {
          window.bootstrap.Collapse.getOrCreateInstance(sidebar, { toggle: false }).hide()
        }
      })
    })

    if (sidebarBackdrop) {
      sidebar.addEventListener('show.bs.collapse', syncMobileBackdrop)
      sidebar.addEventListener('shown.bs.collapse', syncMobileBackdrop)
      sidebar.addEventListener('hide.bs.collapse', syncMobileBackdrop)
      sidebar.addEventListener('hidden.bs.collapse', syncMobileBackdrop)

      sidebarBackdrop.addEventListener('click', () => {
        if (window.bootstrap && window.bootstrap.Collapse) {
          window.bootstrap.Collapse.getOrCreateInstance(sidebar, { toggle: false }).hide()
        }
      })

      syncMobileBackdrop()
    }

    window.addEventListener('resize', () => {
      applySavedCompactPreference()
      updateCompactTitles()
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
