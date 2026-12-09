@extends('admin.layouts.app')

@section('title', page_title('Reviews', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-reviews.css') }}" />
@endpush

@section('content')
  @include('admin.partials.topbar', [
    'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Studio',
    'title' => 'Reviews',
    'accent' => '',
  ])

  <div class="page-head" data-reveal>
    <div>
      <h2 class="greeting">What people <em>say</em>.</h2>
      <p>Review every review, edit the wording, or remove anything that shouldn't be public.</p>
    </div>
  </div>

  <div class="stat-strip" data-reveal>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-clay">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2Z"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['total'] }}</div>
      <div class="stat-label">Total reviews</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-gold">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ number_format($stats['avg'], 1) }}</div>
      <div class="stat-label">Average rating</div>
    </article>
    <article class="card stat">
      <div class="stat-top">
        <span class="stat-ico t-sage">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="8.5" cy="8.5" r="1.6"/><path d="m21 15.5-5-5L5 21"/></svg>
        </span>
      </div>
      <div class="stat-num">{{ $stats['photos'] }}</div>
      <div class="stat-label">With photos</div>
    </article>
  </div>

  <section class="card table-card" data-reveal>
    <div class="card-pad" style="padding-bottom: 16px">
      <div class="card-head">
        <div>
          <h2>All reviews</h2>
          <p>Newest first. Edit, delete, or remove several at once.</p>
        </div>
        <div class="table-tools">
          <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
          <div class="dt-search">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" id="reviewSearch" placeholder="Search reviews…" aria-label="Search reviews" />
          </div>
        </div>
      </div>
    </div>
    <div class="table-scroll">
      <table id="reviewsTable" class="dt-table">
        <thead>
          <tr>
            <th class="col-select"><input type="checkbox" id="selectAllReviews" aria-label="Select all reviews on this page" /></th>
            <th>Reviewer</th>
            <th>Product</th>
            <th>Rating</th>
            <th>Review</th>
            <th></th>
          </tr>
        </thead>
      </table>
    </div>
  </section>

  {{-- Edit review --}}
  <div class="modal" id="reviewModal" aria-hidden="true">
    <div class="modal-card modal-card--review" role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle">
      <div class="modal-head">
        <div class="review-modal-head-info">
          <span class="rm-avatar" id="rmAvatar">AR</span>
          <div>
            <h3 id="reviewModalTitle">Edit review</h3>
            <p id="rmProduct">—</p>
          </div>
        </div>
        <button type="button" class="modal-x" data-close aria-label="Close">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
      <form id="reviewForm">
        <input type="hidden" id="reviewId" />
        <div class="modal-body review-edit-body">
          <div class="form-error" id="reviewError"></div>

          <div class="rm-stars-row">
            <span class="rm-label">Rating</span>
            <div class="rm-stars" role="group" aria-label="Rating">
              @for ($i = 1; $i <= 5; $i++)
                <button type="button" class="rm-star" data-star="{{ $i }}" aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.7 5.9 6.3.7-4.7 4.3 1.3 6.2-5.6-3.1-5.6 3.1 1.3-6.2L3 9.6l6.3-.7L12 3Z"/></svg>
                </button>
              @endfor
            </div>
            <input type="hidden" name="stars" id="rStars" value="5" />
          </div>

          <div class="rev-form-grid">
            <label class="fld"><span>Reviewer name</span>
              <input type="text" id="rName" name="name" maxlength="60" required />
            </label>
            <label class="fld"><span>Date label</span>
              <input type="text" id="rDate" name="date_label" maxlength="40" placeholder="2 weeks ago" />
            </label>
          </div>

          <label class="fld"><span>Headline</span>
            <input type="text" id="rTitle" name="title" maxlength="100" required />
          </label>

          <label class="fld"><span>Review</span>
            <textarea id="rBody" name="body" maxlength="1200" rows="5" required></textarea>
          </label>

          <div class="rev-toggles">
            <label class="rev-toggle"><input type="checkbox" id="rVerified" name="verified" value="1" /> Verified purchase</label>
            <label class="rev-toggle"><input type="checkbox" id="rPhotos" name="photos" value="1" /> Has photos</label>
          </div>
        </div>
        <div class="modal-foot">
          <button type="button" class="btn btn-ghost" data-close>Cancel</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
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
        data: @json(route('admin.reviews.data')),
        base: @json(route('admin.reviews')),
        edit: @json(route('admin.reviews.edit', ['review' => '__ID__'])),
        bulk: @json(route('admin.reviews.bulkDestroy'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

      var STAR = 'M12 3l2.7 5.9 6.3.7-4.7 4.3 1.3 6.2-5.6-3.1-5.6 3.1 1.3-6.2L3 9.6l6.3-.7L12 3Z';

      var table = $('#reviewsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No reviews yet',
          zeroRecords: 'No matching reviews',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select review ' + d + '" />'; } },
          { data: 'name', name: 'name', searchable: true, render: function (d, type, row) {
              return '<div class="cell-user"><span class="ava">' + esc(row.initials) + '</span><div><b>' + esc(d) + '</b>'
                + '<span class="cell-sub">' + esc(row.date_label || '') + (row.verified ? ' · Verified' : '') + '</span></div></div>';
          } },
          { data: 'product_name', name: 'product_name', orderable: false, searchable: true },
          { data: 'stars', name: 'stars', searchable: false, render: function (d) {
              var out = '<span class="stars-cell">';
              for (var i = 1; i <= 5; i++) out += '<svg class="' + (i <= d ? '' : 'off') + '" viewBox="0 0 24 24" aria-hidden="true"><path d="' + STAR + '"/></svg>';
              return out + '</span>';
          } },
          { data: 'title', name: 'title', searchable: true, render: function (d, type, row) {
              var body = String(row.body || '');
              return '<div class="review-snippet"><b>' + esc(d) + '</b><span>' + esc(body.length > 90 ? body.slice(0, 90) + '…' : body) + '</span></div>';
          } },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#reviewSearch').on('input', function () { table.search(this.value).draw(); });

      /* Bulk selection */
      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#selectAllReviews').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#reviewsTable').on('change', '.row-check', refreshBulk);
      $('#selectAllReviews').on('change', function () {
        $('.row-check').prop('checked', this.checked);
        refreshBulk();
      });
      table.on('draw', function () {
        $('#selectAllReviews').prop('checked', false).prop('indeterminate', false);
        refreshBulk();
      });
      $('#bulkDelete').on('click', function () {
        var ids = $('.row-check:checked').map(function () { return Number(this.value); }).get();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected review' + (ids.length > 1 ? 's' : '') + '?')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulk, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected reviews.'); $btn.prop('disabled', false); });
      });

      /* Edit modal */
      var modal = document.getElementById('reviewModal');
      var form = document.getElementById('reviewForm');
      var errBox = document.getElementById('reviewError');

      function initials(name) {
        var parts = String(name || '').trim().split(/\s+/);
        return ((parts[0] || '')[0] || '') + ((parts[1] || '')[0] || '');
      }
      function paintStars(n) {
        $('.rm-star').each(function () {
          $(this).toggleClass('is-on', Number($(this).data('star')) <= n);
        });
      }
      function openEdit(r) {
        form.reset();
        errBox.classList.remove('show');
        errBox.textContent = '';
        document.getElementById('reviewId').value = r.id;
        document.getElementById('rName').value = r.name || '';
        document.getElementById('rDate').value = r.date_label || '';
        document.getElementById('rTitle').value = r.title || '';
        document.getElementById('rBody').value = r.body || '';
        document.getElementById('rStars').value = r.stars || 5;
        paintStars(r.stars || 5);
        document.getElementById('rmAvatar').textContent = initials(r.name).toUpperCase() || 'AR';
        document.getElementById('rmProduct').textContent = r.product || '—';
        $('#rVerified').prop('checked', !!r.verified);
        $('#rPhotos').prop('checked', !!r.photos);
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $('.rm-star').on('click', function () {
        var n = Number($(this).data('star'));
        document.getElementById('rStars').value = n;
        paintStars(n);
      });
      $('#rName').on('input', function () {
        document.getElementById('rmAvatar').textContent = initials(this.value).toUpperCase() || 'AR';
      });

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#reviewsTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id)).done(openEdit)
          .fail(function () { window.hbToast('Could not load that review.'); });
      });

      $('#reviewsTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete the review by ' + name + '?')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete review.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('reviewId').value;
        var payload = {
          name: document.getElementById('rName').value,
          date_label: document.getElementById('rDate').value,
          stars: document.getElementById('rStars').value,
          title: document.getElementById('rTitle').value,
          body: document.getElementById('rBody').value,
          verified: $('#rVerified').is(':checked'),
          photos: $('#rPhotos').is(':checked')
        };
        $.ajax({
          url: R.base + '/' + id,
          type: 'PUT',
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
        });
      });
    })();
  </script>
@endpush
