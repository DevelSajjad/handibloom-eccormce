@extends('layouts.app')

@section('title', 'Page not found — HandiBloom')

@section('content')
  @php
    $recs = \App\Models\Product::with('category', 'maker')->orderBy('position')->take(4)->get();
  @endphp
  <div class="wrap">
    <div class="notfound">
      <p class="notfound-mark" aria-hidden="true">404</p>
      <h1>This shelf is empty</h1>
      <p>The page you were looking for is not here. It may have been an old link, or a piece that sold out and was taken down.</p>
      <div class="notfound-actions">
        <a href="{{ route('home') }}" class="btn btn-ink">Back to home</a>
        <a href="{{ route('shop') }}" class="btn btn-soft">Browse the shop</a>
      </div>

      <div class="notfound-links">
        <a href="{{ route('shop', ['cat' => 'jewelry']) }}" class="chip">Jewelry</a>
        <a href="{{ route('shop', ['cat' => 'bangles']) }}" class="chip">Bangles</a>
        <a href="{{ route('shop', ['cat' => 'candles']) }}" class="chip">Candles</a>
        <a href="{{ route('shop', ['cat' => 'decor']) }}" class="chip">Home Décor</a>
        <a href="{{ route('track') }}" class="chip">Track an order</a>
        <a href="{{ route('contact') }}" class="chip">Contact us</a>
      </div>
    </div>

    <section style="margin-top:24px;border-top:1px solid var(--line);padding-top:32px">
      <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px">
        <h2 class="h-section">While you are here</h2>
        <a href="{{ route('shop') }}" class="link-arrow">Shop all <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div class="grid-4" style="margin-top:20px">
        @foreach ($recs as $rec)
          @include('partials.product-card', ['product' => $rec])
        @endforeach
      </div>
    </section>
  </div>
@endsection
