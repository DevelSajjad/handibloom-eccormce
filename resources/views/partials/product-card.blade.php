@props(['product'])
@php
  $on = wishlist()->has($product->id);
@endphp
<article class="product-card" data-id="{{ $product->id }}">
  <div class="pc-media" style="background:{{ $product->tint }}">
    <a href="{{ route('product.show', $product) }}" aria-label="View {{ $product->name }}">
      @if ($product->image)
        <img class="pc-photo" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy" />
      @else
        <svg aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $product->art }}"/></svg>
      @endif
    </a>
    @if ($product->tag === 'best')
      <span class="pc-badge">Bestseller</span>
    @elseif ($product->tag === 'new')
      <span class="pc-badge new">New in</span>
    @endif
    <button type="button" class="pc-heart {{ $on ? 'is-on' : '' }}" data-wish="{{ $product->id }}" aria-pressed="{{ $on ? 'true' : 'false' }}" aria-label="{{ $on ? 'Remove '.$product->name.' from wishlist' : 'Save '.$product->name.' to wishlist' }}">
      <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-heart"/></svg>
    </button>
  </div>
  <div style="padding:12px 4px 2px">
    <h3 class="pc-name"><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></h3>
    <div style="margin-top:8px;display:flex;align-items:flex-end;justify-content:space-between;gap:8px">
      <div>
        <p class="pc-price">{{ money($product->price) }} @if ($product->compare_price)<span class="pc-compare">{{ money($product->compare_price) }}</span>@endif</p>
        <p class="pc-meta">
          <span class="stars" aria-hidden="true">
            @foreach ($product->stars() as $filled)
              <svg class="{{ $filled ? '' : 'off' }}" viewBox="0 0 24 24"><use href="#i-star"/></svg>
            @endforeach
          </span>
          <span style="color:rgba(34,48,43,.7)">{{ number_format($product->rating, 1) }}</span>
          <span>({{ $product->reviews_count }})</span>
        </p>
      </div>
      <button type="button" class="pc-add" data-add="{{ $product->id }}" aria-label="Add {{ $product->name }} to cart">
        <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-cart"/></svg>
      </button>
    </div>
  </div>
</article>
