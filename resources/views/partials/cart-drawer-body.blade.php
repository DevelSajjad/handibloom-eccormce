@if (empty($cartLines))
  <div class="drawer-empty">
    <div style="max-width:250px">
      <span class="drawer-empty-ico">
        <svg aria-hidden="true"><use href="#i-cart"/></svg></span>
      <p class="drawer-empty-title">Nothing here yet</p>
      <p class="drawer-empty-note">Pick a piece and it will wait here for you.</p>
      <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Browse the shop</a>
    </div>
  </div>
@else
  @foreach ($cartLines as $line)
    @php $product = $line['product']; $item = $line['item']; @endphp
    <div class="dl">
      <span class="drawer-thumb">
        @include('partials.line-thumb', ['product' => $product, 'variant' => $item['variant']])
      </span>
      <div class="dl-main">
        <div class="dl-top">
          <div style="min-width:0">
            <p class="dl-name">{{ $product->name }}</p>
            <p class="dl-variant">{{ $item['variant'] }}</p>
            @if ($item['gift'])
              <p class="dl-gift">Gift wrap included</p>
            @endif
          </div>
          <button type="button" class="js-line-remove dl-remove" data-key="{{ $line['key'] }}" aria-label="Remove {{ $product->name }}">
            <svg aria-hidden="true"><use href="#i-close"/></svg>
          </button>
        </div>
        <div class="dl-bottom">
          <div class="qty qty-sm">
            <button type="button" class="js-line-dec" data-key="{{ $line['key'] }}" aria-label="Decrease quantity"><svg style="height:12px;width:12px" aria-hidden="true"><use href="#i-minus"/></svg></button>
            <output class="qty-value">{{ $item['qty'] }}</output>
            <button type="button" class="js-line-inc" data-key="{{ $line['key'] }}" aria-label="Increase quantity"><svg style="height:12px;width:12px" aria-hidden="true"><use href="#i-plus"/></svg></button>
          </div>
          <span class="dl-total">{{ money($line['line_total']) }}</span>
        </div>
      </div>
    </div>
  @endforeach
@endif
