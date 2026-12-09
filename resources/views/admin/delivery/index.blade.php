@extends('admin.layouts.app')

@section('title', page_title('Delivery', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-promos.css') }}" />
@endpush

@section('content')
  <div class="promos-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Settings',
      'title' => 'Delivery',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openDeliveryModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add method</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Delivery <em>options</em>.</h2>
        <p>Add the ways an order can reach a customer, with the fee and any free-shipping threshold.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6h13v11H3l-2-4Z"/><path d="M14 9h4l3 4v4h-7z"/><circle cx="6" cy="17" r="1.6"/><circle cx="17" cy="17" r="1.6"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Methods</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['active'] }}</div>
        <div class="stat-label">Active</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['free'] }}</div>
        <div class="stat-label">Free options</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All methods</h2>
            <p>Select several to delete at once.</p>
          </div>
          <div class="table-tools">
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="deliverySearch" placeholder="Search methods…" aria-label="Search methods" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="deliveryTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllDelivery" aria-label="Select all methods on this page" /></th>
              <th>Method</th>
              <th>Fee</th>
              <th>Free over</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit method --}}
    <div class="modal" id="deliveryModal" aria-hidden="true">
      <div class="modal-card modal-card--promo" role="dialog" aria-modal="true" aria-labelledby="deliveryModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="deliveryModalTitle">Add method</h3>
            <p>Name the option, set the fee and an optional free-shipping threshold.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="deliveryForm">
          <input type="hidden" id="deliveryId" />
          <div class="modal-body promo-edit-body">
            <div class="form-error" id="deliveryError"></div>

            <label class="fld"><span>Method name</span>
              <input type="text" id="dName" name="name" maxlength="60" placeholder="Standard delivery" required />
            </label>
            <label class="fld"><span>Description <small>optional</small></span>
              <input type="text" id="dDesc" name="description" maxlength="160" placeholder="5–7 days, delivered to your door." />
            </label>

            <div class="promo-grid">
              <label class="fld"><span>Fee (৳)</span>
                <input type="number" id="dFee" name="fee" min="0" value="60" required />
              </label>
              <label class="fld"><span>Free over (৳) <small>optional</small></span>
                <input type="number" id="dFree" name="free_threshold" min="0" placeholder="No free tier" />
              </label>
              <label class="fld"><span>Position</span>
                <input type="number" id="dPosition" name="position" min="0" value="0" />
              </label>
              <div class="fld promo-active">
                <span>Status</span>
                <label class="field-toggle"><input type="checkbox" id="dActive" name="is_active" value="1" checked /> Active</label>
              </div>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="deliverySubmit">Create method</button>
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
        data: @json(route('admin.settings.delivery.data')),
        base: @json(route('admin.settings.delivery')),
        edit: @json(route('admin.settings.delivery.edit', ['delivery' => '__ID__'])),
        bulk: @json(route('admin.settings.delivery.bulkDestroy'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
      function money(n) { return '৳' + Number(n).toLocaleString('en-IN'); }

      var table = $('#deliveryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No delivery methods yet',
          zeroRecords: 'No matching methods',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select method ' + d + '" />'; } },
          { data: 'name', name: 'name', searchable: true, render: function (d, type, row) {
              var ini = String(d || '').charAt(0).toUpperCase();
              return '<div class="cell-user"><span class="ava ava-sq">' + esc(ini) + '</span><div><b>' + esc(d) + '</b>'
                + '<span class="cell-sub">' + esc(row.description || row.slug || '') + '</span></div></div>';
          } },
          { data: 'fee', name: 'fee', searchable: false, render: function (d) {
              return Number(d) === 0 ? '<span class="promo-free">Free</span>' : '<span class="cell-sub" style="font-size:13px">' + money(d) + '</span>';
          } },
          { data: 'free_threshold', searchable: false, render: function (d) {
              return d ? '<span class="cell-sub" style="font-size:13px">' + money(d) + '</span>' : '<span class="cell-sub">—</span>';
          } },
          { data: 'status', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#deliverySearch').on('input', function () { table.search(this.value).draw(); });

      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#selectAllDelivery').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#deliveryTable').on('change', '.row-check', refreshBulk);
      $('#selectAllDelivery').on('change', function () { $('.row-check').prop('checked', this.checked); refreshBulk(); });
      table.on('draw', function () { $('#selectAllDelivery').prop('checked', false).prop('indeterminate', false); refreshBulk(); });
      $('#bulkDelete').on('click', function () {
        var ids = $('.row-check:checked').map(function () { return Number(this.value); }).get();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected method' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulk, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected methods.'); $btn.prop('disabled', false); });
      });

      var modal = document.getElementById('deliveryModal');
      var form = document.getElementById('deliveryForm');
      var errBox = document.getElementById('deliveryError');
      var submitBtn = document.getElementById('deliverySubmit');

      function resetForm() {
        form.reset();
        document.getElementById('deliveryId').value = '';
        document.getElementById('dFee').value = '60';
        document.getElementById('dPosition').value = '0';
        $('#dActive').prop('checked', true);
        errBox.classList.remove('show');
        errBox.textContent = '';
      }
      function openAdd() {
        resetForm();
        document.getElementById('deliveryModalTitle').textContent = 'Add method';
        submitBtn.textContent = 'Create method';
        modal.classList.add('open');
      }
      function openEdit(m) {
        resetForm();
        document.getElementById('deliveryModalTitle').textContent = 'Edit method';
        submitBtn.textContent = 'Update method';
        document.getElementById('deliveryId').value = m.id;
        document.getElementById('dName').value = m.name || '';
        document.getElementById('dDesc').value = m.description || '';
        document.getElementById('dFee').value = m.fee;
        document.getElementById('dFree').value = m.free_threshold || '';
        document.getElementById('dPosition').value = m.position;
        $('#dActive').prop('checked', !!m.is_active);
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#openDeliveryModal').on('click', openAdd);

      $('#deliveryTable tbody').on('click', '.act-edit', function () {
        $.getJSON(R.edit.replace('__ID__', $(this).data('id'))).done(openEdit)
          .fail(function () { window.hbToast('Could not load that method.'); });
      });
      $('#deliveryTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!window.confirm('Delete "' + name + '"?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete method.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('deliveryId').value;
        var payload = {
          name: document.getElementById('dName').value,
          description: document.getElementById('dDesc').value,
          fee: document.getElementById('dFee').value,
          free_threshold: document.getElementById('dFree').value,
          position: document.getElementById('dPosition').value,
          is_active: $('#dActive').is(':checked')
        };
        submitBtn.disabled = true;
        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: id ? 'PUT' : 'POST',
          contentType: 'application/json',
          data: JSON.stringify(payload)
        }).done(function (res) {
          close(); table.ajax.reload(null, false); window.hbToast(res.message);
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
