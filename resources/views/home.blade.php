@extends('layouts.app')

@section('title', page_title())
@section('description', 'Unique handmade creations for a brighter you. Small-batch jewelry, home décor and candles, each piece crafted by hand and inspired by nature.')

@section('content')
  <section class="hb-hero">
    <div class="hero-media" aria-hidden="true"></div>
    <div class="hero-grain" aria-hidden="true"></div>

    <div class="wrap hb-hero-grid">
      <div style="max-width:560px">
        <div id="hero-copy" class="slide-copy">
          <h1 id="hero-title" class="hb-hero-title">
            <span style="display:block">Unique Handmade</span>
            <span style="display:block">Creations</span>
            <span class="accent" id="hero-accent" style="display:block;font-weight:400;color:var(--terra)">for a Brighter You</span>
          </h1>
        </div>
        <a href="{{ $heroSlides[0]['link'] ?? route('shop') }}" id="hero-cta" class="hero-cta">
          <span class="hero-cta-text" id="hero-cta-label">{{ $heroSlides[0]['link_label'] ?? 'Shop Now' }}</span>
          <span class="hero-cta-puck" aria-hidden="true">
            <svg><use href="#i-arrow"/></svg>
          </span>
        </a>
        <div class="hero-dots-mobile" style="margin-top:30px;display:flex;align-items:center;gap:6px">
          @foreach ($heroSlides as $i => $slide)
            <button type="button" class="hero-dot" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif></button>
          @endforeach
        </div>
      </div>

      <div class="hb-hero-art">
        <div class="hero-book" aria-hidden="true">
          <img id="hero-frame-image" class="hero-book-photo" alt="" hidden />
          <span class="hero-book-inner"></span>
          <span class="hero-book-spine"></span>
          <span class="hero-book-shadow"></span>
        </div>
        <svg class="hero-piece" id="hero-piece" viewBox="0 0 240 268" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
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
      @foreach ($heroSlides as $i => $slide)
        <button type="button" class="hero-dot" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}" @if ($i === 0) aria-current="true" @endif></button>
      @endforeach
    </div>
  </section>

  <section class="wrap reveal" style="padding-top:56px">
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:16px">
      <h2 class="h-section">Shop by Category</h2>
      <a href="{{ route('shop') }}" class="link-arrow">View All <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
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
        @if ($promo->imageUrl())
          <img class="promo-photo" src="{{ $promo->imageUrl() }}" alt="{{ $promo->title_top }}" loading="lazy" />
        @else
          <svg viewBox="0 0 200 220" aria-hidden="true"><use href="#{{ $promo->art ?: 'art-candle' }}"/></svg>
        @endif
      </div>
      <div class="promo-copy">
        @if ($promo->kicker)
          <p class="eyebrow" style="color:rgba(95,122,106,.85)">{{ $promo->kicker }}</p>
        @endif
        <h2 class="promo-title">
          {{ $promo->title_top }}@if ($promo->title_accent)<br /><span style="color:var(--sagedeep)">{{ $promo->title_accent }}</span>@endif
        </h2>
        @if ($promo->body)
          <p class="promo-body">{{ $promo->body }}</p>
        @endif
        @if ($promo->button_label)
          <a href="{{ $promo->link_url ?: route('shop', ['cat' => 'decor']) }}" class="btn btn-sage" style="margin-top:26px">
            {{ $promo->button_label }} <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a>
        @endif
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
      <div>
        <h2 class="h-section">Real Creations, Real Moments</h2>
        <p class="section-note">Photographs from the studio floor — new pieces, old favourites, and the mess in between.</p>
      </div>
      <a href="{{ route('contact') }}" class="link-arrow" style="color:var(--terra)">
        <svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-instagram"/></svg>
        Follow Us {!! '&#64;'.\Illuminate\Support\Str::slug(\App\Models\SiteSetting::current()->site_name, '') !!}
        <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg>
      </a>
    </div>

    <ul class="ig-grid">
      @foreach ($gallery as $moment)
        <li>
          <a class="ig-tile" href="{{ $moment->link_url ?: route('shop') }}"
             style="background:{{ $moment->tint() }}"
             aria-label="{{ $moment->caption ?: 'Studio photo '.$loop->iteration }}">
            @if ($moment->imageUrl())
              <img src="{{ $moment->imageUrl() }}" alt="{{ $moment->caption }}" loading="lazy" />
            @else
              <svg aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $moment->art }}"/></svg>
            @endif
            @if ($moment->caption)
              <span class="ig-caption">{{ $moment->caption }}</span>
            @endif
          </a>
        </li>
      @endforeach
    </ul>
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

    /* Hero carousel */
    var slides = @json($heroSlides);
    var idx = 0;
    var timer = null;
    function paint(i, animate) {
      idx = i;
      var s = slides[i];
      $('.hero-dot').each(function () {
        var on = Number($(this).attr('data-slide')) === i;
        var $d = $(this);
        $d.toggleClass('is-active', on);
        if (on) {
          $d.attr('aria-current', 'true');
          // restart the fill animation when this slide is (re)selected
          var node = $d[0];
          node.style.animation = 'none';
          node.offsetHeight;
          node.style.animation = '';
        } else {
          $d.removeAttr('aria-current');
        }
      });
      $('#hero-art').attr('href', '#' + s.art);
      var book = document.querySelector('.hero-book');
      if (s.image) {
        $('#hero-frame-image').attr('src', s.image).removeAttr('hidden');
        $('#hero-piece').attr('hidden', 'hidden');
        if (book) { book.className = 'hero-book has-photo frame-' + (s.frame || 'book'); }
      } else {
        $('#hero-frame-image').attr('hidden', 'hidden').removeAttr('src');
        $('#hero-piece').removeAttr('hidden');
        if (book) { book.className = 'hero-book'; }
      }
      if (s.link) { $('#hero-cta').attr('href', s.link); }
      if (s.link_label) { $('#hero-cta-label').text(s.link_label); }
      var apply = function () {
        $('#hero-title').html('<span style="display:block">' + s.title[0] + '</span><span style="display:block">' + s.title[1] + '</span><span style="display:block;font-weight:400;color:var(--terra)">' + s.accent + '</span>');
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
  });
</script>
@endpush
