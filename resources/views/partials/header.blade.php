@php
  $nav = [
    ['route' => 'home', 'label' => 'Home'],
    ['route' => 'shop', 'label' => 'Shop'],
    ['route' => 'collections', 'label' => 'Collections'],
    ['route' => 'story', 'label' => 'Our Story'],
    ['route' => 'contact', 'label' => 'Contact'],
  ];
  $is = fn (string $route) => request()->routeIs($route) ? ' aria-current="page"' : '';
@endphp
<header id="site-header" style="position:sticky;top:0;z-index:40;background:rgba(252,248,243,.95);backdrop-filter:blur(6px);transition:box-shadow .3s">
  <div class="wrap" style="display:flex;height:68px;align-items:center;gap:24px">
    <a href="{{ route('home') }}" class="hb-logo" style="display:flex;align-items:center;gap:10px;color:var(--terra)" aria-label="HandiBloom home">
      <svg style="height:32px;width:32px" aria-hidden="true"><use href="#logo-mark"/></svg>
      <span style="line-height:1.15">
        <span style="display:block;font-size:19px;font-weight:500;letter-spacing:-.015em;color:var(--ink)">HandiBloom</span>
        <span style="margin-top:2px;display:block;font-size:9.5px;letter-spacing:.06em;color:var(--muted)">Handmade with Love</span>
      </span>
    </a>
    <nav aria-label="Primary" style="margin-inline:auto;display:none;align-items:center;gap:32px;font-size:12.5px;color:rgba(34,48,43,.85)" id="primary-nav">
      @foreach ($nav as $item)
        <a href="{{ route($item['route']) }}" class="nav-link"{!! $is($item['route']) !!}>{{ $item['label'] }}</a>
      @endforeach
    </nav>
    <div style="margin-inline-start:auto;display:flex;align-items:center;gap:6px" class="header-actions">
      <button type="button" data-search-open style="display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8);transition:background .2s,color .2s" aria-label="Search the shop" class="hb-icon">
        <svg style="height:19px;width:19px" aria-hidden="true"><use href="#i-search"/></svg></button>
      <a href="{{ auth()->check() ? route('account') : route('login') }}" style="display:none;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8);transition:background .2s,color .2s" aria-label="{{ auth()->check() ? 'Your account' : 'Sign in' }}" class="hb-icon account-icon">
        <svg style="height:19px;width:19px" aria-hidden="true"><use href="#i-user"/></svg></a>
      <a href="{{ route('wishlist') }}" data-wish-label style="position:relative;display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8);transition:background .2s,color .2s" aria-label="Wishlist" class="hb-icon">
        <svg style="height:19px;width:19px" aria-hidden="true"><use href="#i-heart"/></svg>
        <span class="js-wish-count" @if ($wishCount === 0) hidden @endif style="position:absolute;top:-2px;inset-inline-end:2px;display:grid;place-items:center;height:16px;min-width:16px;border-radius:999px;background:var(--terra);padding-inline:4px;font-size:9px;font-weight:500;color:#fff">{{ $wishCount }}</span></a>
      <button type="button" data-cart-open data-cart-label style="position:relative;display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.85);transition:background .2s,color .2s" aria-label="Cart, {{ $cartCount }} items" class="hb-icon">
        <svg style="height:21px;width:21px" aria-hidden="true"><use href="#i-cart"/></svg>
        <span class="js-cart-count" style="position:absolute;top:-2px;inset-inline-end:0;display:grid;place-items:center;height:17px;min-width:17px;border-radius:999px;background:var(--rose);padding-inline:4px;font-size:9.5px;font-weight:500;color:#fff" aria-live="polite">{{ $cartCount }}</span></button>
      <button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu" style="display:grid;place-items:center;height:40px;width:40px;border-radius:999px;color:rgba(34,48,43,.8)" class="hb-icon menu-icon">
        <svg style="height:20px;width:20px" aria-hidden="true"><use href="#i-menu"/></svg></button>
    </div>
  </div>
  <div id="mobile-menu" style="display:none">
    <nav aria-label="Mobile" style="display:flex;flex-direction:column;padding:4px 20px 14px;font-size:13px;border-top:1px solid rgba(237,230,220,.7)">
      @foreach ($nav as $item)
        <a href="{{ route($item['route']) }}" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">{{ $item['label'] }}</a>
      @endforeach
      @auth
        <a href="{{ route('account') }}" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">Account</a>
        <form method="POST" action="{{ route('logout') }}" style="border-bottom:1px solid rgba(237,230,220,.7)">
          @csrf
          <button type="submit" style="width:100%;padding:13px 0;text-align:start;font-size:13px;background:none;border:0;color:inherit;cursor:pointer">Sign out</button>
        </form>
      @else
        <a href="{{ route('login') }}" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">Sign in</a>
        <a href="{{ route('register') }}" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">Create an account</a>
      @endauth
      <a href="{{ route('wishlist') }}" style="border-bottom:1px solid rgba(237,230,220,.7);padding:13px 0">Wishlist</a>
      <a href="{{ route('track') }}" style="padding:13px 0">Track an order</a>
    </nav>
  </div>
</header>
