@extends('layouts.app')

@section('title', 'Collections — HandiBloom')
@section('description', 'Curated collections of handmade pieces: the garden table, warm light, quiet walls and small gifts.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Collections</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Made to be given</p>
      <h1 class="h-display" style="margin-top:10px">Collections</h1>
      <p class="page-lede">Four ways into the shop. Each collection groups pieces that were made to sit together — the same palette, the same material, the same quiet.</p>
    </header>

    <div class="collection-grid">
      @foreach ($collections as $c)
        <a class="collection-card" href="{{ route('shop') }}" style="background:{{ $c['bg'] }}">
          <span class="collection-art" aria-hidden="true"><svg viewBox="0 0 200 200"><use href="#{{ $c['art'] }}"/></svg></span>
          <span class="collection-body">
            <span class="collection-count">{{ $c['count'] }} pieces</span>
            <h2>{{ $c['title'] }}</h2>
            <p>{{ $c['note'] }}</p>
            <span class="collection-link">Shop the collection <svg aria-hidden="true"><use href="#i-arrow"/></svg></span>
          </span>
        </a>
      @endforeach
    </div>

    <section style="margin-top:56px;border-top:1px solid var(--line);padding-top:32px">
      <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:14px">
        <div>
          <p class="eyebrow">Not sure where to start?</p>
          <h2 class="h-section" style="margin-top:8px">Everything, in one grid</h2>
        </div>
        <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Open the full shop <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div class="grid-4" style="margin-top:22px">
        @foreach ($all as $product)
          @include('partials.product-card', ['product' => $product])
        @endforeach
      </div>
    </section>
  </div>
@endsection
