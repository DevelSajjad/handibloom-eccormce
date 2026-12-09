@extends('admin.layouts.app')

@section('title', page_title('Categories', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-categories.css') }}" />
@endpush

@section('content')
  <div class="categories-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Workspace',
      'title' => 'Categories',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openCategoryModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add category</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Shop by <em>category</em>.</h2>
        <p>Organise your pieces into categories, reorder them, or remove the empty ones.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Categories</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['products'] }}</div>
        <div class="stat-label">Products in catalog</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['empty'] }}</div>
        <div class="stat-label">Empty categories</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All categories</h2>
            <p>Newest first. Select several to delete at once.</p>
          </div>
          <div class="table-tools">
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="categorySearch" placeholder="Search categories…" aria-label="Search categories" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="categoriesTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllCategories" aria-label="Select all categories on this page" /></th>
              <th>Category</th>
              <th>Products</th>
              <th>Position</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit category --}}
    <div class="modal" id="categoryModal" aria-hidden="true">
      <div class="modal-card modal-card--category" role="dialog" aria-modal="true" aria-labelledby="categoryModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="categoryModalTitle">Add category</h3>
            <p>Give it a name and pick an artwork symbol.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="categoryForm">
          <input type="hidden" id="categoryId" />
          <div class="modal-body category-edit-body">
            <div class="form-error" id="categoryError"></div>

            <div class="cat-top">
              <div class="cat-preview" id="catPreview"><span id="catInitial">C</span></div>
              <div class="cat-identity">
                <label class="fld"><span>Category name</span>
                  <input type="text" id="cName" name="name" maxlength="80" placeholder="Jewelry" required />
                </label>
                <label class="fld"><span>Slug <small>optional — auto from name</small></span>
                  <input type="text" id="cSlug" name="slug" maxlength="100" placeholder="jewelry" />
                </label>
              </div>
            </div>

            <div class="cat-grid">
              <label class="fld"><span>Artwork symbol</span>
                <select id="cArt" name="art">
                  @foreach ($artSymbols as $symbol)
                    <option value="{{ $symbol }}">{{ $symbol }}</option>
                  @endforeach
                </select>
              </label>
              <label class="fld"><span>Position</span>
                <input type="number" id="cPosition" name="position" min="0" value="0" />
              </label>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="categorySubmit">Create category</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
  <script>
    (function () {
      var CSRF = document.querySelector('meta[name="csrf-token"]').content;
      $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });

      var R = {
        data: @json(route('admin.categories.data')),
        base: @json(route('admin.categories')),
        edit: @json(route('admin.categories.edit', ['category' => '__ID__'])),
        bulk: @json(route('admin.categories.bulkDestroy'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#categoriesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No categories yet',
          zeroRecords: 'No matching categories',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select category ' + d + '" />'; } },
          { data: 'name', name: 'name', searchable: true, render: function (d, type, row) {
              var ini = String(d || '').charAt(0).toUpperCase();
              return '<div class="cell-user"><span class="ava">' + esc(ini) + '</span><div><b>' + esc(d) + '</b>'
                + '<span class="cell-sub">' + esc(row.slug || '') + '</span></div></div>';
          } },
          { data: 'products_count', searchable: false, orderable: false, render: function (d) {
              return '<span class="count-pill' + (Number(d) === 0 ? ' is-low' : '') + '">' + d + '</span>';
          } },
          { data: 'position', name: 'position', searchable: false, render: function (d) {
              return '<span class="count-pill">' + d + '</span>';
          } },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#categorySearch').on('input', function () { table.search(this.value).draw(); });

      /* Bulk selection */
      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#selectAllCategories').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#categoriesTable').on('change', '.row-check', refreshBulk);
      $('#selectAllCategories').on('change', function () {
        $('.row-check').prop('checked', this.checked);
        refreshBulk();
      });
      table.on('draw', function () {
        $('#selectAllCategories').prop('checked', false).prop('indeterminate', false);
        refreshBulk();
      });
      $('#bulkDelete').on('click', function () {
        var ids = $('.row-check:checked').map(function () { return Number(this.value); }).get();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected categor' + (ids.length > 1 ? 'ies' : 'y') + '? Categories with products are skipped.')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulk, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected categories.'); $btn.prop('disabled', false); });
      });

      /* Modal */
      var modal = document.getElementById('categoryModal');
      var form = document.getElementById('categoryForm');
      var errBox = document.getElementById('categoryError');
      var submitBtn = document.getElementById('categorySubmit');

      function paintPreview() {
        var name = document.getElementById('cName').value.trim();
        document.getElementById('catInitial').textContent = name ? name.charAt(0).toUpperCase() : 'C';
      }
      $('#cName').on('input', paintPreview);

      function resetForm() {
        form.reset();
        document.getElementById('categoryId').value = '';
        document.getElementById('cPosition').value = '0';
        errBox.classList.remove('show');
        errBox.textContent = '';
        paintPreview();
      }
      function openAdd() {
        resetForm();
        document.getElementById('categoryModalTitle').textContent = 'Add category';
        submitBtn.textContent = 'Create category';
        modal.classList.add('open');
      }
      function openEdit(c) {
        resetForm();
        document.getElementById('categoryModalTitle').textContent = 'Edit category';
        submitBtn.textContent = 'Update category';
        document.getElementById('categoryId').value = c.id;
        document.getElementById('cName').value = c.name || '';
        document.getElementById('cSlug').value = c.slug || '';
        document.getElementById('cArt').value = c.art;
        document.getElementById('cPosition').value = c.position;
        paintPreview();
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#openCategoryModal').on('click', openAdd);

      $('#categoriesTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id)).done(openEdit)
          .fail(function () { window.hbToast('Could not load that category.'); });
      });

      $('#categoriesTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete "' + name + '"?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete category.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('categoryId').value;
        var payload = {
          name: document.getElementById('cName').value,
          slug: document.getElementById('cSlug').value,
          art: document.getElementById('cArt').value,
          position: document.getElementById('cPosition').value
        };
        submitBtn.disabled = true;
        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: id ? 'PUT' : 'POST',
          contentType: 'application/json',
          data: JSON.stringify(payload)
        }).done(function (res) {
          close();
          table.ajax.reload(null, false);
          window.hbToast(res.message);
        }).fail(function (xhr) {
          var msg = 'Something went wrong. Please try again.';
          if (xhr.responseJSON && xhr.responseJSON.errors) {
            var k = Object.keys(xhr.responseJSON.errors)[0];
            if (k) msg = xhr.responseJSON.errors[k][0];
          } else if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          errBox.text(msg).addClass('show');
        }).always(function () { submitBtn.disabled = false; });
      });
    })();
  </script>
@endpush
