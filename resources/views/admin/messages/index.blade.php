@extends('admin.layouts.app')

@section('title', page_title('Messages', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-messages.css') }}" />
@endpush

@section('content')
  <div class="msg-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Workspace',
      'title' => 'Messages',
      'accent' => '',
      'primary' => '',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">What people <em>write in</em>.</h2>
        <p>Everything sent through the contact form. Opening a message marks it read.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">All messages</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-rose">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['unread'] }}</div>
        <div class="stat-label">Unread</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['today'] }}</div>
        <div class="stat-label">Today</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h14v18l-2.3-1.6L14.5 21l-2.5-1.6L9.5 21l-2.2-1.6L5 21Z"/><path d="M9 8h6M9 12h6"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['aboutOrders'] }}</div>
        <div class="stat-label">About an order</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>Inbox</h2>
            <p>Newest first. Select several to mark read or delete.</p>
          </div>
          <div class="table-tools">
            <select id="bulkStatus" class="bulk-status" disabled aria-label="Change status of selected messages">
              <option value="">Set status…</option>
              <option value="read">Read</option>
              <option value="unread">Unread</option>
            </select>
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="msgSearch" placeholder="Search messages…" aria-label="Search messages" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="messagesTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllMessages" aria-label="Select all messages on this page" /></th>
              <th>From</th>
              <th>Message</th>
              <th>Received</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- read a message --}}
    <div class="modal" id="messageModal" aria-hidden="true">
      <div class="modal-card modal-card--message" role="dialog" aria-modal="true" aria-labelledby="messageModalTitle">
        <div class="modal-head msg-modal-head">
          <div class="msg-modal-who">
            <span class="msg-modal-avatar" id="mmAvatar">M</span>
            <div>
              <h3 id="messageModalTitle">Message</h3>
              <p id="mmMeta">—</p>
            </div>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>

        <div class="modal-body msg-read-body">
          <dl class="msg-facts">
            <div><dt>Email</dt><dd id="mmEmail">
              <button type="button" class="js-copy copy-mini" data-copy="" aria-label="Copy email"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg></button>
            </dd></div>
            <div><dt>Topic</dt><dd id="mmTopic">—</dd></div>
            <div id="mmOrderWrap" hidden><dt>Order</dt><dd id="mmOrder">—</dd></div>
          </dl>

          <div class="msg-quote">
            <p id="mmMessage">—</p>
          </div>

          <a class="btn btn-primary msg-reply" id="mmReply" href="#">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
            Reply by email
          </a>
        </div>

        <div class="modal-foot">
          <button type="button" class="btn btn-ghost" id="mmToggle">Mark unread</button>
          <button type="button" class="btn btn-ghost msg-del" id="mmDelete">Delete</button>
          <button type="button" class="btn btn-primary" data-close>Close</button>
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
        data: @json(route('admin.messages.data')),
        base: @json(route('admin.messages')),
        show: @json(route('admin.messages.show', ['message' => '__ID__'])),
        toggle: @json(route('admin.messages.toggle', ['message' => '__ID__'])),
        bulkDelete: @json(route('admin.messages.bulkDestroy')),
        bulkStatus: @json(route('admin.messages.bulkStatus'))
      };

      var table = $('#messagesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No messages yet',
          zeroRecords: 'No matching messages',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select message ' + d + '" />'; } },
          { data: 'sender', orderable: false, searchable: true },
          { data: 'subject', orderable: false, searchable: true },
          { data: 'created_at', orderable: false, searchable: false },
          { data: 'status_label', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#msgSearch').on('input', function () { table.search(this.value).draw(); });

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
        $('#selectAllMessages').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#messagesTable').on('change', '.row-check', refreshBulk);
      $('#selectAllMessages').on('change', function () { $('.row-check').prop('checked', this.checked); refreshBulk(); });
      table.on('draw', function () { $('#selectAllMessages').prop('checked', false).prop('indeterminate', false); refreshBulk(); });

      $('#bulkDelete').on('click', function () {
        var ids = selectedIds();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected message' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkDelete, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected messages.'); $btn.prop('disabled', false); });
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

      /* ---------- read modal ---------- */
      var modal = document.getElementById('messageModal');
      var current = null;

      function initials(name) {
        var p = String(name || '').trim().split(/\s+/);
        return (((p[0] || '')[0] || '') + ((p[1] || '')[0] || '')).toUpperCase() || 'M';
      }

      function openMessage(m) {
        current = m;
        document.getElementById('mmAvatar').textContent = initials(m.name);
        document.getElementById('messageModalTitle').textContent = m.name;
        document.getElementById('mmMeta').textContent = 'Received ' + (m.received || '');
        document.getElementById('mmTopic').textContent = m.topic || '—';
        var emailEl = document.getElementById('mmEmail');
        emailEl.childNodes[0].nodeValue = m.email;
        emailEl.querySelector('.js-copy').setAttribute('data-copy', m.email);
        document.getElementById('mmMessage').textContent = m.message || '';
        document.getElementById('mmOrderWrap').hidden = !m.order_number;
        document.getElementById('mmOrder').textContent = m.order_number || '—';
        var reply = document.getElementById('mmReply');
        reply.href = 'mailto:' + m.email + '?subject=' + encodeURIComponent('Re: ' + (m.topic || 'your message'));
        modal.classList.add('open');
        table.ajax.reload(null, false);
      }

      function load(id) {
        return $.getJSON(R.show.replace('__ID__', id));
      }
      function close() { modal.classList.remove('open'); }

      $('#messagesTable tbody').on('click', '.act-view', function (e) {
        e.stopPropagation();
        load($(this).data('id')).done(openMessage).fail(function () { window.hbToast('Could not open that message.'); });
      });
      $('#messagesTable tbody').on('click', 'tr', function (e) {
        if ($(e.target).closest('input, button, a, .row-actions').length) return;
        var id = $(this).find('.act-view').data('id');
        if (id) load(id).done(openMessage);
      });

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#mmToggle').on('click', function () {
        if (!current) return;
        $.post(R.toggle.replace('__ID__', current.id))
          .done(function (res) { window.hbToast(res.message); table.ajax.reload(null, false); })
          .fail(function () { window.hbToast('Could not update that message.'); });
      });

      $('#mmDelete').on('click', function () {
        if (!current) return;
        if (!window.confirm('Delete this message?')) return;
        $.ajax({ url: R.base + '/' + current.id, type: 'DELETE' })
          .done(function (res) { close(); table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete that message.'); });
      });

      /* deep link from the bell: /admin/messages?open=12 */
      var params = new URLSearchParams(window.location.search);
      var openId = params.get('open');
      if (openId) {
        load(openId).done(openMessage).fail(function () { window.hbToast('That message no longer exists.'); });
        history.replaceState({}, '', window.location.pathname);
      }
    })();
  </script>
@endpush
