@extends('layouts.app')

@section('title', 'HandiBloom — Handmade with Love')
@section('description', 'Unique handmade creations for a brighter you. Small-batch jewelry, home décor and candles, each piece crafted by hand and inspired by nature.')

@section('content')
  <section class="hb-hero">
    <div class="hero-media" aria-hidden="true"></div>
    <div class="hero-grain" aria-hidden="true"></div>

    <div class="wrap hb-hero-grid">
      <div style="max-width:560px">
        <div id="hero-copy" class="slide-copy">
          <p class="eyebrow" id="hero-kicker">Handmade with love</p>
          <h1 id="hero-title" class="hb-hero-title">
            <span style="display:block">Unique Handmade</span>
            <span style="display:block">Creations</span>
            <span class="accent" id="hero-accent" style="display:block;font-weight:400;color:var(--terra)">for a Brighter You</span>
          </h1>
          <p id="hero-desc" class="hb-hero-desc">Explore handmade jewelry, home décor, candles and more — each piece crafted with love and inspired by nature.</p>
        </div>
        <a href="{{ route('shop') }}" class="btn btn-terra" style="margin-top:26px">
          Shop Now
          <svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-arrow"/></svg>
        </a>
        <div class="hero-dots-mobile" style="margin-top:30px;display:flex;align-items:center;gap:6px">
          @for ($i = 0; $i < 4; $i++)
            <button type="button" class="hero-dot" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif></button>
          @endfor
        </div>
      </div>

      <div class="hb-hero-art">
        <div class="hero-book" aria-hidden="true">
          <span class="hero-book-inner"></span>
          <span class="hero-book-spine"></span>
          <span class="hero-book-shadow"></span>
        </div>
        <svg class="hero-piece" viewBox="0 0 240 268" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
          <use id="hero-art" href="#art-earrings" />
        </svg>
        <svg class="hero-sprig" viewBox="0 0 200 140" aria-hidden="true">
          <g stroke="#C9A46B" fill="none" stroke-width="1.3">
            <path d="M10 126c34-24 54-52 90-68"/><path d="M66 92c18-8 30-20 40-36"/><path d="M112 58c12 2 22 2 32-2"/>
          </g>
          <g fill="#D7B589" opacity=".85">
            <circle cx="102" cy="56" r="6.5"/><circle cx="120" cy="42" r="4.4"/><circle cx="86" cy="74" r="4.8"/>
            <circle cx="138" cy="58" r="5.2"/><circle cx="124" cy="78" r="3.4"/><circle cx="148" cy="38" r="3"/>
          </g>
        </svg>
      </div>
    </div>

    <div class="hero-dots" aria-label="Slides">
      @for ($i = 0; $i < 4; $i++)
        <button type="button" class="hero-dot" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif></button>
      @endfor
    </div>
  </section>

  <section class="wrap reveal" style="padding-top:56px">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px">
      <h2 class="h-section">Shop by Category</h2>
      <a href="{{ route('collections') }}" class="link-arrow">View All <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </div>
    <ul class="cat-rail" id="cat-rail"></ul>
  </section>

  <section class="wrap reveal" style="padding-top:64px">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px">
      <h2 class="h-section">Featured Products</h2>
      <div class="tabs-scroll no-scrollbar" role="tablist" aria-label="Product categories" id="home-tabs">
        <button type="button" class="tab-link is-active" role="tab" aria-selected="true" data-filter="all">All</button>
        <button type="button" class="tab-link" role="tab" aria-selected="false" data-filter="jewelry">Jewelry</button>
        <button type="button" class="tab-link" role="tab" aria-selected="false" data-filter="bangles">Bangles</button>
        <button type="button" class="tab-link" role="tab" aria-selected="false" data-filter="decor">Home Décor</button>
        <button type="button" class="tab-link" role="tab" aria-selected="false" data-filter="candles">Candles</button>
      </div>
    </div>
    <div id="featured-grid" class="grid-4" style="margin-top:22px" aria-live="polite">
      @foreach ($all as $product)
        <div class="hb-featured-slot" data-cat="{{ $product->category->slug }}" data-order="{{ $loop->index }}" @if (! $featured->contains('id', $product->id)) style="display:none" @endif>
          @include('partials.product-card', ['product' => $product])
        </div>
      @endforeach
    </div>
    <div style="margin-top:24px;text-align:center">
      <a href="{{ route('shop') }}" class="btn btn-ghost">See all 18 pieces <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </div>
  </section>

  <section class="wrap reveal" style="padding-top:64px">
    <div class="promo">
      <div class="promo-media">
        <span class="promo-glow" aria-hidden="true"></span>
        <svg viewBox="0 0 200 220" aria-hidden="true"><use href="#art-candle"/></svg>
      </div>
      <div class="promo-copy">
        <p class="eyebrow" style="color:rgba(95,122,106,.85)">Handmade candles &amp; décor</p>
        <h2 class="promo-title">Little Details<br /><span style="color:var(--sagedeep)">Big Happiness</span></h2>
        <p class="promo-body">Beautiful handmade candles and decorative pieces to make your home feel special.</p>
        <a href="{{ route('shop', ['cat' => 'decor']) }}" class="btn btn-sage" style="margin-top:26px">
          Explore Home Décor <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-arrow"/></svg>
        </a>
      </div>
    </div>
  </section>

  <section class="wrap reveal" style="padding-top:48px">
    <ul class="trust">
      <li><svg aria-hidden="true"><use href="#i-leaf"/></svg><span><strong>Unique Handmade</strong><em>Items</em></span></li>
      <li><svg aria-hidden="true"><use href="#i-truck"/></svg><span><strong>Fast &amp; Secure</strong><em>Delivery</em></span></li>
      <li><svg aria-hidden="true"><use href="#i-heart"/></svg><span><strong>Loved by</strong><em>1000+ Customers</em></span></li>
      <li><svg aria-hidden="true"><use href="#i-shield"/></svg><span><strong>Premium</strong><em>Quality</em></span></li>
    </ul>
  </section>

  <section class="wrap reveal" style="padding-top:56px">
    <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:12px">
      <h2 class="h-section">Real Creations, Real Moments</h2>
      <a href="{{ route('story') }}" class="link-arrow" style="color:var(--terra)">
        <svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-instagram"/></svg>
        Follow Us @handibloom
        <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg>
      </a>
    </div>
    <ul class="ig-grid" id="ig-grid"></ul>
  </section>

  <section class="wrap reveal" style="padding-top:56px">
    <div class="newsletter">
      <div style="max-width:440px">
        <p class="eyebrow">The studio letter</p>
        <h2 class="h-section" style="margin-top:10px">One email a month. New pieces, first.</h2>
        <p style="margin-top:8px;font-size:12.5px;line-height:1.75;color:var(--muted)">Batch notes, restock dates and the occasional imperfect sample sale. No noise.</p>
      </div>
      <form id="newsletter" class="newsletter-form" novalidate>
        <label for="nl-email" class="sr-only-label">Email address</label>
        <input id="nl-email" name="email" type="email" class="field" placeholder="you@example.com" autocomplete="email" />
        <button type="submit" class="btn btn-ink" style="height:46px">Subscribe</button>
        <p id="nl-msg" class="field-error" hidden></p>
      </form>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  $(function () {
    /* Category rail */
    var cats = [
      { cat: 'jewelry', label: 'Resin Jewelry', art: 'art-earrings' },
      { cat: 'bangles', label: 'Resin Bangles', art: 'art-bangles-red' },
      { cat: 'bangles', label: 'Fabric Bangles', art: 'art-bangles-velvet' },
      { cat: 'jewelry', label: 'Handmade Jewelry', art: 'art-bangle-blue' },
      { cat: 'candles', label: 'Candles & Décor', art: 'art-feltflowers' },
      { cat: 'decor', label: 'Wall Décor', art: 'art-mandala' },
      { cat: 'accessories', label: 'Keychains & Accessories', art: 'art-keychains' }
    ];
    $('#cat-rail').html(cats.map(function (c) {
      return '<li><a class="cat-link" href="{{ route('shop') }}?cat=' + c.cat + '">'
        + '<span class="cat-circle"><svg aria-hidden="true" viewBox="0 0 200 200"><use href="#' + c.art + '"/></svg></span>'
        + '<span class="cat-label">' + c.label + '</span></a></li>';
    }).join(''));

    /* Featured tabs */
    var DEFAULT_IDS = @json($featured->pluck('id'));
    function applyFilter(filter) {
      var $slots = $('#featured-grid .hb-featured-slot');
      $slots.each(function () { $(this).hide(); });
      var $grid = $('#featured-grid');
      $grid.find('.hb-empty').remove();

      var $matched = filter === 'all'
        ? $slots.filter(function () { return DEFAULT_IDS.indexOf(Number($(this).find('.product-card').data('id'))) > -1; })
        : $slots.filter(function () { return $(this).data('cat') === filter; });

      if ($matched.length === 0) {
        $grid.append('<p class="hb-empty" style="grid-column:1/-1;border:1px dashed var(--line-2);border-radius:14px;padding:44px 20px;text-align:center;font-size:12.5px;color:var(--muted)">Nothing here yet. Try another category.</p>');
        return;
      }
      $matched.slice(0, 4).show();
    }
    applyFilter('all');
    $('#home-tabs').on('click', '.tab-link', function () {
      $('#home-tabs .tab-link').removeClass('is-active').attr('aria-selected', 'false');
      $(this).addClass('is-active').attr('aria-selected', 'true');
      applyFilter($(this).data('filter'));
    });

    /* Instagram strip */
    var ig = ['art-earrings', 'art-bangles-red', 'art-candle', 'art-feltflowers', 'art-mandala', 'art-wreath'];
    var igBg = ['#F7F0E6', '#F7EFE9', '#F3EDE2', '#FDFBF7', '#F6F0E6', '#F4F3EC'];
    $('#ig-grid').html(ig.map(function (art, i) {
      return '<li><a class="ig-tile" href="{{ route('story') }}" style="background:' + igBg[i] + '" aria-label="Studio photo ' + (i + 1) + '">'
        + '<svg aria-hidden="true" viewBox="0 0 200 200"><use href="#' + art + '"/></svg></a></li>';
    }).join(''));

    /* Hero carousel */
    var slides = @json($heroSlides);
    var idx = 0;
    var timer = null;
    function paint(i, animate) {
      idx = i;
      var s = slides[i];
      $('.hero-dot').each(function () {
        var on = Number($(this).attr('data-slide')) === i;
        $(this).toggleClass('is-active', on);
        if (on) { $(this).attr('aria-current', 'true'); } else { $(this).removeAttr('aria-current'); }
      });
      $('#hero-art').attr('href', '#' + s.art);
      var apply = function () {
        $('#hero-kicker').text(s.kicker);
        $('#hero-title').html('<span style="display:block">' + s.title[0] + '</span><span style="display:block">' + s.title[1] + '</span><span style="display:block;font-weight:400;color:var(--terra)">' + s.accent + '</span>');
        $('#hero-desc').text(s.desc);
        $('#hero-copy').removeClass('is-out');
      };
      if (!animate) { apply(); return; }
      $('#hero-copy').addClass('is-out');
      setTimeout(apply, 240);
    }
    function autoplay() {
      clearInterval(timer);
      timer = setInterval(function () { paint((idx + 1) % slides.length, true); }, 7000);
    }
    $(document).on('click', '.hero-dot', function () {
      paint(Number($(this).attr('data-slide')), true);
      autoplay();
    });
    paint(0, false);
    autoplay();

    /* Newsletter */
    $('#newsletter').on('submit', function (e) {
      e.preventDefault();
      var val = String($('#nl-email').val() || '').trim();
      var $msg = $('#nl-msg');
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
        $('#nl-email').attr('aria-invalid', 'true');
        $msg.text('That email does not look complete yet.').prop('hidden', false);
        return;
      }
      $('#nl-email').removeAttr('aria-invalid').val('');
      $msg.prop('hidden', true);
      window.HBUI.toast('You are on the list. One letter a month.');
    });
  });
</script>
@endpush
