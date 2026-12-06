@extends('layouts.app')

@section('title', $product->name.' — HandiBloom')
@section('description', $product->blurb)

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/product.css') }}" />
@endpush

@php
  $catLabel = ['jewelry' => 'Jewelry', 'bangles' => 'Bangles', 'candles' => 'Candles', 'decor' => 'Home Décor', 'accessories' => 'Accessories'][$product->category->slug] ?? 'Piece';
  $firstColor = $product->colors[0];
@endphp

@section('content')
  <div class="wrap" style="padding-top:20px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
      <a href="{{ route('shop') }}">Shop</a><span aria-hidden="true">/</span>
      <a href="{{ route('shop', ['cat' => $product->category->slug]) }}">{{ $catLabel }}</a><span aria-hidden="true">/</span>
      <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <div class="pdp">
      <div>
        <div class="pdp-gallery">
          <div id="gallery" class="gallery" role="group" aria-roledescription="carousel" aria-label="Product photos"></div>
          <button type="button" id="gal-prev" class="gal-nav gal-prev" aria-label="Previous photo">
            <svg aria-hidden="true"><use href="#i-arrow-left"/></svg>
          </button>
          <button type="button" id="gal-next" class="gal-nav gal-next" aria-label="Next photo">
            <svg aria-hidden="true"><use href="#i-arrow"/></svg>
          </button>
          <span class="gal-count"><span id="gal-index">1</span> / <span id="gal-total">4</span></span>
        </div>
        <div class="pdp-thumbs" id="thumbs" role="group" aria-label="Choose a photo"></div>
        <p class="pdp-note">
          <svg aria-hidden="true"><use href="#i-leaf"/></svg>
          Photographed in natural daylight on the studio table. Slight variations in petals are part of the piece.
        </p>
      </div>

      <div class="pdp-buy">
        <p class="eyebrow">{{ $catLabel }} · Small batch</p>
        <h1 class="pdp-title">{{ $product->name }}</h1>

        <div class="pdp-rating">
          <span aria-hidden="true" class="stars">
            @foreach ($product->stars() as $filled)
              <svg class="{{ $filled ? '' : 'off' }}" viewBox="0 0 24 24"><use href="#i-star"/></svg>
            @endforeach
          </span>
          <span>{{ number_format($product->rating, 1) }} / rated</span>
          <a href="#reviews">{{ $product->reviews_count }} reviews</a>
          <span class="dot-sep" aria-hidden="true"></span>
          <span class="muted">{{ $product->sold }} sold</span>
        </div>

        <div class="pdp-price">
          <p class="pdp-price-main">{{ money($product->price) }}</p>
          @if ($product->compare_price)
            <p class="pdp-compare">{{ money($product->compare_price) }}</p>
          @endif
          @if ($product->save_percent)
            <span class="pdp-save">Save {{ $product->save_percent }}%</span>
          @endif
        </div>
        <p class="pdp-shipnote">Made to order · ships in 5–7 days · free delivery over ৳999</p>

        <p class="pdp-blurb">{{ $product->blurb }}</p>

        <div class="pdp-group">
          <div class="pdp-group-head">
            <p class="pdp-label">Colorway</p>
            <p class="pdp-group-value" id="color-label">{{ $firstColor['name'] }}</p>
          </div>
          <div class="swatch-row" id="swatches" role="radiogroup" aria-label="Choose a colorway"></div>
          <p class="pdp-stock" id="color-note"></p>
        </div>

        <div class="pdp-group">
          <div class="pdp-group-head">
            <p class="pdp-label">Size</p>
            <p class="pdp-group-value" id="size-label">{{ $product->sizes[0]['name'] }} · {{ $product->sizes[0]['dim'] }}</p>
          </div>
          <div class="size-row" id="sizes" role="radiogroup" aria-label="Choose a size"></div>
        </div>

        <form method="POST" action="{{ route('cart.add') }}" id="add-form">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}" />
          <input type="hidden" name="variant" id="variant-input" value="{{ $firstColor['name'] }} · {{ $product->sizes[0]['name'] }}" />
          <input type="hidden" name="qty" id="qty-input" value="1" />
          <input type="hidden" name="gift" id="gift-input" value="0" />

          <label class="pdp-gift" for="gift">
            <input id="gift" type="checkbox" />
            <span class="gift-track"><span class="gift-knob"></span></span>
            <span class="pdp-gift-body">
              <span class="pdp-gift-title"><svg aria-hidden="true"><use href="#i-gift"/></svg> Gift wrap &amp; hand-written note</span>
              <span class="pdp-gift-note">Kraft box, tissue paper, ribbon</span>
            </span>
            <span class="pdp-gift-price">+৳60</span>
          </label>

          <div class="pdp-qty-row">
            <div class="qty" id="qty-box">
              <button type="button" id="qty-dec" aria-label="Decrease quantity"><svg aria-hidden="true"><use href="#i-minus"/></svg></button>
              <output id="qty">1</output>
              <button type="button" id="qty-inc" aria-label="Increase quantity"><svg aria-hidden="true"><use href="#i-plus"/></svg></button>
            </div>
            <p class="pdp-line-total">Total <span id="line-total">{{ money($product->price) }}</span></p>
          </div>

          <div class="pdp-actions">
            <button type="submit" id="add-to-cart" class="btn btn-ink" style="flex:1" data-unit="{{ $product->price }}">
              <svg id="add-icon" aria-hidden="true"><use href="#i-cart"/></svg>
              <span id="add-label">Add to cart</span>
            </button>
            <button type="button" id="wish-toggle" class="pdp-wish {{ wishlist()->has($product->id) ? 'is-on' : '' }}" aria-pressed="{{ wishlist()->has($product->id) ? 'true' : 'false' }}" data-wish="{{ $product->id }}" aria-label="Save to wishlist">
              <svg aria-hidden="true"><use href="#i-heart"/></svg>
            </button>
          </div>

          <button type="submit" name="buy_now" value="1" id="buy-now" class="btn btn-ghost btn-block" style="margin-top:10px">Buy it now</button>
        </form>

        <p class="pdp-status" id="add-status" role="status" aria-live="polite">Secure checkout · 30-day returns on unused pieces</p>

        <div class="pdp-pin">
          <form id="pin-form">
            <label for="pin" class="pdp-pin-label"><svg aria-hidden="true"><use href="#i-truck"/></svg> Delivery</label>
            <input id="pin" name="pin" class="field" inputmode="numeric" autocomplete="postal-code" maxlength="6" placeholder="PIN code" />
            <button type="submit" class="btn btn-soft btn-sm">Check</button>
          </form>
          <p id="pin-result" class="pdp-pin-result" hidden role="status" aria-live="polite"></p>
        </div>

        <ul class="pdp-trust">
          <li><svg aria-hidden="true"><use href="#i-leaf"/></svg>Handmade by {{ $product->maker->name }} in {{ $product->maker->city }}</li>
        </ul>
      </div>
    </div>

    <div class="pdp-info">
      <div class="pdp-main">
        <section id="details" class="pdp-details">
          <h2 class="h-section">The details</h2>
          <div class="acc-list" id="acc-list"></div>
        </section>

        <section class="pdp-people">
          <p class="reviews-part-title">People reviews</p>
          <div class="review-filters" role="group" aria-label="Filter reviews" id="review-filters">
            <button type="button" class="chip" aria-pressed="true" data-review-filter="all">All reviews</button>
            <button type="button" class="chip" aria-pressed="false" data-review-filter="5">5 stars</button>
            <button type="button" class="chip" aria-pressed="false" data-review-filter="4">4 stars</button>
            <button type="button" class="chip" aria-pressed="false" data-review-filter="photos">With photos</button>
            <p class="review-count" id="review-count"></p>
          </div>
          <div id="review-list" class="review-list"></div>
        </section>
      </div>

      <section id="reviews" class="pdp-reviews">
      <div class="reviews-head">
        <div>
          <p class="eyebrow">Reviews</p>
          <h2 class="reviews-title">Kept &amp; loved.</h2>
          <p class="reviews-lede">Honest notes from people who live with this piece.</p>
        </div>
        <button type="button" id="write-review" class="btn btn-ghost btn-sm">Write a review</button>
      </div>

      <div class="reviews-part">
        <p class="reviews-part-title">Product rating</p>
        <div class="reviews-summary">
          <div class="reviews-score">
            <p class="review-big">{{ number_format($product->rating, 1) }}</p>
            <div class="stars" aria-hidden="true">
              @foreach ($product->stars() as $filled)
                <svg class="{{ $filled ? '' : 'off' }}" viewBox="0 0 24 24"><use href="#i-star"/></svg>
              @endforeach
            </div>
            <p class="review-basis">Based on {{ $product->reviews_count }} reviews</p>
            <p class="review-again"><svg aria-hidden="true"><use href="#i-check"/></svg> 96% would buy again</p>
          </div>
          <ul class="review-bars" id="review-bars">
            @php $totalDist = array_sum(array_column($reviewDist, 1)); @endphp
            @foreach ($reviewDist as [$star, $count])
              <li>
                <span class="review-bar-label">{{ $star }} ★</span>
                <span class="review-bar-track"><span class="bar-fill" data-width="{{ $totalDist ? round($count / $totalDist * 100) : 0 }}%"></span></span>
                <span class="review-bar-count">{{ $count }}</span>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </section>
    </div>

    <section class="pdp-related">
      <div class="pdp-related-head">
        <h2 class="h-section">You may also like</h2>
        <a href="{{ route('shop') }}" class="link-arrow">Shop all <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div class="grid-4" style="margin-top:20px">
        @foreach ($related as $rel)
          @include('partials.product-card', ['product' => $rel])
        @endforeach
      </div>
    </section>
  </div>

  <div class="sticky-buy" id="sticky-buy">
    <div class="wrap sticky-buy-inner">
      <div style="min-width:0">
        <p class="sticky-buy-name">{{ $product->name }}</p>
        <p class="sticky-buy-price" id="sticky-price">{{ money($product->price) }}</p>
      </div>
      <button type="button" id="sticky-add" class="btn btn-ink btn-sm" style="margin-inline-start:auto">
        <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-cart"/></svg>
        Add to cart
      </button>
    </div>
  </div>

  <div class="review-modal" id="review-modal" aria-hidden="true">
    <div class="review-modal-card" role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
      <div class="review-modal-head">
        <div>
          <p class="eyebrow">Your words</p>
          <h3 id="review-modal-title">Write a review</h3>
        </div>
        <button type="button" class="review-modal-x" data-close-review aria-label="Close">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
        </button>
      </div>
      <form id="review-form" method="POST" action="{{ route('product.reviews.store', $product) }}">
        @csrf
        <div class="review-modal-body">
          <div class="review-form-error" id="review-form-error" role="alert"></div>
          <label class="rf"><span>Your name</span>
            <input type="text" name="name" id="rf-name" value="{{ auth()->user()->name ?? '' }}" maxlength="60" required />
          </label>
          <div class="rf-rating">
            <span>Your rating</span>
            <div class="star-input" role="radiogroup" aria-label="Rating">
              @for ($i = 1; $i <= 5; $i++)
                <button type="button" class="star-btn" data-star="{{ $i }}" role="radio" aria-checked="{{ $i === 5 ? 'true' : 'false' }}" aria-label="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                  <svg viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg>
                </button>
              @endfor
            </div>
            <input type="hidden" name="stars" id="rf-stars" value="5" />
          </div>
          <label class="rf"><span>Title</span>
            <input type="text" name="title" id="rf-title" maxlength="100" placeholder="Sum it up in a few words" required />
          </label>
          <label class="rf"><span>Review</span>
            <textarea name="body" id="rf-body" rows="4" maxlength="1200" placeholder="What did you love? How does it feel?" required></textarea>
          </label>
        </div>
        <div class="review-modal-foot">
          <button type="button" class="btn btn-ghost btn-sm" data-close-review>Cancel</button>
          <button type="submit" class="btn btn-ink btn-sm" id="review-submit">Publish review</button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  $(function () {
    var P = {
      colors: @json($product->colors),
      sizes: @json($product->sizes),
      stock: {{ $product->stock }},
      price: {{ $product->price }},
      art: @json($product->art),
      tint: @json($product->tint),
      reviews: @json($reviewData),
      reviewsCount: {{ $product->reviews_count }},
      materials: @json($product->materials),
      blurb: @json($product->blurb),
      productArt: @json($product->art),
      productTint: @json($product->tint),
      image: @json($product->imageUrl()),
      images: @json($product->images->map(fn ($image) => $image->imageUrl())->values()),
    };
    var GIFT = 60, MAX_QTY = 5;
    var state = {
      view: 0,
      color: P.colors[0].name,
      art: P.colors[0].art,
      tint: P.colors[0].tint,
      size: P.sizes[0].name,
      dim: P.sizes[0].dim,
      qty: 1,
      gift: false
    };
    function money(n) { return '\u09F3' + Number(n).toLocaleString('en-IN'); }

    /* Gallery */
    function galleryCount() { return (P.images && P.images.length) ? P.images.length : 4; }
    function colorImageIndex() {
      if (!(P.images && P.images.length)) return -1;
      var i = P.colors.findIndex(function (c) { return c.name === state.color; });
      if (i < 0) return -1;
      return i % P.images.length;
    }
    function slideMarkup(i, art, tint) {
      if (P.images && P.images.length) {
        var ci = P.colors[i] ? P.colors[i].name : '';
        var cap = ci ? '<span class="gv-tag">' + ci + '</span>' : '';
        return '<figure class="gview" data-view="' + i + '"><img class="gv-photo" src="' + P.images[i] + '" alt="' + P.productArt + '" />' + cap + '</figure>';
      }
      if (i === 0 && P.image) return '<figure class="gview" data-view="0"><img class="gv-photo" src="' + P.image + '" alt="' + P.productArt + '" /></figure>';
      if (i === 0) return '<figure class="gview" data-view="0"><div class="gv-book"></div><svg class="gv-art" viewBox="0 0 240 268" preserveAspectRatio="xMidYMid meet"><use href="#' + art + '"/></svg></figure>';
      if (i === 1) return '<figure class="gview" data-view="1"><div class="gv-closeup" style="background:' + tint + '"></div><svg class="gv-zoom" viewBox="0 0 240 268"><use href="#' + art + '"/></svg><span class="gv-tag">Close up · 2×</span></figure>';
      if (i === 2) return '<figure class="gview" data-view="2" style="background:#F7EDDF"><svg class="gv-linen" viewBox="0 0 200 200" preserveAspectRatio="none"><use href="#art-linen"/></svg><svg class="gv-art" viewBox="0 0 240 268" preserveAspectRatio="xMidYMid meet"><use href="#' + art + '"/></svg></figure>';
      return '<figure class="gview" data-view="3"><div class="gv-box" style="background:' + tint + '"></div><svg class="gv-art" viewBox="0 0 200 200" preserveAspectRatio="xMidYMid meet"><use href="#art-box"/></svg><span class="gv-tag">Gift-ready packaging</span></figure>';
    }
    function thumbMarkup(i, art, tint) {
      if (P.images && P.images.length) {
        return '<button type="button" class="thumb" data-thumb="' + i + '" aria-current="' + (i === 0) + '" aria-label="Show photo ' + (i + 1) + '"><span class="thumb-inner"><img class="thumb-photo" src="' + P.images[i] + '" alt="" /></span></button>';
      }
      var label = ['On the studio book', 'Close up', 'On linen', 'Gift box'][i];
      return '<button type="button" class="thumb" data-thumb="' + i + '" aria-current="' + (i === 0) + '" aria-label="Show photo ' + (i + 1) + ': ' + label + '">'
        + '<span class="thumb-inner" style="background:' + (i === 2 ? '#F7EDDF' : tint) + '"><svg viewBox="0 0 240 268" aria-hidden="true"><use href="#' + (i === 3 ? 'art-box' : art) + '"/></svg></span></button>';
    }
    function paintGallery() {
      var count = galleryCount(), indexes = [];
      for (var i = 0; i < count; i++) { indexes.push(i); }
      $('#gal-total').text(count);
      $('#gallery').html(indexes.map(function (i) { return slideMarkup(i, state.art, state.tint); }).join(''));
      $('#thumbs').html(indexes.map(function (i) { return thumbMarkup(i, state.art, state.tint); }).join(''));
      show(0);
    }
    function show(i) {
      var count = galleryCount();
      state.view = ((i % count) + count) % count;
      $('.gview').removeClass('is-active').attr('aria-hidden', 'true');
      $('.gview[data-view="' + state.view + '"]').addClass('is-active').removeAttr('aria-hidden');
      $('[data-thumb]').attr('aria-current', 'false');
      $('[data-thumb="' + state.view + '"]').attr('aria-current', 'true');
      $('#gal-index').text(state.view + 1);
    }
    function syncColourFromView() {
      if (!(P.images && P.images.length)) return;
      var c = P.colors[state.view % P.colors.length];
      if (!c || c.soldout || c.name === state.color) return;
      state.color = c.name; state.art = c.art; state.tint = c.tint;
      paintSwatches();
    }
    $('#thumbs').on('click', '[data-thumb]', function () { show(Number($(this).data('thumb'))); syncColourFromView(); });
    $('#gal-prev').on('click', function () { show(state.view - 1); syncColourFromView(); });
    $('#gal-next').on('click', function () { show(state.view + 1); syncColourFromView(); });
    $('#gallery').on('keydown', function (e) {
      if (e.key === 'ArrowLeft') { e.preventDefault(); show(state.view - 1); syncColourFromView(); }
      if (e.key === 'ArrowRight') { e.preventDefault(); show(state.view + 1); syncColourFromView(); }
    });
    var touchX = null;
    $('#gallery').on('touchstart', function (e) { touchX = e.originalEvent.changedTouches[0].clientX; });
    $('#gallery').on('touchend', function (e) {
      if (touchX === null) return;
      var dx = e.originalEvent.changedTouches[0].clientX - touchX;
      if (Math.abs(dx) > 42) { show(state.view + (dx < 0 ? 1 : -1)); syncColourFromView(); }
      touchX = null;
    });

    /* Swatches */
    function paintSwatches() {
      $('#swatches').html(P.colors.map(function (c) {
        return '<button type="button" class="swatch" role="radio" data-color="' + c.name + '" aria-checked="' + (c.name === state.color) + '"'
          + (c.soldout ? ' disabled' : '') + ' aria-label="' + c.name + (c.soldout ? ', sold out' : '') + '">'
          + '<span class="swatch-fill" style="background:' + c.tint + '"></span>'
          + '<svg class="swatch-tick" aria-hidden="true"><use href="#i-check"/></svg></button>';
      }).join(''));
      $('#color-label').text(state.color);
      $('#color-note').text(P.stock ? P.stock + ' left in ' + state.color : 'Sold out in ' + state.color);
      syncVariant();
    }
    $('#swatches').on('click', '.swatch', function () {
      if ($(this).prop('disabled')) return;
      var name = $(this).data('color');
      var c = P.colors.filter(function (x) { return x.name === name; })[0];
      state.color = name; state.art = c.art; state.tint = c.tint;
      paintSwatches();
      var imgIndex = colorImageIndex();
      if (imgIndex >= 0) { show(imgIndex); } else { paintGallery(); }
    });

    /* Sizes */
    function paintSizes() {
      $('#sizes').html(P.sizes.map(function (s) {
        return '<button type="button" class="size-opt" role="radio" data-size="' + s.name + '" data-dim="' + s.dim + '" aria-checked="' + (s.name === state.size) + '">' + s.name + ' · ' + s.dim + '</button>';
      }).join(''));
      $('#size-label').text(state.size + ' · ' + state.dim);
      syncVariant();
    }
    $('#sizes').on('click', '.size-opt', function () {
      state.size = $(this).data('size'); state.dim = $(this).data('dim');
      paintSizes();
    });

    function syncVariant() { $('#variant-input').val(state.color + ' · ' + state.size); }

    /* Qty / gift / total */
    function paintTotal() {
      $('#qty').text(state.qty);
      $('#qty-dec').prop('disabled', state.qty <= 1);
      $('#qty-inc').prop('disabled', state.qty >= MAX_QTY);
      var total = P.price * state.qty + (state.gift ? GIFT : 0);
      $('#line-total').text(money(total));
      $('#sticky-price').text(money(total));
      $('#qty-input').val(state.qty);
      $('#gift-input').val(state.gift ? 1 : 0);
    }
    $('#qty-inc').on('click', function () { if (state.qty < MAX_QTY) { state.qty++; paintTotal(); } });
    $('#qty-dec').on('click', function () { if (state.qty > 1) { state.qty--; paintTotal(); } });
    $('#gift').on('change', function () {
      state.gift = this.checked; paintTotal();
      if (state.gift) window.HBUI.toast('Gift wrap added · +৳60');
    });

    /* Wishlist toggle (server via global data-wish handler) keeps is-on in sync through store.js */
    $(document).on('hb:wish', function () {
      var on = $('#wish-toggle').hasClass('is-on');
      // handled by store.js toggling is-on for [data-wish]; nothing else required
    });

    /* PIN check */
    $('#pin-form').on('submit', function (e) {
      e.preventDefault();
      var pin = String($('#pin').val() || '').trim();
      var $out = $('#pin-result').removeClass('is-bad is-good').prop('hidden', false);
      if (!/^\d{6}$/.test(pin)) { $out.addClass('is-bad').text('Enter a 6-digit PIN code to check delivery.'); return; }
      var from = new Date(); from.setDate(from.getDate() + 5);
      var to = new Date(); to.setDate(to.getDate() + 8);
      var opts = { day: 'numeric', month: 'short' };
      $out.addClass('is-good').text('Arrives ' + from.toLocaleDateString('en-IN', opts) + ' – ' + to.toLocaleDateString('en-IN', opts) + ' to ' + pin + '. Free delivery over ৳999.');
    });
    $('#pin').on('input', function () { $(this).val(String($(this).val()).replace(/\D/g, '')); });

    /* Accordions */
    var ACC = [
      { t: 'Description', body: '<p>' + P.blurb + '</p>' }
    ];
    $('#acc-list').html(ACC.map(function (a, i) {
      return '<div class="acc-item' + (i === 0 ? ' is-open' : '') + '">'
        + '<h3><button type="button" class="acc-toggle" aria-expanded="' + (i === 0) + '" aria-controls="acc-' + i + '"><span>' + a.t + '</span><svg class="acc-icon" aria-hidden="true"><use href="#i-plus"/></svg></button></h3>'
        + '<div id="acc-' + i + '" class="acc-panel"><div><div class="acc-body">' + a.body + '</div></div></div></div>';
    }).join(''));
    $(document).on('click', '.acc-toggle', function () {
      var $item = $(this).closest('.acc-item');
      var open = $item.hasClass('is-open');
      $(this).attr('aria-expanded', open ? 'false' : 'true');
      $item.toggleClass('is-open', !open);
    });

    /* Reviews */
    var filter = 'all';
    function starRow(n) {
      var out = '<span class="stars">';
      for (var i = 0; i < 5; i++) out += '<svg class="' + (i < n ? '' : 'off') + '" viewBox="0 0 24 24" aria-hidden="true"><use href="#i-star"/></svg>';
      return out + '</span>';
    }
    function renderReviews() {
      var list = P.reviews.filter(function (r) {
        if (filter === 'photos') return r.photos;
        if (filter === '5' || filter === '4') return r.stars === Number(filter);
        return true;
      });
      if (!list.length) {
        $('#review-list').html('<p class="review-empty">No reviews match that filter. <button type="button" class="link-inline" data-review-reset>Show all reviews</button></p>');
      } else {
        $('#review-list').html(list.map(function (r) {
          return '<article class="review-card">'
            + '<div class="review-card-head"><span class="review-avatar" aria-hidden="true">' + r.initials + '</span>'
            + '<div style="min-width:0"><p class="review-name">' + r.name + '</p>'
            + '<p class="review-meta">' + r.date + (r.verified ? ' · <span class="review-verified">Verified purchase</span>' : '') + '</p></div></div>'
            + '<div class="review-stars-row">' + starRow(r.stars) + '</div>'
            + '<p class="review-title">' + r.title + '</p>'
            + '<p class="review-body">' + r.body + '</p>'
            + (r.photos ? '<div class="review-photos"><span style="background:' + P.productTint + '"><svg viewBox="0 0 240 268" aria-hidden="true"><use href="#' + P.productArt + '"/></svg></span><span style="background:#F8F2E9"><svg viewBox="0 0 200 200" aria-hidden="true"><use href="#art-box"/></svg></span></div>' : '')
            + '<button type="button" class="review-helpful" aria-pressed="false" data-helpful>Helpful <span class="helpful-count">' + r.helpful + '</span></button>'
            + '</article>';
        }).join(''));
      }
      $('#review-count').text('Showing ' + list.length + ' of ' + P.reviewsCount);
    }
    $('#review-filters').on('click', '[data-review-filter]', function () {
      filter = $(this).data('review-filter');
      $('#review-filters [data-review-filter]').attr('aria-pressed', 'false');
      $(this).attr('aria-pressed', 'true');
      renderReviews();
    });
    $(document).on('click', '[data-review-reset]', function () {
      filter = 'all';
      $('#review-filters [data-review-filter]').attr('aria-pressed', 'false');
      $('#review-filters [data-review-filter="all"]').attr('aria-pressed', 'true');
      renderReviews();
    });
    $(document).on('click', '[data-helpful]', function () {
      var $b = $(this);
      var on = $b.attr('aria-pressed') === 'true';
      $b.attr('aria-pressed', on ? 'false' : 'true').toggleClass('is-on', !on);
      $b.find('.helpful-count').text(function (i, t) { return Number(t) + (on ? -1 : 1); });
    });
    /* Write a review */
    var $rmodal = $('#review-modal');
    function paintStarInput(n) {
      $('.star-btn').each(function () {
        var v = Number($(this).data('star'));
        $(this).toggleClass('is-on', v <= n).attr('aria-checked', v === n ? 'true' : 'false');
      });
    }
    function openReview() { $rmodal.addClass('open').attr('aria-hidden', 'false'); }
    function closeReview() { $rmodal.removeClass('open').attr('aria-hidden', 'true'); }
    $('#write-review').on('click', openReview);
    $('[data-close-review]').on('click', closeReview);
    $rmodal.on('click', function (e) { if (e.target === this) closeReview(); });
    $(document).on('keydown', function (e) { if (e.key === 'Escape' && $rmodal.hasClass('open')) closeReview(); });
    $('.star-btn').on('click', function () {
      $('#rf-stars').val($(this).data('star'));
      paintStarInput(Number($(this).data('star')));
    });
    paintStarInput(Number($('#rf-stars').val()) || 5);
    $('#review-form').on('submit', function (e) {
      e.preventDefault();
      var $err = $('#review-form-error').removeClass('show').text('');
      var $btn = $('#review-submit').prop('disabled', true);
      $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' }
      }).done(function (res) {
        window.HBUI.toast(res.message);
        closeReview();
        setTimeout(function () { window.location.reload(); }, 650);
      }).fail(function (xhr) {
        var msg = 'Something went wrong. Please try again.';
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          var k = Object.keys(xhr.responseJSON.errors)[0];
          if (k) msg = xhr.responseJSON.errors[k][0];
        } else if (xhr.responseJSON && xhr.responseJSON.message) {
          msg = xhr.responseJSON.message;
        }
        $err.text(msg).addClass('show');
      }).always(function () { $btn.prop('disabled', false); });
    });

    /* Add to cart (ajax) */
    $('#add-form').on('submit', function (e) {
      // Let "Buy it now" fall through to full-page submit to checkout
      if (e.originalEvent && e.originalEvent.submitter && e.originalEvent.submitter.id === 'buy-now') {
        return;
      }
      e.preventDefault();
      var $btn = $('#add-to-cart').prop('disabled', true);
      $('#add-label').text('Adding…');
      $.ajax({
        url: $(this).attr('action'), method: 'POST', data: $(this).serialize(),
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' },
        success: function () {
          $('#add-status').text('Added to your cart');
          $('[data-cart-open]').first().trigger('click');
        },
        complete: function () {
          $btn.prop('disabled', false); $('#add-label').text('Add to cart');
        }
      });
    });
    $('#sticky-add').on('click', function () { $('#add-to-cart').trigger('click'); });

    /* Sticky bar */
    var ctaTop = 0;
    var $sticky = $('#sticky-buy');
    function recompute() { ctaTop = $('#add-to-cart').offset().top; }
    $(window).on('scroll', function () {
      if (window.innerWidth >= 1024) { $sticky.removeClass('is-shown'); return; }
      $sticky.toggleClass('is-shown', $(window).scrollTop() > ctaTop + 120);
    });

    /* Boot */
    paintSwatches(); paintSizes(); paintGallery(); paintTotal(); renderReviews(); recompute();
    var bootImg = colorImageIndex();
    if (bootImg > 0) { show(bootImg); }
    setTimeout(function () { $('.bar-fill').each(function () { $(this).css('width', $(this).data('width')); }); }, 200);
  });
</script>
@endpush
