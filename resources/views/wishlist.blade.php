@extends('layouts.app')

@section('title', 'Your wishlist — HandiBloom')
@section('description', 'The handmade pieces you have saved for later.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Wishlist</span>
    </nav>

    <header class="page-head">
      <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:14px">
        <div>
          <p class="eyebrow">Saved for later</p>
          <h1 class="h-display" style="margin-top:10px">Your wishlist</h1>
          <p class="page-lede">
            @if ($products->count())
              {{ $products->count() }} {{ $products->count() === 1 ? 'piece' : 'pieces' }} saved · {{ money($total) }} if you take them all.
            @else
              Nothing saved yet. Tap the heart on any piece and it will wait here.
            @endif
          </p>
        </div>
        @if ($products->count())
          <div style="display:flex;gap:8px">
            <form method="POST" action="{{ route('wishlist.addAll') }}">@csrf<button type="submit" class="btn btn-soft btn-sm">Add all to cart</button></form>
            <form method="POST" action="{{ route('wishlist.clear') }}">@csrf<button type="submit" class="btn btn-soft btn-sm">Clear</button></form>
          </div>
        @endif
      </div>
    </header>

    <div class="wish-layout">
      @if ($products->count())
        <div class="grid-4">
          @foreach ($products as $product)
            @include('partials.product-card', ['product' => $product])
          @endforeach
        </div>
      @else
        <div class="empty-state" style="margin-top:28px">
          <svg aria-hidden="true"><use href="#i-heart"/></svg>
          <p class="empty-title">Nothing saved yet</p>
          <p class="empty-body">Tap the heart on anything you like. Saved pieces stay with your session until you remove them.</p>
          <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Browse the shop</a>
        </div>
      @endif
    </div>

    @if ($recs->count())
      <section style="margin-top:56px;border-top:1px solid var(--line);padding-top:32px">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px">
          <h2 class="h-section">Others are saving</h2>
          <a href="{{ route('shop') }}" class="link-arrow">Shop all <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
        <div class="grid-4" style="margin-top:20px">
          @foreach ($recs as $rec)
            @include('partials.product-card', ['product' => $rec])
          @endforeach
        </div>
      </section>
    @endif
  </div>
@endsection
