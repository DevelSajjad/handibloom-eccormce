@extends('admin.layouts.app')

@section('title', page_title('Hero Slider', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-slider.css') }}" />
@endpush

@section('content')
  @include('admin.partials.topbar', [
    'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Studio',
    'title' => 'Hero',
    'accent' => 'Slider',
    'primary' => '<button class="btn btn-primary" id="openSliderModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add slide</span></button>',
  ])

  <div class="page-head" data-reveal>
    <div>
      <h2 class="greeting">The <em>hero</em> slider.</h2>
      <p>Manage the slides that greet everyone on your storefront.</p>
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
      <div class="stat-label">Total slides</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-sage">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['active'] }}</div>
      <div class="stat-label">Live on storefront</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-gold">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['inactive'] }}</div>
      <div class="stat-label">Hidden slides</div>
    </article>
  </div>

  <section class="card table-card" data-reveal>
    <div class="card-pad" style="padding-bottom: 16px">
      <div class="card-head">
        <div>
          <h2>Slides</h2>
          <p>Order, edit, hide or remove hero slides.</p>
        </div>
        <div class="table-tools">
          <div class="dt-search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="sliderSearch" placeholder="Search slides…" aria-label="Search slides" />
          </div>
        </div>
      </div>
    </div>
    <div class="table-scroll">
      <table id="slidersTable" class="dt-table">
        <thead>
          <tr>
            <th>Preview</th>
            <th>Slide</th>
            <th>Position</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </section>

  {{-- Add / edit slide --}}
  <div class="modal" id="sliderModal" aria-hidden="true">
    <div class="modal-card modal-card--slider" role="dialog" aria-modal="true" aria-labelledby="sliderModalTitle">
      <div class="modal-head">
        <div>
          <h3 id="sliderModalTitle">Add slide</h3>
          <p>Upload an image or choose a studio artwork symbol, then set the copy.</p>
        </div>
        <button type="button" class="modal-x" data-close aria-label="Close">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
      <form id="sliderForm" enctype="multipart/form-data">
        <input type="hidden" id="sliderId" />
        <div class="modal-body">
          <div class="form-error" id="sliderError"></div>

          <div class="fld">
            <span>Slide image</span>
            <div class="slider-media">
              <div class="slider-preview">
                <span class="ph" id="sliderPreviewEmpty">No image — artwork symbol is used instead</span>
                <img id="sliderPreview" alt="" hidden />
              </div>
              <div class="slider-media-fields">
                <input type="file" id="sliderImage" name="image" accept="image/*" class="file-input" />
                <label class="remove-image" id="removeImageWrap" hidden>
                  <input type="checkbox" name="remove_image" id="removeImage" value="1" /> Remove current image
                </label>
                <span style="font-size:10.5px;color:var(--muted-2)">JPG, PNG, WEBP or SVG · up to 4 MB · optional</span>
              </div>
            </div>
          </div>

          <div class="fld">
            <span>Frame style</span>
            <div class="frame-picker">
              @foreach ($frames as $key => $label)
                <label class="frame-option">
                  <input type="radio" name="frame" value="{{ $key }}" @checked($key === 'book') />
                  <span class="frame-swatch frame-swatch--{{ $key }}"></span>
                  <span class="frame-name">{{ $label }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="form-grid">
            <label class="fld"><span>Artwork symbol</span>
              <select id="art" name="art">
                @foreach ($artSymbols as $symbol)
                  <option value="{{ $symbol }}">{{ $symbol }}</option>
                @endforeach
              </select>
            </label>
            <label class="fld"><span>Title line 1</span>
              <input type="text" id="titleTop" name="title_top" placeholder="Unique Handmade" required />
            </label>
            <label class="fld"><span>Title line 2</span>
              <input type="text" id="titleBottom" name="title_bottom" placeholder="Creations" />
            </label>
            <label class="fld"><span>Accent line</span>
              <input type="text" id="accent" name="accent" placeholder="for a Brighter You" />
            </label>
            <label class="fld"><span>Button link</span>
              <input type="text" id="linkUrl" name="link_url" placeholder="/shop or https://…" />
            </label>
            <label class="fld"><span>Button label</span>
              <input type="text" id="linkLabel" name="link_label" placeholder="Shop Now" />
            </label>
            <label class="fld"><span>Position</span>
              <input type="number" id="position" name="position" min="0" placeholder="auto" />
            </label>
            <div class="fld" style="justify-content:flex-end">
              <span>Visibility</span>
              <label class="field-toggle"><input type="checkbox" id="isActive" name="is_active" value="1" checked /> Active on storefront</label>
            </div>
          </div>
        </div>
        <div class="modal-foot">
          <button type="button" class="btn btn-ghost" data-close>Cancel</button>
          <button type="submit" class="btn btn-primary" id="sliderSubmit">Create slide</button>
        </div>
      </form>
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
        data: @json(route('admin.sliders.data')),
        base: @json(route('admin.sliders')),
        edit: @json(route('admin.sliders.edit', ['slider' => '__ID__']))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var table = $('#slidersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [[2, 'asc']],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No slides yet — add your first one',
          zeroRecords: 'No matching slides',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'preview', orderable: false, searchable: false, className: 'col-thumb' },
          { data: 'title_top', name: 'title_top', render: function (d, type, row) {
              return '<div class="slide-title"><b>' + esc(d) + '</b><span>' + esc(row.title_bottom || '') + '</span></div>';
          } },
          { data: 'position', orderable: true, searchable: false },
          { data: 'status', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#sliderSearch').on('input', function () { table.search(this.value).draw(); });

      var modal = document.getElementById('sliderModal');
      var form = document.getElementById('sliderForm');
      var errBox = document.getElementById('sliderError');
      var submitBtn = document.getElementById('sliderSubmit');
      var preview = document.getElementById('sliderPreview');
      var previewEmpty = document.getElementById('sliderPreviewEmpty');
      var removeWrap = document.getElementById('removeImageWrap');
      var fileInput = document.getElementById('sliderImage');

      function showPreview(url) {
        if (url) {
          preview.src = url;
          preview.hidden = false;
          previewEmpty.hidden = true;
        } else {
          preview.hidden = true;
          preview.removeAttribute('src');
          previewEmpty.hidden = false;
        }
      }

      function resetForm() {
        form.reset();
        document.getElementById('sliderId').value = '';
        errBox.classList.remove('show');
        errBox.textContent = '';
        showPreview(null);
        removeWrap.hidden = true;
        $('input[name="frame"][value="book"]').prop('checked', true);
        $('#isActive').prop('checked', true);
      }

      function openAdd() {
        resetForm();
        document.getElementById('sliderModalTitle').textContent = 'Add slide';
        submitBtn.textContent = 'Create slide';
        modal.classList.add('open');
      }

      function openEdit(s) {
        resetForm();
        document.getElementById('sliderModalTitle').textContent = 'Edit slide';
        submitBtn.textContent = 'Update slide';
        document.getElementById('sliderId').value = s.id;
        document.getElementById('titleTop').value = s.title_top || '';
        document.getElementById('titleBottom').value = s.title_bottom || '';
        document.getElementById('accent').value = s.accent || '';
        document.getElementById('art').value = s.art || 'art-earrings';
        $('input[name="frame"][value="' + (s.frame || 'book') + '"]').prop('checked', true);
        document.getElementById('linkUrl').value = s.link_url || '';
        document.getElementById('linkLabel').value = s.link_label || '';
        document.getElementById('position').value = s.position;
        $('#isActive').prop('checked', !!s.is_active);
        if (s.image_url) { showPreview(s.image_url); removeWrap.hidden = false; }
        modal.classList.add('open');
      }

      function close() { modal.classList.remove('open'); }

      function showError(xhr) {
        var msg = 'Something went wrong. Please try again.';
        if (xhr && xhr.responseJSON) {
          if (xhr.responseJSON.errors) {
            var k = Object.keys(xhr.responseJSON.errors)[0];
            if (k) msg = xhr.responseJSON.errors[k][0];
          } else if (xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
        }
        errBox.textContent = msg;
        errBox.classList.add('show');
      }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#openSliderModal').on('click', openAdd);

      fileInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
          showPreview(URL.createObjectURL(this.files[0]));
          removeWrap.hidden = true;
        }
      });

      $('#slidersTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id))
          .done(openEdit)
          .fail(function () { window.hbToast('Could not load that slide.'); });
      });

      $('#slidersTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete the "' + name + '" slide?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete slide.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('sliderId').value;
        var fd = new FormData(form);
        if (id) fd.append('_method', 'PUT');

        $.ajax({
          url: id ? R.base + '/' + id : R.base,
          type: 'POST',
          data: fd,
          processData: false,
          contentType: false
        }).done(function (res) {
          close();
          table.ajax.reload(null, false);
          window.hbToast(res.message);
        }).fail(showError);
      });
    })();
  </script>
@endpush
