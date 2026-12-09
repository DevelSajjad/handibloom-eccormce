@extends('admin.layouts.app')

@section('title', page_title('Customers', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-customers.css') }}" />
@endpush

@section('content')
  <div class="cust-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Workspace',
      'title' => 'Customers',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openCustomerModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add customer</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">The people who <em>buy</em>.</h2>
        <p>Everyone who has an account on the storefront. Add, edit, set a status, or remove.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Total customers</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['vip'] }}</div>
        <div class="stat-label">VIPs</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ money($stats['spent']) }}</div>
        <div class="stat-label">Lifetime value</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-rose">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['blocked'] }}</div>
        <div class="stat-label">Blocked</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All customers</h2>
            <p>Newest first. Select several to change status or delete.</p>
          </div>
          <div class="table-tools">
            <select id="bulkStatus" class="bulk-status" disabled aria-label="Change status of selected customers">
              <option value="">Set status…</option>
              @foreach ($statuses as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
              @endforeach
            </select>
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="custSearch" placeholder="Search customers…" aria-label="Search customers" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="customersTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllCustomers" aria-label="Select all customers on this page" /></th>
              <th>Customer</th>
              <th>Orders</th>
              <th>Spent</th>
              <th>Joined</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit customer --}}
    <div class="modal" id="customerModal" aria-hidden="true">
      <div class="modal-card modal-card--customer" role="dialog" aria-modal="true" aria-labelledby="customerModalTitle">
        <div class="modal-head cust-modal-head">
          <div class="cm-head">
            <span class="cm-avatar" id="cmAvatar">A</span>
            <div>
              <h3 id="customerModalTitle">Add customer</h3>
              <p>Account details and storefront standing.</p>
            </div>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="customerForm">
          <input type="hidden" id="customerId" />
          <div class="modal-body cust-edit-body">
            <div class="form-error" id="customerError"></div>

            <div class="cust-grid">
              <label class="fld"><span>Full name</span>
                <input type="text" id="cuName" name="name" maxlength="120" placeholder="Rhea Menon" required />
              </label>
              <label class="fld"><span>Email</span>
                <input type="email" id="cuEmail" name="email" maxlength="180" placeholder="rhea@example.com" required />
              </label>
              <label class="fld"><span>Phone <small>optional</small></span>
                <input type="tel" id="cuPhone" name="phone" inputmode="numeric" maxlength="11" placeholder="01712 345678" />
                <span class="hint-box">Bangladeshi mobile — 11 digits, starting 013 to 019.</span>
              </label>
              <div class="fld">
                <span>Status</span>
                <div class="status-picker" role="radiogroup" aria-label="Customer status">
                  @foreach ($statuses as $key => $label)
                    <label class="status-opt" data-status="{{ $key }}">
                      <input type="radio" name="status" value="{{ $key }}" @checked($loop->first) />
                      <span>{{ $label }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
              <label class="fld span-2"><span>Password <small>leave blank to keep unchanged</small></span>
                <input type="password" id="cuPassword" name="password" maxlength="120" placeholder="At least 8 characters" autocomplete="new-password" />
              </label>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="customerSubmit">Add customer</button>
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
        data: @json(route('admin.customers.data')),
        base: @json(route('admin.customers')),
        edit: @json(route('admin.customers.edit', ['customer' => '__ID__'])),
        bulkDelete: @json(route('admin.customers.bulkDestroy')),
        bulkStatus: @json(route('admin.customers.bulkStatus'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
      function money(n) { return '\u09F3' + Number(n || 0).toLocaleString('en-IN'); }

      var table = $('#customersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No customers yet',
          zeroRecords: 'No matching customers',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select customer ' + d + '" />'; } },
          { data: 'customer', orderable: false, searchable: true },
          { data: 'orders_count', orderable: false, searchable: false },
          { data: 'spent', orderable: false, searchable: false },
          { data: 'created_at', orderable: false, searchable: false },
          { data: 'status_label', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#custSearch').on('input', function () { table.search(this.value).draw(); });

      // deep link from the bell: /admin/customers?q=someone@example.com
      var focusQuery = new URLSearchParams(window.location.search).get('q');
      if (focusQuery) {
        $('#custSearch').val(focusQuery);
        table.search(focusQuery).draw();
        history.replaceState({}, '', window.location.pathname);
      }

      /* ---------- copy buttons ---------- */
      $(document).on('click', '.js-copy', function (e) {
        e.stopPropagation();
        var $btn = $(this);
        var text = String($btn.data('copy') || '');
        if (!text) return;
        $btn.addClass('is-copied');
        setTimeout(function () { $btn.removeClass('is-copied'); }, 1400);
        window.hbToast('Copied ' + text);
        var ta = document.createElement('textarea');
        ta.value = text; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.top = '-9999px';
        document.body.appendChild(ta); ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
        document.body.removeChild(ta);
        if (!ok && navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(text).catch(function () {});
      });

      /* ---------- bulk ---------- */
      function selectedIds() { return $('.row-check:checked').map(function () { return Number(this.value); }).get(); }
      function refreshBulk() {
        var n = $('.row-check:checked').length, total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#bulkStatus').prop('disabled', n === 0).val('');
        $('#selectAllCustomers').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#customersTable').on('change', '.row-check', refreshBulk);
      $('#selectAllCustomers').on('change', function () { $('.row-check').prop('checked', this.checked); refreshBulk(); });
      table.on('draw', function () { $('#selectAllCustomers').prop('checked', false).prop('indeterminate', false); refreshBulk(); });

      $('#bulkDelete').on('click', function () {
        var ids = selectedIds();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected customer' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkDelete, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected customers.'); $btn.prop('disabled', false); });
      });

      $('#bulkStatus').on('change', function () {
        var status = this.value, ids = selectedIds();
        if (!status || !ids.length) return;
        var $sel = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkStatus, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids, status: status }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not update status.'); })
          .always(function () { $sel.prop('disabled', false); });
      });

      /* ---------- modal ---------- */
      var modal = document.getElementById('customerModal');
      var form = document.getElementById('customerForm');
      var errBox = document.getElementById('customerError');
      var submitBtn = document.getElementById('customerSubmit');

      function initials(name) {
        var p = String(name || '').trim().split(/\s+/);
        return (((p[0] || '')[0] || '') + ((p[1] || '')[0] || '')).toUpperCase() || 'A';
      }
      function paintAvatar() { document.getElementById('cmAvatar').textContent = initials(document.getElementById('cuName').value); }
      function paintStatus(val) {
        $('.status-opt').each(function () {
          var on = $(this).data('status') === val;
          $(this).toggleClass('is-checked', on);
          $(this).find('input').prop('checked', on);
        });
      }

      $('#cuName').on('input', paintAvatar);
      $('.status-opt').on('click', function () { paintStatus($(this).data('status')); });

      function resetForm() {
        form.reset();
        document.getElementById('customerId').value = '';
        errBox.classList.remove('show'); errBox.textContent = '';
        paintStatus('active'); paintAvatar();
      }
      function openAdd() {
        resetForm();
        document.getElementById('customerModalTitle').textContent = 'Add customer';
        submitBtn.textContent = 'Add customer';
        modal.classList.add('open');
      }
      function openEdit(c) {
        resetForm();
        document.getElementById('customerModalTitle').textContent = 'Edit customer';
        submitBtn.textContent = 'Save changes';
        document.getElementById('customerId').value = c.id;
        document.getElementById('cuName').value = c.name || '';
        document.getElementById('cuEmail').value = c.email || '';
        document.getElementById('cuPhone').value = c.phone || '';
        paintStatus(c.status || 'active');
        paintAvatar();
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $('#openCustomerModal').on('click', openAdd);
      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#customersTable tbody').on('click', '.act-edit', function (e) {
        e.stopPropagation();
        $.getJSON(R.edit.replace('__ID__', $(this).data('id'))).done(openEdit)
          .fail(function () { window.hbToast('Could not load that customer.'); });
      });

      $('#customersTable tbody').on('click', '.act-del', function (e) {
        e.stopPropagation();
        var id = $(this).data('id'), name = $(this).data('name');
        if (!window.confirm('Delete ' + name + '? This cannot be undone.')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete the customer.'); });
      });

      $('#cuPhone').on('input', function () { this.value = String(this.value).replace(/\D/g, '').slice(0, 11); });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('customerId').value;
        var payload = {
          name: document.getElementById('cuName').value,
          email: document.getElementById('cuEmail').value,
          phone: document.getElementById('cuPhone').value,
          status: $('input[name="status"]:checked').val() || 'active',
          password: document.getElementById('cuPassword').value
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
