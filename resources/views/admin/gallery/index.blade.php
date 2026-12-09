@extends('admin.layouts.app')

@section('title', page_title('Real Moments', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-promos.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-gallery.css') }}" />
@endpush

@section('content')
  <div class="promos-page gallery-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Studio',
      'title' => 'Real Moments',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openItemModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add moment</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Real creations, <em>real moments</em>.</h2>
        <p>The photo strip on the home page. Low positions appear first — the grid shows the first six.</p>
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
        <div class="stat-label">Moments</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['active'] }}</div>
        <div class="stat-label">Visible</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16V4h12l4 4v12H4Z"/><path d="m4 16 5-5 4 4 3-3 4 4"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['photos'] }}</div>
        <div class="stat-label">With a photo</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All moments</h2>
            <p>Select several to show, hide, or delete.</p>
          </div>
          <div class="table-tools">
            <select id="bulkStatus" class="bulk-status" disabled aria-label="Show or hide selected moments">
              <option value="">Set visibility…</option>
              <option value="1">Show</option>
              <option value="0">Hide</option>
            </select>
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="gallerySearch" placeholder="Search moments…" aria-label="Search moments" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="galleryTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllItems" aria-label="Select all moments on this page" /></th>
              <th>Moment</th>
              <th>Position</th>
              <th>Visibility</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit moment --}}
    <div class="modal" id="itemModal" aria-hidden="true">
      <div class="modal-card modal-card--moment" role="dialog" aria-modal="true" aria-labelledby="itemModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="itemModalTitle">Add moment</h3>
            <p>A photo or artwork tile for the home strip.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="itemForm">
          <input type="hidden" id="itemId" />
          <div class="modal-body moment-edit-body">
            <div class="form-error" id="itemError"></div>

            <div class="moment-layout">
              <div class="moment-form-col">
                <label class="fld"><span>Caption <small>optional</small></span>
                  <input type="text" id="gCaption" name="caption" maxlength="120" placeholder="Blush earrings on the studio table" />
                </label>
                <label class="fld"><span>Link <small>optional</small></span>
                  <input type="text" id="gLink" name="link_url" maxlength="255" placeholder="/product/pink-blossom" />
                </label>
                <div class="moment-two">
                  <label class="fld"><span>Artwork symbol</span>
                    <select id="gArt" name="art">
                      @foreach ($artSymbols as $symbol)
                        <option value="{{ $symbol }}">{{ $symbol }}</option>
                      @endforeach
                    </select>
                  </label>
                  <label class="fld"><span>Position</span>
                    <input type="number" id="gPosition" name="position" min="0" value="0" />
                  </label>
                </div>
                <label class="field-toggle moment-toggle"><input type="checkbox" id="gActive" name="is_active" value="1" checked /> Shown on the home page</label>
              </div>

              <div class="moment-side-col">
                <span class="side-label">Photo</span>
                <div class="moment-drop" id="gDrop">
                  <input type="file" id="gImage" accept="image/*" hidden />
                  <div class="moment-empty" id="gEmpty">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16V4h12l4 4v12H4Z"/><path d="m4 16 5-5 4 4 3-3 4 4"/></svg>
                    <span>Drop a photo or <button type="button" class="moment-browse" id="gBrowse">browse</button></span>
                  </div>
                  <img class="moment-img" id="gPreview" alt="" hidden />
                  <button type="button" class="moment-clear" id="gClear" hidden aria-label="Remove photo">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                  </button>
                </div>
                <p class="moment-hint">Square works best · JPG, PNG or WEBP · up to 4 MB.</p>
                <p class="moment-note" id="gArtNote">Falls back to the artwork symbol when no photo is set.</p>
              </div>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="itemSubmit">Add moment</button>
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
        data: @json(route('admin.gallery.data')),
        base: @json(route('admin.gallery')),
        edit: @json(route('admin.gallery.edit', ['item' => '__ID__'])),
        bulkDelete: @json(route('admin.gallery.bulkDestroy')),
        bulkStatus: @json(route('admin.gallery.bulkStatus'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#galleryTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No moments yet',
          zeroRecords: 'No matching moments',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select moment ' + d + '" />'; } },
          { data: 'preview', orderable: false, searchable: true },
          { data: 'position', name: 'position', searchable: false, render: function (d) {
              return '<span class="count-pill">' + d + '</span>';
          } },
          { data: 'status', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#gallerySearch').on('input', function () { table.search(this.value).draw(); });

      /* bulk */
      function selectedIds() { return $('.row-check:checked').map(function () { return Number(this.value); }).get(); }
      function refreshBulk() {
        var n = $('.row-check:checked').length, total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#bulkStatus').prop('disabled', n === 0).val('');
        $('#selectAllItems').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#galleryTable').on('change', '.row-check', refreshBulk);
      $('#selectAllItems').on('change', function () { $('.row-check').prop('checked', this.checked); refreshBulk(); });
      table.on('draw', function () { $('#selectAllItems').prop('checked', false).prop('indeterminate', false); refreshBulk(); });

      $('#bulkDelete').on('click', function () {
        var ids = selectedIds();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected moment' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulkDelete, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected moments.'); $btn.prop('disabled', false); });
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

      /* modal */
      var modal = document.getElementById('itemModal');
      var form = document.getElementById('itemForm');
      var errBox = document.getElementById('itemError');
      var submitBtn = document.getElementById('itemSubmit');
      var fileInput = document.getElementById('gImage');
      var drop = document.getElementById('gDrop');
      var preview = document.getElementById('gPreview');
      var empty = document.getElementById('gEmpty');
      var clearBtn = document.getElementById('gClear');
      var removeImage = false;

      function showPreview(src) {
        if (src) {
          preview.src = src; preview.hidden = false; empty.hidden = true; clearBtn.hidden = false;
          drop.classList.add('has-image');
        } else {
          preview.removeAttribute('src'); preview.hidden = true; empty.hidden = false; clearBtn.hidden = true;
          drop.classList.remove('has-image');
        }
      }

      function resetForm() {
        form.reset();
        document.getElementById('itemId').value = '';
        document.getElementById('gPosition').value = '0';
        $('#gActive').prop('checked', true);
        errBox.classList.remove('show'); errBox.textContent = '';
        fileInput.value = '';
        removeImage = false;
        showPreview(null);
      }

      function openAdd() {
        resetForm();
        document.getElementById('itemModalTitle').textContent = 'Add moment';
        submitBtn.textContent = 'Add moment';
        modal.classList.add('open');
      }

      function openEdit(g) {
        resetForm();
        document.getElementById('itemModalTitle').textContent = 'Edit moment';
        submitBtn.textContent = 'Save changes';
        document.getElementById('itemId').value = g.id;
        document.getElementById('gCaption').value = g.caption || '';
        document.getElementById('gLink').value = g.link_url || '';
        document.getElementById('gArt').value = g.art || 'art-earrings';
        document.getElementById('gPosition').value = g.position;
        $('#gActive').prop('checked', !!g.is_active);
        if (g.image) showPreview(g.image);
        document.getElementById('gArtNote').textContent = g.image
          ? 'A photo is set — it will be shown instead of the symbol.'
          : 'Falls back to the artwork symbol when no photo is set.';
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $('#openItemModal').on('click', openAdd);
      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#gBrowse').on('click', function () { fileInput.click(); });
      drop.addEventListener('click', function (e) {
        if (e.target.closest('.moment-clear') || e.target.closest('.moment-browse')) return;
        fileInput.click();
      });
      fileInput.addEventListener('change', function () {
        var f = this.files && this.files[0];
        if (!f) return;
        removeImage = false;
        showPreview(URL.createObjectURL(f));
        document.getElementById('gArtNote').textContent = 'A photo is set — it will be shown instead of the symbol.';
      });
      clearBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        fileInput.value = '';
        removeImage = true;
        showPreview(null);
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

      $('#galleryTable tbody').on('click', '.act-edit', function () {
        $.getJSON(R.edit.replace('__ID__', $(this).data('id'))).done(openEdit)
          .fail(function () { window.hbToast('Could not load that moment.'); });
      });

      $('#galleryTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id'), name = $(this).data('name');
        if (!window.confirm('Delete "' + name + '"?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete the moment.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('itemId').value;
        var fd = new FormData();
        fd.append('caption', document.getElementById('gCaption').value);
        fd.append('link_url', document.getElementById('gLink').value);
        fd.append('art', document.getElementById('gArt').value);
        fd.append('position', document.getElementById('gPosition').value);
        fd.append('is_active', $('#gActive').is(':checked') ? '1' : '0');
        if (removeImage) fd.append('remove_image', '1');
        if (fileInput.files && fileInput.files[0]) fd.append('image', fileInput.files[0]);
        if (id) fd.append('_method', 'PUT');

        submitBtn.disabled = true;
        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: 'POST', data: fd, processData: false, contentType: false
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
