@extends('layouts.app')

@section('title', $title.' — HandiBloom')
@section('description', 'Browse every handmade piece: resin jewelry, bangles, candles, home décor and accessories from twelve Indian makers.')

@php
  $qs = function (array $overrides = []) use ($filters) {
    $merged = array_merge($filters, $overrides);
    $query = array_filter($merged, fn ($v, $k) => ! ($k === 'cat' && $v === 'all')
      && ! ($k === 'sort' && $v === 'featured')
      && ! ($k === 'price' && $v === 'all')
      && ! ($k === 'maker' && $v === 'all'), ARRAY_FILTER_USE_BOTH);
    return route('shop', $query);
  };
@endphp

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Shop</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">The full table</p>
      <h1 class="h-display">{{ $title }}</h1>
      <p class="page-lede">{{ $lede }}</p>
    </header>

    <div class="shop-bar">
      <div class="shop-filters" role="group" aria-label="Filter by category">
        @foreach (['all' => 'All', 'jewelry' => 'Jewelry', 'bangles' => 'Bangles', 'candles' => 'Candles', 'decor' => 'Home Décor', 'accessories' => 'Accessories'] as $slug => $label)
          <a href="{{ $qs(['cat' => $slug]) }}" class="chip" aria-pressed="{{ $filters['cat'] === $slug ? 'true' : 'false' }}">{{ $label }}</a>
        @endforeach
      </div>

      <div class="shop-tools">
        <label for="sort" class="sr-only-label">Sort by</label>
        <select id="sort" class="field" style="height:38px;width:auto;border-radius:999px;font-size:11.5px" onchange="location.href=this.value">
          @foreach (['featured' => 'Featured', 'new' => 'Newest', 'low' => 'Price: low to high', 'high' => 'Price: high to low', 'rating' => 'Top rated'] as $val => $label)
            <option value="{{ $qs(['sort' => $val]) }}" @selected($filters['sort'] === $val)>{{ $label }}</option>
          @endforeach
        </select>
        <p class="shop-count" aria-live="polite">{{ $products->count() }} {{ $products->count() === 1 ? 'piece' : 'pieces' }}</p>
      </div>
    </div>

    <div class="shop-layout">
      <aside class="shop-aside" aria-label="Refine">
        <div class="aside-block">
          <p class="aside-title">Price</p>
          <ul class="price-list">
            @foreach (['all' => 'Any price', 'under400' => 'Under ₹400', '400to600' => '₹400 – ₹600', 'over600' => 'Over ₹600'] as $val => $label)
              <li><a href="{{ $qs(['price' => $val]) }}" class="price-opt" aria-pressed="{{ $filters['price'] === $val ? 'true' : 'false' }}">{{ $label }}</a></li>
            @endforeach
          </ul>
        </div>

        <div class="aside-block">
          <p class="aside-title">Made by</p>
          <ul class="maker-list">
            @foreach ($makers as $maker)
              <li>
                <a href="{{ $qs(['maker' => $filters['maker'] === $maker->slug ? 'all' : $maker->slug]) }}" class="maker-opt" aria-pressed="{{ $filters['maker'] === $maker->slug ? 'true' : 'false' }}">
                  <span class="maker-dot" aria-hidden="true">{{ $maker->initials }}</span>
                  <span><span class="maker-name">{{ $maker->name }}</span><span class="maker-city">{{ $maker->city }}</span></span>
                </a>
              </li>
            @endforeach
          </ul>
        </div>

        <div class="aside-block">
          <p class="aside-title">Good to know</p>
          <ul class="aside-notes">
            <li><svg aria-hidden="true"><use href="#i-truck"/></svg>Free delivery over ₹999</li>
            <li><svg aria-hidden="true"><use href="#i-return"/></svg>30-day returns</li>
            <li><svg aria-hidden="true"><use href="#i-leaf"/></svg>Made to order in 5–7 days</li>
          </ul>
        </div>

        @if ($filters['cat'] !== 'all' || $filters['price'] !== 'all' || $filters['maker'] !== 'all')
          <a href="{{ route('shop') }}" class="btn btn-soft btn-sm btn-block">Clear all filters</a>
        @endif
      </aside>

      <div>
        @if ($products->isEmpty())
          <div class="empty-state">
            <svg aria-hidden="true"><use href="#i-search"/></svg>
            <p class="empty-title">Nothing matches those filters</p>
            <p class="empty-body">Try widening the price range, or clearing the maker filter.</p>
            <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Clear all filters</a>
          </div>
        @else
          <div class="grid-3" aria-live="polite">
            @foreach ($products as $product)
              @include('partials.product-card', ['product' => $product])
            @endforeach
          </div>
        @endif
      </div>
    </div>

    <section class="shop-footnote">
      <div>
        <p class="eyebrow">Made in small batches</p>
        <h2 class="h-section" style="margin-top:8px">Why the runs are short</h2>
        <p style="margin-top:10px;max-width:56ch;font-size:12.5px;line-height:1.8;color:var(--muted)">Most pieces are cast, poured or woven in batches of twelve to thirty. When a batch sells out we make it again, but the petals, dyes and wax lots shift slightly each time. That is the point.</p>
      </div>
      <a href="{{ route('story') }}#process" class="btn btn-ghost">How it is made <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </section>
  </div>
@endsection
