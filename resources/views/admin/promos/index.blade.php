@extends('admin.layouts.app')

@section('title', page_title('Promos', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-promos.css') }}" />
@endpush

@section('content')
  <div class="promos-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Workspace',
      'title' => 'Promos',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openPromoModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add promo</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Discount <em>codes</em>.</h2>
        <p>Create promo codes, set the percentage off, and switch them on or off any time.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M13 7v10M7 7v10" stroke-dasharray="2 3"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Total promos</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['active'] }}</div>
        <div class="stat-label">Active now</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M19 5 5 19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['avg'] }}%</div>
        <div class="stat-label">Average discount</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['redeemed'] }}</div>
        <div class="stat-label">Times redeemed</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All promos</h2>
            <p>Select several to delete at once.</p>
          </div>
          <div class="table-tools">
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="promoSearch" placeholder="Search promos…" aria-label="Search promos" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="promosTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllPromos" aria-label="Select all promos on this page" /></th>
              <th>Code</th>
              <th>Discount</th>
              <th>Min. order</th>
              <th>Used</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit promo --}}
    <div class="modal" id="promoModal" aria-hidden="true">
      <div class="modal-card modal-card--promo" role="dialog" aria-modal="true" aria-labelledby="promoModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="promoModalTitle">Add promo</h3>
            <p>Give the code a name, the discount, and an optional minimum order.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="promoForm">
          <input type="hidden" id="promoId" />
          <div class="modal-body promo-edit-body">
            <div class="form-error" id="promoError"></div>

            <label class="fld"><span>Promo code</span>
              <input type="text" id="pCode" name="code" maxlength="40" placeholder="BLOOM10" style="text-transform:uppercase;letter-spacing:0.08em;font-weight:600" required />
              <span class="hint-box">Letters and numbers only — shoppers type this at checkout.</span>
            </label>

            <div class="promo-grid">
              <label class="fld"><span>Discount (%)</span>
                <input type="number" id="pPercent" name="percent" min="1" max="100" value="10" required />
              </label>
              <label class="fld"><span>Min. order (৳) <small>optional</small></span>
                <input type="number" id="pMin" name="min_subtotal" min="0" placeholder="No minimum" />
              </label>
              <label class="fld"><span>Position</span>
                <input type="number" id="pPosition" name="position" min="0" value="0" />
              </label>
              <div class="fld promo-active">
                <span>Status</span>
                <label class="field-toggle"><input type="checkbox" id="pActive" name="is_active" value="1" checked /> Active</label>
              </div>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="promoSubmit">Create promo</button>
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
        data: @json(route('admin.promos.data')),
        base: @json(route('admin.promos')),
        edit: @json(route('admin.promos.edit', ['promo' => '__ID__'])),
        bulk: @json(route('admin.promos.bulkDestroy'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
      function money(n) { return '৳' + Number(n).toLocaleString('en-IN'); }

      var table = $('#promosTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No promos yet',
          zeroRecords: 'No matching promos',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select promo ' + d + '" />'; } },
          { data: 'code', name: 'code', searchable: true, render: function (d) {
              return '<span class="promo-code">' + esc(d) + '</span>';
          } },
          { data: 'percent', name: 'percent', searchable: false, render: function (d) {
              return '<span class="promo-off">' + d + '% off</span>';
          } },
          { data: 'min_subtotal', searchable: false, render: function (d) {
              return d ? '<span class="cell-sub" style="font-size:13px">' + money(d) + '</span>' : '<span class="cell-sub">None</span>';
          } },
          { data: 'used', orderable: false, searchable: false },
          { data: 'status', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#promoSearch').on('input', function () { table.search(this.value).draw(); });

      /* Bulk selection */
      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#selectAllPromos').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#promosTable').on('change', '.row-check', refreshBulk);
      $('#selectAllPromos').on('change', function () { $('.row-check').prop('checked', this.checked); refreshBulk(); });
      table.on('draw', function () { $('#selectAllPromos').prop('checked', false).prop('indeterminate', false); refreshBulk(); });
      $('#bulkDelete').on('click', function () {
        var ids = $('.row-check:checked').map(function () { return Number(this.value); }).get();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected promo' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulk, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected promos.'); $btn.prop('disabled', false); });
      });

      /* Modal */
      var modal = document.getElementById('promoModal');
      var form = document.getElementById('promoForm');
      var errBox = document.getElementById('promoError');
      var submitBtn = document.getElementById('promoSubmit');

      function resetForm() {
        form.reset();
        document.getElementById('promoId').value = '';
        document.getElementById('pPercent').value = '10';
        document.getElementById('pPosition').value = '0';
        $('#pActive').prop('checked', true);
        errBox.classList.remove('show');
        errBox.textContent = '';
      }
      function openAdd() {
        resetForm();
        document.getElementById('promoModalTitle').textContent = 'Add promo';
        submitBtn.textContent = 'Create promo';
        modal.classList.add('open');
      }
      function openEdit(p) {
        resetForm();
        document.getElementById('promoModalTitle').textContent = 'Edit promo';
        submitBtn.textContent = 'Update promo';
        document.getElementById('promoId').value = p.id;
        document.getElementById('pCode').value = p.code || '';
        document.getElementById('pPercent').value = p.percent;
        document.getElementById('pMin').value = p.min_subtotal || '';
        document.getElementById('pPosition').value = p.position;
        $('#pActive').prop('checked', !!p.is_active);
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#openPromoModal').on('click', openAdd);

      $('#promosTable tbody').on('click', '.act-edit', function () {
        $.getJSON(R.edit.replace('__ID__', $(this).data('id'))).done(openEdit)
          .fail(function () { window.hbToast('Could not load that promo.'); });
      });
      $('#promosTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!window.confirm('Delete promo "' + name + '"?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete promo.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('promoId').value;
        var payload = {
          code: document.getElementById('pCode').value,
          percent: document.getElementById('pPercent').value,
          min_subtotal: document.getElementById('pMin').value,
          position: document.getElementById('pPosition').value,
          is_active: $('#pActive').is(':checked')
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
