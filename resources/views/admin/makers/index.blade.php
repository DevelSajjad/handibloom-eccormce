@extends('admin.layouts.app')

@section('title', page_title('Makers', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-makers.css') }}" />
@endpush

@section('content')
  <div class="makers-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Studio',
      'title' => 'Makers',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openMakerModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add maker</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">The <em>studio</em> hands.</h2>
        <p>The people behind each piece — add makers, update their story, or remove the ones not in the studio.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M20 21a8 8 0 0 0-16 0"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Makers</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 1 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['cities'] }}</div>
        <div class="stat-label">Cities</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['empty'] }}</div>
        <div class="stat-label">Without products</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All makers</h2>
            <p>Search, edit, or remove several at once.</p>
          </div>
          <div class="table-tools">
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="makerSearch" placeholder="Search makers…" aria-label="Search makers" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="makersTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllMakers" aria-label="Select all makers on this page" /></th>
              <th>Maker</th>
              <th>Products</th>
              <th>Since</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit maker --}}
    <div class="modal" id="makerModal" aria-hidden="true">
      <div class="modal-card modal-card--maker" role="dialog" aria-modal="true" aria-labelledby="makerModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="makerModalTitle">Add maker</h3>
            <p>Add the name, city and the short story that appears on the site.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="makerForm">
          <input type="hidden" id="makerId" />
          <div class="modal-body maker-edit-body">
            <div class="form-error" id="makerError"></div>

            <div class="mk-top">
              <div class="mk-avatar" id="mkPreview"><span id="mkInitials">M</span></div>
              <div class="mk-identity">
                <label class="fld"><span>Maker name</span>
                  <input type="text" id="mName" name="name" maxlength="80" placeholder="Rekha Studio" required />
                </label>
                <label class="fld"><span>Slug <small>optional — auto from name</small></span>
                  <input type="text" id="mSlug" name="slug" maxlength="100" placeholder="rekha-studio" />
                </label>
              </div>
            </div>

            <div class="mk-grid">
              <label class="fld"><span>Initials <small>up to 4</small></span>
                <input type="text" id="mInitials" name="initials" maxlength="4" placeholder="RS" />
              </label>
              <label class="fld"><span>City</span>
                <input type="text" id="mCity" name="city" maxlength="80" placeholder="Bengaluru" required />
              </label>
              <label class="fld"><span>Studio since</span>
                <input type="number" id="mSince" name="since" min="1900" max="{{ (int) date('Y') }}" value="{{ (int) date('Y') }}" required />
              </label>
            </div>

            <label class="fld"><span>Story</span>
              <textarea id="mNote" name="note" rows="4" maxlength="500" placeholder="A sentence or two about their craft and studio." required></textarea>
            </label>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="makerSubmit">Create maker</button>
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
        data: @json(route('admin.makers.data')),
        base: @json(route('admin.makers')),
        edit: @json(route('admin.makers.edit', ['maker' => '__ID__'])),
        bulk: @json(route('admin.makers.bulkDestroy'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#makersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No makers yet',
          zeroRecords: 'No matching makers',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select maker ' + d + '" />'; } },
          { data: 'name', name: 'name', searchable: true, render: function (d, type, row) {
              return '<div class="cell-user"><span class="ava">' + esc(row.initials) + '</span><div><b>' + esc(d) + '</b>'
                + '<span class="cell-sub">' + esc(row.city || '') + '</span></div></div>';
          } },
          { data: 'products_count', searchable: false, orderable: false, render: function (d) {
              return '<span class="count-pill' + (Number(d) === 0 ? ' is-low' : '') + '">' + d + '</span>';
          } },
          { data: 'since', name: 'since', searchable: false, render: function (d) {
              return '<span class="cell-sub" style="font-size:13px">' + esc(d) + '</span>';
          } },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#makerSearch').on('input', function () { table.search(this.value).draw(); });

      /* Bulk selection */
      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#selectAllMakers').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#makersTable').on('change', '.row-check', refreshBulk);
      $('#selectAllMakers').on('change', function () {
        $('.row-check').prop('checked', this.checked);
        refreshBulk();
      });
      table.on('draw', function () {
        $('#selectAllMakers').prop('checked', false).prop('indeterminate', false);
        refreshBulk();
      });
      $('#bulkDelete').on('click', function () {
        var ids = $('.row-check:checked').map(function () { return Number(this.value); }).get();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected maker' + (ids.length > 1 ? 's' : '') + '? Makers with products are skipped.')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulk, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected makers.'); $btn.prop('disabled', false); });
      });

      /* Modal */
      var modal = document.getElementById('makerModal');
      var form = document.getElementById('makerForm');
      var errBox = document.getElementById('makerError');
      var submitBtn = document.getElementById('makerSubmit');

      function initialsFrom(name) {
        var parts = String(name || '').trim().split(/\s+/);
        return (((parts[0] || '')[0] || '') + ((parts[1] || '')[0] || '')).toUpperCase();
      }
      function paintPreview() {
        var manual = document.getElementById('mInitials').value.trim();
        var ini = manual || initialsFrom(document.getElementById('mName').value) || 'M';
        document.getElementById('mkInitials').textContent = ini.toUpperCase();
      }
      $('#mName').on('input', function () {
        if (!document.getElementById('mInitials').value.trim()) { paintPreview(); }
      });
      $('#mInitials').on('input', paintPreview);

      function resetForm() {
        form.reset();
        document.getElementById('makerId').value = '';
        document.getElementById('mSince').value = '{{ (int) date('Y') }}';
        errBox.classList.remove('show');
        errBox.textContent = '';
        paintPreview();
      }
      function openAdd() {
        resetForm();
        document.getElementById('makerModalTitle').textContent = 'Add maker';
        submitBtn.textContent = 'Create maker';
        modal.classList.add('open');
      }
      function openEdit(m) {
        resetForm();
        document.getElementById('makerModalTitle').textContent = 'Edit maker';
        submitBtn.textContent = 'Update maker';
        document.getElementById('makerId').value = m.id;
        document.getElementById('mName').value = m.name || '';
        document.getElementById('mSlug').value = m.slug || '';
        document.getElementById('mInitials').value = m.initials || '';
        document.getElementById('mCity').value = m.city || '';
        document.getElementById('mSince').value = m.since || '';
        document.getElementById('mNote').value = m.note || '';
        paintPreview();
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#openMakerModal').on('click', openAdd);

      $('#makersTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id)).done(openEdit)
          .fail(function () { window.hbToast('Could not load that maker.'); });
      });

      $('#makersTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete "' + name + '"?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete maker.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('makerId').value;
        var payload = {
          name: document.getElementById('mName').value,
          slug: document.getElementById('mSlug').value,
          initials: document.getElementById('mInitials').value,
          city: document.getElementById('mCity').value,
          since: document.getElementById('mSince').value,
          note: document.getElementById('mNote').value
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
