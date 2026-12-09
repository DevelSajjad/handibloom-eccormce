@extends('admin.layouts.app')

@section('title', page_title('Products', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-products.css') }}" />
@endpush

@section('content')
  <div class="products-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Workspace',
      'title' => 'Products',
      'accent' => '',
      'primary' => '<button class="btn btn-primary" id="openProductModal"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">Add product</span></button>',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Your <em>pieces</em>.</h2>
        <p>Add new products, update pricing and stock, or remove pieces from the shop.</p>
      </div>
    </div>

    <div class="stat-strip" data-reveal>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['total'] }}</div>
        <div class="stat-label">Products</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-rose">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4M12 17h.01"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['low'] }}</div>
        <div class="stat-label">Low stock (&lt;5)</div>
      </article>
      <article class="card stat">
        <div class="stat-top">
          <span class="stat-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/></svg>
          </span>
        </div>
        <div class="stat-num">{{ $stats['featured'] }}</div>
        <div class="stat-label">Featured</div>
      </article>
    </div>

    <section class="card table-card" data-reveal>
      <div class="card-pad" style="padding-bottom: 16px">
        <div class="card-head">
          <div>
            <h2>All products</h2>
            <p>Search, edit, or remove pieces.</p>
          </div>
          <div class="table-tools">
            <button type="button" class="btn btn-ghost btn-sm" id="bulkDelete" disabled>Delete selected</button>
            <div class="dt-search">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
              <input type="text" id="productSearch" placeholder="Search products…" aria-label="Search products" />
            </div>
          </div>
        </div>
      </div>
      <div class="table-scroll">
        <table id="productsTable" class="dt-table">
          <thead>
            <tr>
              <th class="col-select"><input type="checkbox" id="selectAllProducts" aria-label="Select all products on this page" /></th>
              <th>Preview</th>
              <th>Product</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
        </table>
      </div>
    </section>

    {{-- Add / edit product --}}
    <div class="modal" id="productModal" aria-hidden="true">
      <div class="modal-card modal-card--product" role="dialog" aria-modal="true" aria-labelledby="productModalTitle">
        <div class="modal-head">
          <div>
            <h3 id="productModalTitle">Add product</h3>
            <p>Set the basics, pricing, look and variants.</p>
          </div>
          <button type="button" class="modal-x" data-close aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
          </button>
        </div>
        <form id="productForm" enctype="multipart/form-data">
          <input type="hidden" id="productId" />
          <div class="modal-body product-edit-body">
            <div class="form-error" id="productError"></div>

            <div class="pe-top">
              <div class="pe-preview" id="pePreview">
                <span id="peInitial">P</span>
                <img id="peImage" alt="" hidden />
              </div>
              <div class="pe-identity">
                <label class="fld"><span>Product name</span>
                  <input type="text" id="pName" name="name" maxlength="120" placeholder="Pink Blossom Earrings" required />
                </label>
                <label class="fld"><span>Slug <small>optional — auto from name</small></span>
                  <input type="text" id="pSlug" name="slug" maxlength="140" placeholder="pink-blossom-earrings" />
                </label>
              </div>
            </div>

            <div class="pe-media">
              <div class="pe-media-head">
                <span class="pe-media-title">Product photos</span>
                <span class="pe-media-badge" id="peImageCount">0 photos</span>
              </div>

              <label class="pe-drop" id="peUploader" for="pImages">
                <input type="file" id="pImages" name="images[]" accept="image/*" multiple class="pe-drop-input" />
                <span class="pe-drop-glow" aria-hidden="true"></span>
                <span class="pe-drop-ico" aria-hidden="true">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.7"/><path d="m21 15-5-5L5 21"/></svg>
                </span>
                <span class="pe-drop-copy">
                  <b>Drop photos here, or <span class="pe-drop-browse">browse</span></b>
                  <em>Square works best · first photo becomes the cover</em>
                </span>
                <span class="pe-drop-specs">
                  <span>1:1</span><span>≥ 1000px</span><span>JPG · PNG · WEBP</span><span>≤ 4 MB</span>
                </span>
              </label>

              <div class="pe-gallery" id="peGallery"></div>
            </div>

            <div class="pe-section">
              <p class="pe-section-title">Organization</p>
              <div class="pe-grid">
                <label class="fld"><span>Category</span>
                  <select id="pCategory" name="category_id" required>
                    @foreach ($categories as $cat)
                      <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                  </select>
                </label>
                <label class="fld"><span>Maker</span>
                  <select id="pMaker" name="maker_id" required>
                    @foreach ($makers as $maker)
                      <option value="{{ $maker->id }}">{{ $maker->name }}</option>
                    @endforeach
                  </select>
                </label>
                <label class="fld"><span>Tag</span>
                  <select id="pTag" name="tag">
                    <option value="">None</option>
                    <option value="new">New</option>
                    <option value="best">Best seller</option>
                    <option value="limited">Limited</option>
                  </select>
                </label>
                <label class="fld"><span>Position</span>
                  <input type="number" id="pPosition" name="position" min="0" value="0" />
                </label>
              </div>
            </div>

            <div class="pe-section">
              <p class="pe-section-title">Pricing &amp; stock</p>
              <div class="pe-grid">
                <label class="fld"><span>Price (৳)</span>
                  <input type="number" id="pPrice" name="price" min="0" required />
                </label>
                <label class="fld"><span>Compare price (৳)</span>
                  <input type="number" id="pCompare" name="compare_price" min="0" placeholder="optional" />
                </label>
                <label class="fld"><span>Stock</span>
                  <input type="number" id="pStock" name="stock" min="0" value="0" />
                </label>
                <div class="fld pe-featured">
                  <span>Featured</span>
                  <label class="field-toggle"><input type="checkbox" id="pFeatured" name="featured" value="1" /> Show in featured picks</label>
                </div>
              </div>
            </div>

            <div class="pe-section">
              <p class="pe-section-title">Look</p>
              <div class="pe-grid">
                <label class="fld"><span>Artwork symbol</span>
                  <select id="pArt" name="art">
                    @foreach ($artSymbols as $symbol)
                      <option value="{{ $symbol }}">{{ $symbol }}</option>
                    @endforeach
                  </select>
                </label>
                <label class="fld"><span>Tint</span>
                  <input type="color" id="pTint" name="tint" value="#F7F1EA" />
                </label>
              </div>
            </div>

            <label class="fld"><span>Blurb</span>
              <textarea id="pBlurb" name="blurb" rows="3" maxlength="600" placeholder="A short description shown on the product page." required></textarea>
            </label>

            <div class="pe-section">
              <p class="pe-section-title">Variants &amp; specs</p>
              <div class="pe-grid">
                <label class="fld"><span>Colorways</span>
                  <textarea id="pColors" name="colors_text" class="lines-input" rows="5" placeholder="Blush | #F9E3E1 | art-earrings&#10;Ivory | #F6F0E3 | art-earrings-ivory | soldout" required></textarea>
                  <span class="hint-box">Each line is one colorway: <b>Name | #tint | art-symbol | soldout (optional)</b></span>
                </label>
                <label class="fld"><span>Sizes</span>
                  <textarea id="pSizes" name="sizes_text" class="lines-input" rows="5" placeholder="Standard | 3.4 cm&#10;Long | 4.6 cm" required></textarea>
                  <span class="hint-box">Each line is one size: <b>Name | dimension</b></span>
                </label>
              </div>
              <label class="fld" style="margin-top:14px"><span>Materials &amp; dimensions</span>
                <textarea id="pMaterials" name="materials_text" class="lines-input" rows="3" placeholder="Resin | UV-stable epoxy&#10;Hooks | 18k gold plated brass" required></textarea>
                <span class="hint-box">Each line is one spec: <b>Label | Value</b></span>
              </label>
            </div>
          </div>
          <div class="modal-foot">
            <button type="button" class="btn btn-ghost" data-close>Cancel</button>
            <button type="submit" class="btn btn-primary" id="productSubmit">Create product</button>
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
        data: @json(route('admin.products.data')),
        base: @json(route('admin.products')),
        edit: @json(route('admin.products.edit', ['product' => '__ID__'])),
        bulk: @json(route('admin.products.bulkDestroy'))
      };

      function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }
      function money(n) { return '৳' + Number(n).toLocaleString('en-IN'); }

      var table = $('#productsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: R.data },
        order: [],
        pageLength: 10,
        dom: 'rt<"dt-bottom"ip>',
        language: {
          emptyTable: 'No products yet',
          zeroRecords: 'No matching products',
          processing: 'Loading…',
          info: 'Showing _START_–_END_ of _TOTAL_',
          infoEmpty: 'No entries',
          infoFiltered: '(filtered from _MAX_ total)',
          paginate: { previous: '‹', next: '›' }
        },
        columns: [
          { data: 'id', orderable: false, searchable: false, className: 'col-select',
            render: function (d) { return '<input type="checkbox" class="row-check" value="' + d + '" aria-label="Select product ' + d + '" />'; } },
          { data: 'preview', orderable: false, searchable: false, className: 'col-thumb' },
          { data: 'name', name: 'name', searchable: true, render: function (d, type, row) {
              var cat = row.category && row.category.name ? row.category.name : '';
              return '<div class="prod-name"><b>' + esc(d) + '</b><span>' + esc(cat) + '</span></div>';
          } },
          { data: 'price', name: 'price', render: function (d, type, row) {
              var out = '<span class="price-cell"><b>' + money(d) + '</b>';
              if (row.compare_price) out += '<s>' + money(row.compare_price) + '</s>';
              return out + '</span>';
          } },
          { data: 'stock', name: 'stock', render: function (d) {
              return '<span class="count-pill' + (Number(d) < 5 ? ' is-low' : '') + '">' + d + '</span>';
          } },
          { data: 'status', orderable: false, searchable: false },
          { data: 'action', orderable: false, searchable: false, className: 'col-actions' }
        ]
      });

      $('#productSearch').on('input', function () { table.search(this.value).draw(); });

      /* Bulk selection */
      function refreshBulk() {
        var n = $('.row-check:checked').length;
        var total = $('.row-check').length;
        $('#bulkDelete').prop('disabled', n === 0).text(n ? 'Delete selected (' + n + ')' : 'Delete selected');
        $('#selectAllProducts').prop('checked', total > 0 && n === total).prop('indeterminate', n > 0 && n < total);
      }
      $('#productsTable').on('change', '.row-check', refreshBulk);
      $('#selectAllProducts').on('change', function () {
        $('.row-check').prop('checked', this.checked);
        refreshBulk();
      });
      table.on('draw', function () {
        $('#selectAllProducts').prop('checked', false).prop('indeterminate', false);
        refreshBulk();
      });
      $('#bulkDelete').on('click', function () {
        var ids = $('.row-check:checked').map(function () { return Number(this.value); }).get();
        if (!ids.length) return;
        if (!window.confirm('Delete ' + ids.length + ' selected product' + (ids.length > 1 ? 's' : '') + '? This cannot be undone.')) return;
        var $btn = $(this).prop('disabled', true);
        $.ajax({ url: R.bulk, type: 'POST', contentType: 'application/json', data: JSON.stringify({ ids: ids }) })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function () { window.hbToast('Could not delete the selected products.'); $btn.prop('disabled', false); });
      });

      var modal = document.getElementById('productModal');
      var form = document.getElementById('productForm');
      var errBox = document.getElementById('productError');
      var submitBtn = document.getElementById('productSubmit');

      function paintPreview() {
        var name = document.getElementById('pName').value.trim();
        document.getElementById('peInitial').textContent = name ? name.charAt(0).toUpperCase() : 'P';
        document.getElementById('pePreview').style.background = document.getElementById('pTint').value || '#F7F1EA';
      }
      function showImage(url) {
        var img = document.getElementById('peImage');
        var ini = document.getElementById('peInitial');
        if (url) {
          img.src = url;
          img.hidden = false;
          ini.style.display = 'none';
        } else {
          img.hidden = true;
          img.removeAttribute('src');
          ini.style.display = '';
        }
      }
      var currentImages = [];
      var newFiles = [];
      function syncPicker() {
        var picker = document.getElementById('pImages');
        try {
          var dt = new DataTransfer();
          newFiles.forEach(function (f) { dt.items.add(f); });
          picker.files = dt.files;
        } catch (e) { /* older browsers: leave native selection */ }
      }
      function renderGallery() {
        var grid = document.getElementById('peGallery');
        grid.innerHTML = '';
        var total = currentImages.length + newFiles.length;
        document.getElementById('peImageCount').textContent = total + (total === 1 ? ' photo' : ' photos');

        currentImages.forEach(function (img, i) {
          var tile = document.createElement('label');
          tile.className = 'pe-gtile';
          tile.innerHTML = '<img src="' + img.url + '" alt="" />'
            + (i === 0 ? '<span class="pe-cover">Cover</span>' : '')
            + '<span class="pe-rm" title="Remove">'
            + '<input type="checkbox" name="removed_images[]" value="' + img.id + '" />'
            + '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></span>';
          grid.appendChild(tile);
        });

        newFiles.forEach(function (file, idx) {
          var tile = document.createElement('span');
          tile.className = 'pe-gtile pe-gtile--new';
          tile.innerHTML = '<img src="' + URL.createObjectURL(file) + '" alt="" />'
            + '<span class="pe-new-badge">New</span>'
            + '<button type="button" class="pe-rm pe-rm--new" data-new-remove="' + idx + '" title="Remove">'
            + '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg></button>';
          grid.appendChild(tile);
        });
      }
      $('#pName, #pTint').on('input change', paintPreview);

      var uploader = document.getElementById('peUploader');
      function addFiles(fileList) {
        Array.prototype.forEach.call(fileList, function (file) {
          if (/^image\//.test(file.type)) newFiles.push(file);
        });
        syncPicker();
        renderGallery();
      }
      $('#pImages').on('change', function () { if (this.files && this.files.length) addFiles(this.files); });
      $('#peGallery').on('click', '[data-new-remove]', function (e) {
        e.preventDefault(); e.stopPropagation();
        newFiles.splice(Number(this.getAttribute('data-new-remove')), 1);
        syncPicker();
        renderGallery();
      });
      ['dragenter', 'dragover'].forEach(function (evt) {
        uploader.addEventListener(evt, function (e) { e.preventDefault(); uploader.classList.add('is-drag'); });
      });
      ['dragleave', 'drop'].forEach(function (evt) {
        uploader.addEventListener(evt, function (e) { e.preventDefault(); uploader.classList.remove('is-drag'); });
      });
      uploader.addEventListener('drop', function (e) {
        if (!e.dataTransfer || !e.dataTransfer.files.length) return;
        addFiles(e.dataTransfer.files);
      });

      function resetForm() {
        form.reset();
        document.getElementById('productId').value = '';
        document.getElementById('pStock').value = '0';
        document.getElementById('pPosition').value = '0';
        document.getElementById('pTint').value = '#F7F1EA';
        $('#pFeatured').prop('checked', false);
        errBox.classList.remove('show');
        errBox.textContent = '';
        showImage(null);
        currentImages = [];
        newFiles = [];
        syncPicker();
        renderGallery();
        paintPreview();
      }
      function openAdd() {
        resetForm();
        document.getElementById('productModalTitle').textContent = 'Add product';
        submitBtn.textContent = 'Create product';
        modal.classList.add('open');
      }
      function openEdit(p) {
        resetForm();
        document.getElementById('productModalTitle').textContent = 'Edit product';
        submitBtn.textContent = 'Update product';
        document.getElementById('productId').value = p.id;
        document.getElementById('pName').value = p.name || '';
        document.getElementById('pSlug').value = p.slug || '';
        document.getElementById('pCategory').value = p.category_id;
        document.getElementById('pMaker').value = p.maker_id;
        document.getElementById('pPrice').value = p.price;
        document.getElementById('pCompare').value = p.compare_price || '';
        document.getElementById('pStock').value = p.stock;
        document.getElementById('pPosition').value = p.position;
        document.getElementById('pTag').value = p.tag || '';
        document.getElementById('pTint').value = p.tint || '#F7F1EA';
        document.getElementById('pArt').value = p.art;
        document.getElementById('pBlurb').value = p.blurb || '';
        document.getElementById('pColors').value = p.colors_text || '';
        document.getElementById('pSizes').value = p.sizes_text || '';
        document.getElementById('pMaterials').value = p.materials_text || '';
        $('#pFeatured').prop('checked', !!p.featured);
        currentImages = (p.images || []).slice();
        renderGallery();
        if (p.image_url) { showImage(p.image_url); }
        paintPreview();
        modal.classList.add('open');
      }
      function close() { modal.classList.remove('open'); }

      $(document).on('click', '[data-close]', close);
      modal.addEventListener('click', function (e) { if (e.target === modal) close(); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('open')) close(); });

      $('#openProductModal').on('click', openAdd);

      $('#productsTable tbody').on('click', '.act-edit', function () {
        var id = $(this).data('id');
        $.getJSON(R.edit.replace('__ID__', id)).done(openEdit)
          .fail(function () { window.hbToast('Could not load that product.'); });
      });

      $('#productsTable tbody').on('click', '.act-del', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        if (!window.confirm('Delete "' + name + '"? This cannot be undone.')) return;
        $.ajax({ url: R.base + '/' + id, type: 'DELETE' })
          .done(function (res) { table.ajax.reload(null, false); window.hbToast(res.message); })
          .fail(function (xhr) { window.hbToast(xhr.responseJSON ? xhr.responseJSON.message : 'Could not delete product.'); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = document.getElementById('productId').value;
        var fd = new FormData(form);
        if (id) { fd.append('_method', 'PUT'); }
        if (!$('#pFeatured').is(':checked')) { fd.set('featured', '0'); }
        submitBtn.disabled = true;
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
