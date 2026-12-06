{{--
  Product thumbnail for a cart/order line.
  Shows the exact photo for the chosen colourway, falling back to the
  product's SVG art symbol when no photo has been uploaded.

  $product  App\Models\Product|null
  $variant  string|null   colourway name
  $art      string|null   art symbol id (defaults to the product's)
  $tint     string|null   fallback background
--}}
@php
  $thumbUrl = $product ? $product->thumbnailFor($variant ?? null) : null;
  $thumbArt = $art ?? $product?->art ?? 'art-earrings';
@endphp
@if ($thumbUrl)
  <img src="{{ $thumbUrl }}" alt="{{ $product->name ?? '' }}" loading="lazy" />
@else
  <span class="line-thumb-art" style="background:{{ $tint ?? $product?->tint }}">
    <svg aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $thumbArt }}"/></svg>
  </span>
@endif
