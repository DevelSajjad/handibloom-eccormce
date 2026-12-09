<!DOCTYPE html>
<html lang="en">
@php
  // a single settings read keeps the header, footer and contact page in sync
  $site = \App\Models\SiteSetting::current();
@endphp
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="theme-color" content="#FCF8F3" />
  <title>@yield('title', $site->site_name.' — '.($site->tagline ?: 'Handmade with Love'))</title>
  <meta name="description" content="@yield('description', $site->meta_description ?: 'Unique handmade creations for a brighter you. Small-batch jewelry, home décor and candles, each piece crafted by hand and inspired by nature.')" />
  @if ($site->faviconUrl())
    <link rel="icon" href="{{ $site->faviconUrl() }}" />
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,300;0,400;0,500;0,600;1,300&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/app.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/home.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/pages.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/store.css') }}" />
  @stack('styles')
  <meta name="csrf-token" content="{{ csrf_token() }}" />
</head>
<body>
  @include('partials.header', ['site' => $site])

  <main>
    @yield('content')
  </main>

  @include('partials.footer', ['site' => $site])
  @include('partials.cart-drawer')
  @include('partials.search-drawer')

  <div class="toast" role="status" aria-live="polite" data-open="false"></div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    window.HB = {
      csrf: document.querySelector('meta[name="csrf-token"]').content,
      urls: {
        cartItems: @json(route('cart.items')),
        cartAdd: @json(route('cart.add')),
        cartQty: @json(route('cart.qty')),
        cartRemove: @json(route('cart.remove')),
        wishToggle: @json(route('wishlist.toggle')),
        search: @json(route('search')),
        checkout: @json(route('checkout')),
        cart: @json(route('cart'))
      },
      initialWishCount: {{ $wishCount ?? 0 }}
    };
  </script>
  @if (session('status'))
    <script>window.HB.flash = @json(session('status'));</script>
  @endif
  <script src="{{ asset('assets/sprite.js') }}"></script>
  <script src="{{ asset('assets/store.js') }}"></script>
  @stack('scripts')
</body>
</html>
