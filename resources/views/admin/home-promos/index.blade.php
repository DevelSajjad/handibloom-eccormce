@extends('admin.layouts.app')

@section('title', page_title('Home Décor', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-promos.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-home-promos.css') }}" />
@endpush

@section('content')
  <div class="promos-page hp-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Studio',
      'title' => 'Home Décor',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openPromoModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add section</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">The décor <em>feature</em>.</h2>
        <p>The "Little Details, Big Happiness" block on the home page. The topmost active section is the one shown.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="8.5" cy="8.5" r="1.6"/><path d="m21 15.5-5-5L5 21"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Sections</div>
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
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16V4h12l4 4v12H4Z"/><path d="m4 16 5-5 4 4 3-3 4 4"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['withPhoto'] }}</div>
        <div class="stat-label">With a photo</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </span>
        </div>
        <div class="stat-num" style="font-size:17px;line-height:1.3">{{ $stats['showing'] }}</div>
        <div class="stat-label">Showing now</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All sections</h2>
            <p>Lowest position wins. Select several to show, hide, or delete.</p>
          </div>
          <div class="table-tools">
            <select id="bulkStatus" class="bulk-status" disabled aria-label="Show or hide selected sections">
              <option value="">Set visibility…</option>
              <option value="1">Show</option>
              <option value="0">Hide</option>
            </select>
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="promoSearch" placeholder="Search sections…" aria-label="Search sections" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="homePromosTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllPromos" aria-label="Select all sections on this page" /></th>
              <th>Section</th>
              <th>Position</th>
              <th>Visibility</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit section --}}
    <div class="modal" id="promoModal" aria-hidden="true">
      <div class="modal-card modal-card--hp" role="dialog" aria-modal="true" aria-labelledby="promoModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="promoModalTitle">Add section</h3>
            <p>Compose the décor block shown on the home page.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="promoForm">
          <input type="hidden" id="promoId" />
          <div class="modal-body hp-edit-body">
            <div class="form-error" id="promoError"></div>

            <div class="hp-layout">
              <div class="hp-form-col">
                <label class="fld"><span>Kicker <small>optional</small></span>
                  <input type="text" id="pKicker" name="kicker" maxlength="80" placeholder="Handmade candles & décor" />
                </label>

                <div class="hp-two">
                  <label class="fld"><span>Title line</span>
                    <input type="text" id="pTitleTop" name="title_top" maxlength="80" placeholder="Little Details" required />
                  </label>
                  <label class="fld"><span>Accent line <small>optional</small></span>
                    <input type="text" id="pTitleAccent" name="title_accent" maxlength="80" placeholder="Big Happiness" />
                  </label>
                </div>

                <label class="fld"><span>Body copy</span>
                  <textarea id="pBody" name="body" rows="3" maxlength="600" placeholder="Beautiful handmade candles and decorative pieces…"></textarea>
                </label>

                <div class="hp-two">
                  <label class="fld"><span>Button label <small>optional</small></span>
                    <input type="text" id="pButton" name="button_label" maxlength="60" placeholder="Explore Home Décor" />
                  </label>
                  <label class="fld"><span>Button link <small>optional</small></span>
                    <input type="text" id="pLink" name="link_url" maxlength="255" placeholder="/shop?cat=decor" />
                  </label>
                </div>

                <div class="hp-two">
                  <label class="fld"><span>Artwork symbol</span>
                    <select id="pArt" name="art">
                      @foreach ($artSymbols as $symbol)
                        <option value="{{ $symbol }}">{{ $symbol }}</option>
                      @endforeach
                    </select>
                  </label>
                  <label class="fld"><span>Position</span>
                    <input type="number" id="pPosition" name="position" min="0" value="0" />
                  </label>
                </div>

                <label class="field-toggle hp-toggle"><input type="checkbox" id="pActive" name="is_active" value="1" checked /> Shown on the home page</label>
              </div>

              <div class="hp-side-col">
                <span class="hp-side-label">Artwork</span>
                <div class="hp-drop" id="hpDrop">
                  <input type="file" id="pImage" accept="image/*" hidden />
                  <div class="hp-drop-empty" id="hpDropEmpty">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16V4h12l4 4v12H4Z"/><path d="m4 16 5-5 4 4 3-3 4 4"/></svg>
                    <span>Drop a photo or <button type="button" class="hp-browse" id="hpBrowse">browse</button></span>
                  </div>
                  <img class="hp-drop-img" id="hpPreview" alt="" hidden />
                  <button type="button" class="hp-clear" id="hpClear" hidden aria-label="Remove photo">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                  </button>
                </div>
                <p class="hp-hint">JPG, PNG or WEBP · landscape works best · up to 4 MB.</p>
                <p class="hp-art-note" id="hpArtNote">Falls back to the artwork symbol when no photo is set.</p>
              </div>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="promoSubmit">Create section</button>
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
        data: @json(route('admin.homePromos.data')),
        base: @json(route('admin.homePromos')),
        edit: @json(route('admin.homePromos.edit', ['promo' => '__ID__'])),
        bulkDelete: @json(route('admin.homePromos.bulkDestroy')),
        bulkStatus: @json(route('admin.homePromos.bulkStatus'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#homePromosTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No sections yet',
          zeroRecords: 'No matching sections',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select section ' + d + '" />'; } },
          { data: 'preview', orderable: false, searchable: true },
          { data: 'position', name: 'position', searchable: false, render: function (d) {
              return '<span class="count-pill">' + d + '</span>';
          } },
          { data: 'status', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#promoSearch').on('input', function () { table.search(this.value).draw(); });

      /* ---------- bulk ---------- */
      function selectedIds() { return $('.row-check:checked').map(function () { return Number(this.value); }).get(); }
      function refreshBulk() {
        var n = $('.row-check:checked').length, total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#bulkStatus').prop('disabled', n === 0).val('');
        $('#selectAllPromos').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#homePromosTable').on('change', '.row-check', refreshBulk);
      $('#selectAllPromos').on('change', function () { $('.row-check').prop('checked', this.checked); refreshBulk(); });
      table.on('draw', function () { $('#selectAllPromos').prop('checked', false).prop('indeterminate', false); refreshBulk(); });

      $('#bulkDelete').on('click', function () {
        var ids = selectedIds();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected section' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkDelete, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected sections.'); $btn.prop('disabled', false); });
      });

      $('#bulkStatus').on('change', function () {
        var v = this.value, ids = selectedIds();
        if (v === '' || !ids.length) return;
        var $sel = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkStatus, type: 'POST', contentType: 'application/json',
          data: JSON.stringify({ ids: ids, is_active: v === '1' }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not update visibility.'); })
          .always(function () { $sel.prop('disabled', false); });
      });

      /* ---------- modal ---------- */
      var modal = document.getElementById('promoModal');
      var form = document.getElementById('promoForm');
      var errBox = document.getElementById('promoError');
      var submitBtn = document.getElementById('promoSubmit');
      var fileInput = document.getElementById('pImage');
      var drop = document.getElementById('hpDrop');
      var preview = document.getElementById('hpPreview');
      var dropEmpty = document.getElementById('hpDropEmpty');
      var clearBtn = document.getElementById('hpClear');
      var removeImage = false;

      function showPreview(src) {
        if (src) {
          preview.src = src; preview.hidden = false; dropEmpty.hidden = true; clearBtn.hidden = false;
          drop.classList.add('has-image');
        } else {
          preview.removeAttribute('src'); preview.hidden = true; dropEmpty.hidden = false; clearBtn.hidden = true;
          drop.classList.remove('has-image');
        }
      }

      function resetForm() {
        form.reset();
        document.getElementById('promoId').value = '';
        document.getElementById('pPosition').value = '0';
        $('#pActive').prop('checked', true);
        errBox.classList.remove('show'); errBox.textContent = '';
        fileInput.value = '';
        removeImage = false;
        showPreview(null);
      }

      function openAdd() {
        resetForm();
        document.getElementById('promoModalTitle').textContent = 'Add section';
        submitBtn.textContent = 'Create section';
        modal.classList.add('open');
      }

      function openEdit(p) {
        resetForm();
        document.getElementById('promoModalTitle').textContent = 'Edit section';
        submitBtn.textContent = 'Save changes';
        document.getElementById('promoId').value = p.id;
        document.getElementById('pKicker').value = p.kicker || '';
        document.getElementById('pTitleTop').value = p.title_top || '';
        document.getElementById('pTitleAccent').value = p.title_accent || '';
        document.getElementById('pBody').value = p.body || '';
        document.getElementById('pButton').value = p.button_label || '';
        document.getElementById('pLink').value = p.link_url || '';
        document.getElementById('pArt').value = p.art || 'art-candle';
        document.getElementById('pPosition').value = p.position;
        $('#pActive').prop('checked', !!p.is_active);
        if (p.image) showPreview(p.image);
        document.getElementById('hpArtNote').textContent = p.image
          ? 'A photo is set — it will be shown instead of the symbol.'
          : 'Falls back to the artwork symbol when no photo is set.';
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $('#openPromoModal').on('click', openAdd);
      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      /* image picker */
      $('#hpBrowse').on('click', function () { fileInput.click(); });
      drop.addEventListener('click', function (e) {
        if (e.target.closest('.hp-clear') || e.target.closest('.hp-browse')) return;
        fileInput.click();
      });
      fileInput.addEventListener('change', function () {
        var f = this.files && this.files[0];
        if (!f) return;
        removeImage = false;
        showPreview(URL.createObjectURL(f));
        document.getElementById('hpArtNote').textContent = 'A photo is set — it will be shown instead of the symbol.';
      });
      clearBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        fileInput.value = '';
        removeImage = true;
        showPreview(null);
        document.getElementById('hpArtNote').textContent = 'Falls back to the artwork symbol when no photo is set.';
      });

      ['dragenter', 'dragover'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.add('is-dragging'); });
      });
      ['dragleave', 'drop'].forEach(function (ev) {
        drop.addEventListener(ev, function (e) { e.preventDefault(); drop.classList.remove('is-dragging'); });
      });
      drop.addEventListener('drop', function (e) {
        var f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
        if (!f) return;
        fileInput.files = e.dataTransfer.files;
        removeImage = false;
        showPreview(URL.createObjectURL(f));
      });

      $('#homePromosTable tbody').on('click', '.act-edit', function () {
        $.getJSON(R.edit.replace('__ID__', $(this).data('id'))).done(openEdit)
          .fail(function () { window.hbToast('Could not load that section.'); });
      });

      $('#homePromosTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!window.confirm('Delete "' + name + '"?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete the section.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('promoId').value;
        var fd = new FormData();
        fd.append('kicker', document.getElementById('pKicker').value);
        fd.append('title_top', document.getElementById('pTitleTop').value);
        fd.append('title_accent', document.getElementById('pTitleAccent').value);
        fd.append('body', document.getElementById('pBody').value);
        fd.append('button_label', document.getElementById('pButton').value);
        fd.append('link_url', document.getElementById('pLink').value);
        fd.append('art', document.getElementById('pArt').value);
        fd.append('position', document.getElementById('pPosition').value);
        fd.append('is_active', $('#pActive').is(':checked') ? '1' : '0');
        if (removeImage) fd.append('remove_image', '1');
        if (fileInput.files && fileInput.files[0]) fd.append('image', fileInput.files[0]);
        if (id) fd.append('_method', 'PUT');

        submitBtn.disabled = true;
        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: 'POST',
          data: fd,
          processData: false,
          contentType: false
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
