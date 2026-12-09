@extends('admin.layouts.app')

@section('title', page_title('Website', 'Console'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/admin-settings.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-website.css') }}" />
@endpush

@section('content')
  <div class="site-page">
    @include('admin.partials.topbar', [
      'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Settings',
      'title' => 'Website',
      'accent' => '',
    ])

    <div class="page-head" data-reveal>
      <div>
        <h2 class="greeting">Your <em>storefront</em> identity.</h2>
        <p>Name, brand marks, contact details and social links — used across the header, footer and contact page.</p>
      </div>
    </div>

    <form id="siteForm" enctype="multipart/form-data">
      <div class="form-error" id="siteError"></div>

      {{-- brand --}}
      <section class="card site-card" data-reveal>
        <div class="site-card-head">
          <span class="site-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 21 8l-9 5-9-5Z"/><path d="m3 8v8l9 5 9-5V8"/></svg>
          </span>
          <div>
            <h2>Brand</h2>
            <p>The name and marks shoppers see first.</p>
          </div>
        </div>

        <div class="site-grid">
          <label class="fld"><span>Website name</span>
            <input type="text" id="sName" name="site_name" maxlength="80" value="{{ $settings->site_name }}" required />
          </label>
          <label class="fld"><span>Tagline</span>
            <input type="text" id="sTagline" name="tagline" maxlength="120" value="{{ $settings->tagline }}" placeholder="Handmade with Love" />
          </label>
        </div>

        <div class="site-assets">
          <div class="asset">
            <span class="asset-label">Logo</span>
            <div class="asset-drop" id="logoDrop">
              <input type="file" id="logoFile" accept="image/*" hidden />
              <div class="asset-empty" id="logoEmpty" @if ($settings->logoUrl()) hidden @endif>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16V4h12l4 4v12H4Z"/><path d="m4 16 5-5 4 4 3-3 4 4"/></svg>
                <span>Drop or <button type="button" class="asset-browse" data-browse="logoFile">browse</button></span>
              </div>
              <img class="asset-img" id="logoPreview" src="{{ $settings->logoUrl() }}" alt="" @if (! $settings->logoUrl()) hidden @endif />
              <button type="button" class="asset-clear" data-clear="logo" @if (! $settings->logoUrl()) hidden @endif aria-label="Remove logo">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
              </button>
            </div>
            <p class="asset-hint">Square PNG or SVG on a light background · up to 2 MB.</p>
          </div>

          <div class="asset">
            <span class="asset-label">Favicon</span>
            <div class="asset-drop asset-drop--sm" id="faviconDrop">
              <input type="file" id="faviconFile" accept="image/*" hidden />
              <div class="asset-empty" id="faviconEmpty" @if ($settings->faviconUrl()) hidden @endif>
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4 16V4h12l4 4v12H4Z"/><path d="m4 16 5-5 4 4 3-3 4 4"/></svg>
                <span>Drop or <button type="button" class="asset-browse" data-browse="faviconFile">browse</button></span>
              </div>
              <img class="asset-img" id="faviconPreview" src="{{ $settings->faviconUrl() }}" alt="" @if (! $settings->faviconUrl()) hidden @endif />
              <button type="button" class="asset-clear" data-clear="favicon" @if (! $settings->faviconUrl()) hidden @endif aria-label="Remove favicon">
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
              </button>
            </div>
            <p class="asset-hint">32×32 PNG or ICO · up to 1 MB.</p>
          </div>
        </div>
      </section>

      {{-- contact --}}
      <section class="card site-card" data-reveal>
        <div class="site-card-head">
          <span class="site-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2Z"/></svg>
          </span>
          <div>
            <h2>Contact</h2>
            <p>Shown in the footer and on the contact page.</p>
          </div>
        </div>

        <div class="site-grid">
          <label class="fld"><span>Email</span>
            <input type="email" id="sEmail" name="email" maxlength="180" value="{{ $settings->email }}" placeholder="hello@handibloom.test" />
          </label>
          <label class="fld"><span>Phone</span>
            <input type="tel" id="sPhone" name="phone" inputmode="numeric" maxlength="11" value="{{ $settings->phone }}" placeholder="01712 345678" />
            <span class="hint-box">Bangladeshi mobile — 11 digits, starting 013 to 019.</span>
          </label>
          <label class="fld"><span>WhatsApp <small>optional</small></span>
            <input type="tel" id="sWhatsapp" name="whatsapp" inputmode="numeric" maxlength="11" value="{{ $settings->whatsapp }}" placeholder="Same as phone" />
          </label>
          <label class="fld"><span>Studio hours</span>
            <input type="text" id="sHours" name="hours" maxlength="120" value="{{ $settings->hours }}" placeholder="Thu–Sat, 11am to 6pm" />
          </label>
          <label class="fld span-2"><span>Address</span>
            <textarea id="sAddress" name="address" rows="2" maxlength="300" placeholder="House, street, area, city">{{ $settings->address }}</textarea>
          </label>
        </div>
      </section>

      {{-- socials --}}
      <section class="card site-card" data-reveal>
        <div class="site-card-head">
          <span class="site-ico t-gold">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="m8.6 10.7 6.8-4M8.6 13.3l6.8 4"/></svg>
          </span>
          <div>
            <h2>Social profiles</h2>
            <p>Any left blank simply won't appear in the footer.</p>
          </div>
        </div>

        <div class="site-grid">
          @foreach ($socials as $key => $meta)
            <label class="fld social-fld">
              <span class="social-label"><svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true"><use href="#{{ $meta['icon'] }}"/></svg> {{ $meta['label'] }}</span>
              <input type="text" id="s{{ ucfirst($key) }}" name="{{ $key }}" maxlength="255" value="{{ $settings->{$key} }}" placeholder="https://{{ $key }}.com/handibloom" />
            </label>
          @endforeach
        </div>
      </section>

      {{-- studio map --}}
      <section class="card site-card" data-reveal>
        <div class="site-card-head">
          <span class="site-ico t-sage">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
          </span>
          <div>
            <h2>Studio map</h2>
            <p>Shown at the top of the contact page. Paste a Google Maps embed link — or leave it blank for the hand-drawn map.</p>
          </div>
        </div>

        <label class="fld"><span>Google Maps embed</span>
          <textarea id="sMap" name="map_embed" rows="3" maxlength="2000" placeholder="https://www.google.com/maps/embed?pb=…">{{ $settings->map_embed }}</textarea>
          <span class="hint-box">
            In Google Maps: <b>Share → Embed a map → Copy HTML</b>. Paste the whole snippet or just the <code>src</code> URL — we'll pull out the link.
          </span>
        </label>

        @if ($settings->map_embed)
          <p class="map-live-note">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            A live map is showing on the contact page.
            <a href="{{ route('contact') }}" target="_blank" rel="noopener">View it →</a>
          </p>
        @endif
      </section>

      {{-- seo --}}
      <section class="card site-card" data-reveal>
        <div class="site-card-head">
          <span class="site-ico t-clay">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
          </span>
          <div>
            <h2>Search &amp; sharing</h2>
            <p>The description search engines and link previews use.</p>
          </div>
        </div>

        <label class="fld"><span>Meta description</span>
          <textarea id="sMeta" name="meta_description" rows="3" maxlength="300" placeholder="Handmade jewelry, candles and home décor…">{{ $settings->meta_description }}</textarea>
        </label>
      </section>

      <div class="site-actions">
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-ghost">
          Preview site
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
        </a>
        <button type="submit" class="btn btn-primary" id="siteSave">Save settings</button>
      </div>
    </form>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var form = document.getElementById('siteForm');
      var errBox = document.getElementById('siteError');
      var saveBtn = document.getElementById('siteSave');
      var CSRF = document.querySelector('meta[name="csrf-token"]').content;

      function showPreview(kind, src) {
        var img = document.getElementById(kind + 'Preview');
        var empty = document.getElementById(kind + 'Empty');
        var clear = document.querySelector('[data-clear="' + kind + '"]');
        if (src) {
          img.src = src; img.hidden = false; empty.hidden = true; clear.hidden = false;
        } else {
          img.removeAttribute('src'); img.hidden = true; empty.hidden = false; clear.hidden = true;
        }
      }

      function wireAsset(kind, inputId) {
        var input = document.getElementById(inputId);
        var drop = document.getElementById(kind + 'Drop');

        document.querySelector('[data-browse="' + inputId + '"]').addEventListener('click', function (e) {
          e.stopPropagation();
          input.click();
        });
        drop.addEventListener('click', function (e) {
          if (e.target.closest('.asset-clear') || e.target.closest('.asset-browse')) return;
          input.click();
        });
        input.addEventListener('change', function () {
          var f = this.files && this.files[0];
          if (f) showPreview(kind, URL.createObjectURL(f));
        });
        document.querySelector('[data-clear="' + kind + '"]').addEventListener('click', function (e) {
          e.stopPropagation();
          input.value = '';
          form.dataset['remove' + kind] = '1';
          showPreview(kind, null);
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
          input.files = e.dataTransfer.files;
          showPreview(kind, URL.createObjectURL(f));
        });
      }

      wireAsset('logo', 'logoFile');
      wireAsset('favicon', 'faviconFile');

      ['sPhone', 'sWhatsapp'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener('input', function () { this.value = String(this.value).replace(/\D/g, '').slice(0, 11); });
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var fd = new FormData(form);
        if (form.dataset.removeLogo) fd.append('remove_logo', '1');
        if (form.dataset.removeFavicon) fd.append('remove_favicon', '1');

        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving…';
        errBox.classList.remove('show');

        $.ajax({
          url: '{{ route('admin.settings.website.update') }}',
          type: 'POST',
          data: fd,
          processData: false,
          contentType: false,
          headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' }
        }).done(function (res) {
          window.hbToast(res.message || 'Saved.');
          form.dataset.removeLogo = '';
          form.dataset.removeFavicon = '';
          if (res.logo) showPreview('logo', res.logo);
          if (res.favicon) showPreview('favicon', res.favicon);
        }).fail(function (xhr) {
          var msg = 'Something went wrong. Please try again.';
          if (xhr.responseJSON && xhr.responseJSON.errors) {
            var k = Object.keys(xhr.responseJSON.errors)[0];
            if (k) msg = xhr.responseJSON.errors[k][0];
          } else if (xhr.responseJSON && xhr.responseJSON.message) {
            msg = xhr.responseJSON.message;
          }
          errBox.text(msg).addClass('show');
        }).always(function () {
          saveBtn.disabled = false;
          saveBtn.textContent = 'Save settings';
        });
      });
    })();
  </script>
@endpush
