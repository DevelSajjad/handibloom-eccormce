@extends('admin.layouts.app')

@section('title', page_title('Couriers', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-website.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-courier.css') }}" />
@endpush

@section('content')
  <div class="site-page courier-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Settings',
      'title' => 'Couriers',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openCourierModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add courier</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Delivery <em>partners</em>.</h2>
        <p>Connect one or more courier accounts, then send orders straight from the order list.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-{{ $default?->ready() ? 'sage' : 'clay' }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              @if ($default?->ready())
                <path d="M20 6 9 17l-5-5"/>
              @else
                <circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/>
              @endif
            </svg>
          </span>
        </div>
        <div class="stat-num" style="font-size:19px;line-height:1.3">
          {{ $default ? ($default->ready() ? $default->name.' ready' : $default->name.' not ready') : 'No courier' }}
        </div>
        <div class="stat-label">Default account</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
          </span>
        </div>
        <div class="stat-num" style="font-size:19px;line-height:1.3">{{ $balance === null ? '—' : money($balance) }}</div>
        <div class="stat-label">Merchant balance</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8v8a2 2 0 0 1-1 1.7l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.7l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $sent }}</div>
        <div class="stat-label">Sent to courier</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $pending }}</div>
        <div class="stat-label">Awaiting dispatch</div>
      </article>
    </div>

    <div class="form-error" id="courierError"></div>

    <section class="courier-list" data-reveal>
      @forelse ($couriers as $c)
        <article class="courier-row {{ $c->is_default ? 'is-default' : '' }}" data-id="{{ $c->id }}">
          <span class="courier-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M1 6h13v11H3l-2-4Z"/><path d="M14 9h4l3 4v4h-7z"/><circle cx="6" cy="17" r="1.6"/><circle cx="17" cy="17" r="1.6"/></svg>
          </span>

          <div class="courier-main">
            <div class="courier-title-row">
              <h3>{{ $c->name }}</h3>
              @if ($c->is_default)
                <span class="courier-badge is-default">Default</span>
              @endif
              @if ($c->ready())
                <span class="courier-badge is-ready">Ready</span>
              @else
                <span class="courier-badge is-idle">{{ $c->is_enabled ? 'Needs keys' : 'Disabled' }}</span>
              @endif
              @if ($c->usesCustomBase())
                <span class="courier-badge is-custom" title="Not using the official {{ $c->providerLabel() }} endpoint">Custom base</span>
              @endif
            </div>
            <p class="courier-url">{{ $c->baseUrl() }}</p>
            <p class="courier-meta">
              {{ $c->providerLabel() }}
              @if ($c->api_key) · key ending {{ substr($c->api_key, -4) }} @endif
              @if ($c->secret_key) · secret {{ $c->secretMasked() }} @endif
            </p>
          </div>

          <div class="courier-actions">
            <button type="button" class="row-act act-test" title="Test connection" aria-label="Test connection">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/></svg>
            </button>
            @if (! $c->is_default)
              <button type="button" class="row-act act-default" title="Make default" aria-label="Make default">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/></svg>
              </button>
            @endif
            <button type="button" class="row-act act-edit" title="Edit" aria-label="Edit courier">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            </button>
            <button type="button" class="row-act act-del" title="Delete" aria-label="Delete courier" data-name="{{ $c->name }}">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
            </button>
          </div>
        </article>
      @empty
        <div class="courier-empty">
          <p>No courier accounts yet.</p>
          <button class="btn btn-primary" id="openCourierModalEmpty">Add your first courier</button>
        </div>
      @endforelse
    </section>

    <section class="card courier-help" data-reveal>
      <h2>How sending works</h2>
      <ol class="courier-steps">
        <li><span>1</span>Add a courier account and paste its <strong>base URL</strong>, API key and secret key.</li>
        <li><span>2</span>Press <strong>Test connection</strong> to confirm the base URL and credentials answer.</li>
        <li><span>3</span>Select orders on the <a href="{{ route('admin.orders') }}">Orders</a> screen and press <strong>Send to courier</strong>.</li>
        <li><span>4</span>Consignment ID and tracking code are stored on the order; it moves to <strong>On its way</strong>.</li>
      </ol>
      <p class="courier-note">
        The base URL is the API root, not the website — for SteadFast that is
        <code>{{ $defaultBase['steadfast'] }}</code>. Point it at a sandbox or proxy if you need to.
      </p>
    </section>

    {{-- Add / edit courier --}}
    <div class="modal" id="courierModal" aria-hidden="true">
      <div class="modal-card modal-card--courier" role="dialog" aria-modal="true" aria-labelledby="courierModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="courierModalTitle">Add courier</h3>
            <p>Connection details for a delivery partner.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="courierForm">
          <input type="hidden" id="courierId" />
          <div class="modal-body courier-edit-body">
            <div class="form-error" id="courierFormError"></div>

            <div class="site-grid">
              <label class="fld"><span>Display name</span>
                <input type="text" id="cName" name="name" maxlength="80" placeholder="SteadFast" required />
              </label>
              <label class="fld"><span>Provider</span>
                <select id="cProvider" name="provider">
                  @foreach ($providers as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                  @endforeach
                </select>
              </label>

              <label class="fld span-2"><span>Base URL</span>
                <input type="text" id="cBase" name="base_url" maxlength="255"
                       placeholder="{{ $defaultBase['steadfast'] }}"
                       value="{{ $defaultBase['steadfast'] }}" required spellcheck="false" />
                <span class="hint-box">
                  The API root, ending in <code>/api/v1</code> — not the website address.
                  Change it only for a sandbox or proxy; it must be https on the provider's own domain.
                </span>
              </label>

              <label class="fld"><span>API key</span>
                <input type="text" id="cApiKey" name="api_key" maxlength="255" autocomplete="off" spellcheck="false" placeholder="Your merchant API key" />
              </label>
              <label class="fld"><span>Secret key</span>
                <input type="password" id="cSecret" name="secret_key" maxlength="255" autocomplete="new-password" placeholder="Your merchant secret key" />
                <span class="hint-box" id="cSecretHint">Leave blank to keep the current key.</span>
              </label>

              <label class="fld"><span>Courier phone <small>optional</small></span>
                <input type="tel" id="cPhone" name="phone" inputmode="numeric" maxlength="11" placeholder="01712 345678" />
              </label>
              <div class="fld">
                <span>Status</span>
                <label class="field-toggle courier-toggle"><input type="checkbox" id="cEnabled" name="is_enabled" value="1" checked /> Enabled</label>
              </div>

              <label class="fld span-2"><span>Note <small>optional</small></span>
                <input type="text" id="cNote" name="note" maxlength="500" placeholder="Anything to remember about this account" />
              </label>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="courierSubmit">Add courier</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var CSRF = document.querySelector('meta[name="csrf-token"]').content;

      var R = {
        base: @json(route('admin.settings.courier')),
        edit: @json(route('admin.settings.courier.edit', ['courier' => '__ID__'])),
        test: @json(route('admin.settings.courier.test', ['courier' => '__ID__'])),
        makeDefault: @json(route('admin.settings.courier.default', ['courier' => '__ID__']))
      };

      var DEFAULT_BASE = @json($defaultBase);
      var modal = document.getElementById('courierModal');
      var form = document.getElementById('courierForm');
      var errBox = document.getElementById('courierFormError');
      var submitBtn = document.getElementById('courierSubmit');
      var pageError = document.getElementById('courierError');

      function close() { modal.classList.remove('open'); }

      $('#cProvider').on('change', function () {
        var provider = this.value;
        var base = DEFAULT_BASE[provider];
        // only auto-fill when adding, or when the field still holds another provider's default
        var current = document.getElementById('cBase').value.trim();
        var isDefault = Object.keys(DEFAULT_BASE).some(function (k) { return DEFAULT_BASE[k] === current; });
        if (base && (!current || isDefault)) document.getElementById('cBase').value = base;
      });

      function resetForm() {
        form.reset();
        document.getElementById('courierId').value = '';
        document.getElementById('cBase').value = DEFAULT_BASE.steadfast || '';
        document.getElementById('cEnabled').checked = true;
        $('#cProvider').val('steadfast');
        document.getElementById('cSecretHint').textContent = 'Leave blank to keep the current key.';
        errBox.classList.remove('show');
        errBox.textContent = '';
      }

      function openAdd() {
        resetForm();
        document.getElementById('courierModalTitle').textContent = 'Add courier';
        submitBtn.textContent = 'Add courier';
        modal.classList.add('open');
      }

      function openEdit(c) {
        resetForm();
        document.getElementById('courierModalTitle').textContent = 'Edit courier';
        submitBtn.textContent = 'Save changes';
        document.getElementById('courierId').value = c.id;
        document.getElementById('cName').value = c.name || '';
        $('#cProvider').val(c.provider || 'steadfast');
        document.getElementById('cBase').value = c.base_url || '';
        document.getElementById('cApiKey').value = c.api_key || '';
        document.getElementById('cPhone').value = c.phone || '';
        document.getElementById('cNote').value = c.note || '';
        document.getElementById('cEnabled').checked = !!c.is_enabled;
        document.getElementById('cSecretHint').textContent = c.has_secret
          ? 'Saved (' + c.secret_masked + '). Leave blank to keep it.'
          : 'No secret saved yet.';
        modal.classList.add('open');
      }

      $('#openCourierModal').on('click', openAdd);
      $('#openCourierModalEmpty').on('click', openAdd);
      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#cPhone').on('input', function () { this.value = String(this.value).replace(/\D/g, '').slice(0, 11); });

      $('.courier-list').on('click', '.act-edit', function () {
        var id = $(this).closest('.courier-row').data('id');
        $.getJSON(R.edit.replace('__ID__', id)).done(openEdit)
          .fail(function () { window.hbToast('Could not load that courier.'); });
      });

      $('.courier-list').on('click', '.act-test', function () {
        var id = $(this).closest('.courier-row').data('id');
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.test.replace('__ID__', id), type: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } })
          .done(function (res) { window.hbToast(res.message); setTimeout(function () { location.reload(); }, 900); })
          .fail(function (xhr) { window.hbToast((xhr.responseJSON && xhr.responseJSON.message) || 'Could not connect.'); })
          .always(function () { $btn.prop('disabled', false); });
      });

      $('.courier-list').on('click', '.act-default', function () {
        var id = $(this).closest('.courier-row').data('id');
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.makeDefault.replace('__ID__', id), type: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } })
          .done(function (res) { window.hbToast(res.message); location.reload(); })
          .fail(function (xhr) { window.hbToast((xhr.responseJSON && xhr.responseJSON.message) || 'Could not change the default.'); $btn.prop('disabled', false); });
      });

      $('.courier-list').on('click', '.act-del', function () {
        var id = $(this).closest('.courier-row').data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete ' + name + '? Orders linked to it will not be removed.')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } })
          .done(function (res) { window.hbToast(res.message); location.reload(); })
          .fail(function (xhr) { window.hbToast((xhr.responseJSON && xhr.responseJSON.message) || 'Could not delete the courier.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('courierId').value;
        var payload = {
          name: document.getElementById('cName').value,
          provider: $('#cProvider').val(),
          base_url: document.getElementById('cBase').value,
          api_key: document.getElementById('cApiKey').value,
          secret_key: document.getElementById('cSecret').value,
          phone: document.getElementById('cPhone').value,
          note: document.getElementById('cNote').value,
          is_enabled: document.getElementById('cEnabled').checked
        };

        submitBtn.disabled = true;
        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: id ? 'PUT' : 'POST',
          contentType: 'application/json',
          headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
          data: JSON.stringify(payload)
        }).done(function (res) {
          close();
          window.hbToast(res.message);
          location.reload();
        }).fail(function (xhr) {
          var msg = 'Something went wrong.';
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
