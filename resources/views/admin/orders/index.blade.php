@extends('admin.layouts.app')

@section('title', page_title('Orders', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-orders.css') }}" />
@endpush

@section('content')
  <div class="orders-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Workspace',
      'title' => 'Orders',
      'accent' => '',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Every <em>order</em>, end to end.</h2>
        <p>Move an order through making, packing and shipping. Open one to see the pieces inside.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.6L14.5 21l-2.5-1.6L9.5 21l-2.2-1.6L5 21Z"/><path d="M9 8h6M9 12h6"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Total orders</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['open'] }}</div>
        <div class="stat-label">Needs attention</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 3 3 5-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ money($stats['revenue']) }}</div>
        <div class="stat-label">Revenue booked</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2.5"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['today'] }}</div>
        <div class="stat-label">Placed today</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All orders</h2>
            <p>Newest first. Select several to change status or delete.</p>
          </div>
          <div class="table-tools">
            @if ($courierReady)
              <button type="button" class="btn btn-ghost btn-sm" id="sendCourier" disabled title="Send the selected orders to {{ $courierName }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6h13v11H3l-2-4Z"/><path d="M14 9h4l3 4v4h-7z"/><circle cx="6" cy="17" r="1.6"/><circle cx="17" cy="17" r="1.6"/></svg>
                <span>Send to {{ $courierName }}</span>
              </button>
            @endif
            <select id="bulkStatus" class="bulk-status" disabled aria-label="Change status of selected orders">
              <option value="">Set status…</option>
              @foreach ($statuses as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
              @endforeach
            </select>
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="orderSearch" placeholder="Search orders…" aria-label="Search orders" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="ordersTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllOrders" aria-label="Select all orders on this page" /></th>
              <th>Customer</th>
              <th>Placed</th>
              <th>Pieces</th>
              <th>Total</th>
              <th>Status</th>
              <th>Courier</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Order detail --}}
    <div class="modal" id="orderModal" aria-hidden="true">
      <div class="modal-card modal-card--order" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
        <div class="modal-head order-modal-head">
          <div class="om-head-main">
            <span class="om-num-wrap">
              <span class="om-num" id="omNumber">HB00000000</span>
              <button type="button" class="copy-btn js-copy" id="omCopy" data-copy="" title="Copy order number" aria-label="Copy order number">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                <span class="copy-label">Copy</span>
              </button>
            </span>
            <div>
              <h3 id="orderModalTitle">Order</h3>
              <p id="omPlaced">—</p>
            </div>
          </div>
          <div class="om-head-side">
            <span class="pill" id="omStatus">Placed</span>
            <button type="button" class="modal-x" data-close aria-label="Close">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
          </div>
        </div>

        <div class="modal-body order-edit-body">
          <div class="form-error" id="omError"></div>

          {{-- status rail --}}
          <div class="om-stage" id="omStage" aria-label="Fulfilment progress"></div>
          <div class="om-actions" id="omActions"></div>

          <div class="om-grid">
            <div class="om-col">
              <h4 class="om-label">Pieces</h4>
              <div class="om-items" id="omItems"></div>

              <h4 class="om-label">Totals</h4>
              <div class="om-totals" id="omTotals"></div>

              <div id="omCourierBox" hidden>
                <h4 class="om-label">SteadFast consignment</h4>
                <div class="om-courier">
                  <div class="om-courier-row">
                    <span class="om-courier-key">Consignment</span>
                    <span class="om-courier-val" id="omConsignmentId">—</span>
                  </div>
                  <div class="om-courier-row">
                    <span class="om-courier-key">Tracking code</span>
                    <span class="om-courier-val" id="omTrackingCode">—</span>
                  </div>
                  <div class="om-courier-row">
                    <span class="om-courier-key">Courier status</span>
                    <span class="om-courier-val" id="omCourierStatus">—</span>
                  </div>
                  <div class="om-courier-row">
                    <span class="om-courier-key">Sent</span>
                    <span class="om-courier-val" id="omCourierSent">—</span>
                  </div>
                  <button type="button" class="btn btn-ghost btn-sm om-courier-refresh" id="omCourierRefresh">
                    Refresh courier status
                  </button>
                </div>
              </div>
            </div>

            <div class="om-col">
              <h4 class="om-label">Deliver to</h4>
              <form id="omForm" class="om-form">
                <label class="fld"><span>Customer name</span>
                  <input type="text" id="omName" name="name" maxlength="80" required />
                </label>
                <label class="fld"><span>Phone</span>
                  <input type="tel" id="omPhone" name="phone" inputmode="numeric" maxlength="11" required />
                </label>
                <label class="fld"><span>Address</span>
                  <textarea id="omAddress" name="address" rows="2" maxlength="500" required></textarea>
                </label>
                <label class="fld"><span>Tracking number <small>optional</small></span>
                  <input type="text" id="omTracking" name="tracking_number" maxlength="60" placeholder="Courier reference" />
                </label>
                <label class="fld"><span>Internal note <small>only you see this</small></span>
                  <textarea id="omNote" name="admin_note" rows="2" maxlength="1000" placeholder="Anything the studio should know"></textarea>
                </label>
                <div class="om-form-foot">
                  <button type="submit" class="btn btn-primary btn-block" id="omSave">Save details</button>
                </div>
              </form>
            </div>
          </div>
        </div>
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
        data: @json(route('admin.orders.data')),
        base: @json(route('admin.orders')),
        show: @json(route('admin.orders.show', ['order' => '__NUM__'])),
        status: @json(route('admin.orders.status', ['order' => '__NUM__'])),
        update: @json(route('admin.orders.update', ['order' => '__NUM__'])),
        bulkDelete: @json(route('admin.orders.bulkDestroy')),
        bulkStatus: @json(route('admin.orders.bulkStatus')),
        courierSend: @json(route('admin.settings.courier.send')),
        courierRefresh: @json(route('admin.settings.courier.refresh', ['order' => '__NUM__']))
      };

      var STAGES = @json($statuses);
      var FLOW = ['placed', 'making', 'packed', 'shipped', 'delivered'];

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
      function money(n) { return '\u09F3' + Number(n || 0).toLocaleString('en-IN'); }

      var table = $('#ordersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        createdRow: function (row, data) {
          $(row).attr('data-number', data.order_number);
        },
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No orders yet',
          zeroRecords: 'No matching orders',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select order ' + d + '" />'; } },
          { data: 'customer', name: 'customer', orderable: false, searchable: true },
          { data: 'placed', orderable: false, searchable: false },
          { data: 'pieces', orderable: false, searchable: false, render: function (d) {
              return '<span class="count-pill">' + d + '</span>';
          } },
          { data: 'total', name: 'total', searchable: false, render: function (d) {
              return '<span class="om-money">' + money(d) + '</span>';
          } },
          { data: 'status_label', orderable: false, searchable: false },
          { data: 'courier', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#orderSearch').on('input', function () { table.search(this.value).draw(); });

      /* ---------- copy order number ---------- */
      $(document).on('click', '.js-copy', function (e) {
        e.stopPropagation();
        var $btn = $(this);
        var text = String($btn.data('copy') || '');
        if (!text) return;

        // give feedback immediately: clipboard writes can stall or be blocked,
        // and the click should never feel dead
        $btn.addClass('is-copied');
        var $label = $btn.find('.copy-label');
        if ($label.length) {
          $label.data('original', $label.data('original') || $label.text()).text('Copied');
        }
        setTimeout(function () {
          $btn.removeClass('is-copied');
          var $l = $btn.find('.copy-label');
          if ($l.length) $l.text($l.data('original') || 'Copy');
        }, 1500);

        window.hbToast('Copied ' + text);

        // then actually copy, using whichever route the browser allows
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.top = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
        document.body.removeChild(ta);

        if (!ok && navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(text).catch(function () {});
        }
      });

      /* ---------- Bulk ---------- */
      function selectedIds() {
        return $('.row-check:checked').map(function () { return Number(this.value); }).get();
      }
      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#bulkStatus').prop('disabled', n === 0).val('');
        $('#sendCourier').prop('disabled', n === 0).find('span').text(
          n ? 'Send to {{ $courierName }} (' + n + ')' : 'Send to {{ $courierName }}'
        );
        $('#selectAllOrders').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#ordersTable').on('change', '.row-check', refreshBulk);
      $('#selectAllOrders').on('change', function () {
        $('.row-check').prop('checked', this.checked);
        refreshBulk();
      });
      table.on('draw', function () {
        $('#selectAllOrders').prop('checked', false).prop('indeterminate', false);
        refreshBulk();
      });

      $('#bulkDelete').on('click', function () {
        var ids = selectedIds();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected order' + (ids.length > 1 ? 's' : '') + '? This cannot be undone.')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkDelete, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected orders.'); $btn.prop('disabled', false); });
      });

      $('#bulkStatus').on('change', function () {
        var status = this.value;
        var ids = selectedIds();
        if (!status || !ids.length) return;
        var $sel = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkStatus, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids, status: status }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) {
            window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not update those orders.');
          })
          .always(function () { $sel.prop('disabled', false); });
      });

      /* ---------- Send to SteadFast ---------- */
      $('#sendCourier').on('click', function () {
        var ids = selectedIds();
        if (!ids.length) return;
        if (!window.confirm('Send ' + ids.length + ' order' + (ids.length > 1 ? 's' : '') + ' to {{ $courierName }}?\n\nEach one becomes a consignment and moves to “On its way”.')) return;

        var $btn = $(this).prop('disabled', true);
        $btn.find('span').text('Sending…');

        $.ajax({ url: R.courierSend, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) {
            window.hbToast(res.message);
            if (res.failed > 0 && res.results) {
              var bad = res.results.filter(function (r) { return !r.ok; })
                .map(function (r) { return r.order + ': ' + r.message; })
                .join('\n');
              window.alert('Some orders could not be sent:\n\n' + bad);
            }
            table.ajax.reload(null, false);
          })
          .fail(function (xhr) {
            window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not reach SteadFast.');
          })
          .always(function () { refreshBulk(); });
      });

      /* ---------- Detail ---------- */
      var modal = document.getElementById('orderModal');
      var form = document.getElementById('omForm');
      var errBox = document.getElementById('omError');
      var currentNumber = null;
      var currentStatus = null;

      function initials(name) {
        var p = String(name || '').trim().split(/\s+/);
        return (((p[0] || '')[0] || '') + ((p[1] || '')[0] || '')).toUpperCase();
      }

      function paintStage(status) {
        var idx = FLOW.indexOf(status);
        var cancelled = status === 'cancelled';
        var html = '';
        FLOW.forEach(function (key, i) {
          var state = cancelled ? 'is-idle' : (i < idx ? 'is-done' : (i === idx ? 'is-current' : 'is-idle'));
          html += '<span class="om-step ' + state + '">'
            + '<span class="om-dot">' + (i < idx && !cancelled ? '✓' : i + 1) + '</span>'
            + '<span class="om-step-label">' + esc(STAGES[key]) + '</span></span>';
        });
        $('#omStage').html(html).toggleClass('is-cancelled', cancelled);
      }

      function paintActions(order) {
        var $box = $('#omActions').empty();
        if (!order.next_states || !order.next_states.length) {
          $box.html('<p class="om-closed">This order is closed. No further action needed.</p>');
          return;
        }
        order.next_states.forEach(function (s) {
          var cls = s.danger ? 'btn btn-ghost om-danger' : 'btn btn-primary';
          $box.append('<button type="button" class="' + cls + ' om-move" data-status="' + s.status + '">'
            + esc(s.status === 'cancelled' ? 'Cancel order' : 'Mark ' + s.label.toLowerCase()) + '</button>');
        });
      }

      function paintCourier(c) {
        var $box = $('#omCourierBox');
        if (!c || !c.sent) { $box.prop('hidden', true); return; }
        $box.prop('hidden', false);
        $('#omConsignmentId').text('#' + c.consignment_id);
        $('#omTrackingCode').text(c.tracking_code || '—');
        $('#omCourierStatus').text(c.status_label || c.status || '—');
        $('#omCourierSent').text(c.sent_at || '—');
      }

      $('#omCourierRefresh').on('click', function (e) {
        e.stopPropagation();
        var $btn = $(this).prop('disabled', true).text('Refreshing…');
        $.ajax({
          url: R.courierRefresh.replace('__NUM__', encodeURIComponent(currentNumber)),
          type: 'POST',
          headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        }).done(function (res) {
          $('#omCourierStatus').text(res.label || res.status);
          window.hbToast(res.message);
        }).fail(function (xhr) {
          window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not refresh the courier status.');
        }).always(function () { $btn.prop('disabled', false).text('Refresh courier status'); });
      });

      function paintItems(items) {
        var html = items.map(function (it) {
          var thumb = it.image
            ? '<img src="' + esc(it.image) + '" alt="" />'
            : '<span class="om-art" style="background:' + esc(it.tint || '#F3EAE0') + '"><svg viewBox="0 0 200 200"><use href="#' + esc(it.art || 'art-earrings') + '"/></svg></span>';
          return '<div class="om-item">'
            + '<span class="om-item-thumb">' + thumb + '</span>'
            + '<div class="om-item-body"><p class="om-item-name">' + esc(it.name) + '</p>'
            + '<p class="om-item-variant">' + esc(it.variant || '') + (it.gift ? ' · gift wrap' : '') + '</p></div>'
            + '<div class="om-item-figures"><p class="om-item-price">' + money(it.line_total) + '</p>'
            + '<p class="om-item-qty">' + it.qty + ' × ' + money(it.price) + '</p></div></div>';
        }).join('');
        $('#omItems').html(html || '<p class="om-item-variant">No pieces recorded.</p>');
      }

      function paintTotals(t) {
        var rows = '<div><span>Subtotal</span><span>' + money(t.subtotal) + '</span></div>';
        if (t.discount) rows += '<div class="is-discount"><span>Discount' + (t.promo ? ' (' + esc(t.promo) + ')' : '') + '</span><span>−' + money(t.discount) + '</span></div>';
        rows += '<div><span>Delivery</span><span>' + (t.delivery ? money(t.delivery) : '<span class="is-free">Free</span>') + '</span></div>';
        rows += '<div class="is-total"><span>Total</span><span>' + money(t.total) + '</span></div>';
        $('#omTotals').html(rows);
      }

      function openOrder(o) {
        currentNumber = o.number;
        currentStatus = o.status;
        errBox.classList.remove('show');
        errBox.textContent = '';

        document.getElementById('omNumber').textContent = o.number;
        $('#omCopy').attr('data-copy', o.number).attr('aria-label', 'Copy order number ' + o.number);
        document.getElementById('orderModalTitle').textContent = o.customer.name + ' · ' + o.customer.phone;
        document.getElementById('omPlaced').textContent = 'Placed ' + (o.placed || '—');
        $('#omStatus').text(o.status_label).attr('class', 'pill ' + o.status_class);

        paintStage(o.status);
        paintActions(o);
        paintItems(o.items);
        paintTotals(o.totals);
        paintCourier(o.courier);

        document.getElementById('omName').value = o.customer.name || '';
        document.getElementById('omPhone').value = o.customer.phone || '';
        document.getElementById('omAddress').value = o.customer.address || '';
        document.getElementById('omTracking').value = o.tracking_number || '';
        document.getElementById('omNote').value = o.admin_note || '';

        modal.classList.add('open');
      }

      function close() { modal.classList.remove('open'); }

      function loadOrder(number) {
        return $.getJSON(R.show.replace('__NUM__', encodeURIComponent(number)));
      }

      $('#ordersTable tbody').on('click', '.act-view', function () {
        loadOrder($(this).closest('tr').data('number')).done(openOrder)
          .fail(function () { window.hbToast('Could not open that order.'); });
      });

      // make the whole row openable, except the checkbox and buttons
      $('#ordersTable tbody').on('click', 'tr', function (e) {
        if ($(e.target).closest('input, button, a, .row-actions').length) return;
        var number = $(this).data('number');
        if (number) loadOrder(number).done(openOrder);
      });

      // deep link from the bell: /admin/orders?open=HB00001234
      var openNumber = new URLSearchParams(window.location.search).get('open');
      if (openNumber) {
        loadOrder(openNumber).done(function (o) {
          openOrder(o);
          history.replaceState({}, '', window.location.pathname);
        }).fail(function () { window.hbToast('That order could not be found.'); });
      }

      $('#orderModal').on('click', '.om-move', function () {
        var status = $(this).data('status');
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.status.replace('__NUM__', encodeURIComponent(currentNumber)), type: 'PATCH',
          contentType: 'application/json', data: JSON.stringify({ status: status }) })
          .done(function (res) {
            currentStatus = res.status;
            $('#omStatus').text(res.status_label).attr('class', 'pill ' + res.status_class);
            paintStage(res.status);
            paintActions(res);
            table.ajax.reload(null, false);
            window.hbToast(res.message);
          })
          .fail(function (xhr) {
            window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not change the status.');
            $btn.prop('disabled', false);
          });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var payload = {
          name: document.getElementById('omName').value,
          phone: document.getElementById('omPhone').value,
          address: document.getElementById('omAddress').value,
          tracking_number: document.getElementById('omTracking').value,
          admin_note: document.getElementById('omNote').value
        };
        var $btn = $('#omSave').prop('disabled', true).text('Saving…');
        $.ajax({ url: R.update.replace('__NUM__', encodeURIComponent(currentNumber)), type: 'PUT',
          contentType: 'application/json', data: JSON.stringify(payload) })
          .done(function (res) { window.hbToast(res.message); })
          .fail(function (xhr) {
            var msg = 'Something went wrong. Please try again.';
            if (xhr.responseJSON && xhr.responseJSON.errors) {
              var k = Object.keys(xhr.responseJSON.errors)[0];
              if (k) msg = xhr.responseJSON.errors[k][0];
            }
            errBox.text(msg).addClass('show');
          })
          .always(function () { $btn.prop('disabled', false).text('Save details'); });
      });

      $('#ordersTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete order ' + name + '? This cannot be undone.')) return;
        $.ajax({ url: R.base + '/' + name, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete the order.'); });
      });

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#omPhone').on('input', function () {
        this.value = String(this.value).replace(/\D/g, '').slice(0, 11);
      });
    })();
  </script>
@endpush
