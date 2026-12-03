@extends('layouts.app')

@section('title', 'Your cart — HandiBloom')
@section('description', 'Review the handmade pieces in your cart before checkout.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Cart</span>
    </nav>

    <header class="page-head">
      <h1 class="h-display">Your cart</h1>
      <p class="page-lede">
        @if ($count)
          {{ $count }} {{ $count === 1 ? 'piece' : 'pieces' }}, packed by hand. Nothing is charged until you confirm at checkout.
        @else
          Nothing in the cart yet.
        @endif
      </p>
    </header>

    <div class="cart-layout">
      <div>
        @if (count($lines))
          <div class="cart-table-head">
            <span>Piece</span><span>Quantity</span><span>Total</span><span></span>
          </div>

          @foreach ($lines as $line)
            @php $product = $line['product']; $item = $line['item']; @endphp
            <div class="cart-row" data-key="{{ $line['key'] }}">
              <a href="{{ route('product.show', $product) }}" class="cart-thumb" style="background:{{ $product->tint }}" aria-label="View {{ $product->name }}">
                <svg aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $product->art }}"/></svg></a>
              <div>
                <p class="cart-name"><a href="{{ route('product.show', $product) }}">{{ $product->name }}</a></p>
                <p class="cart-variant">{{ $item['variant'] }}</p>
                @if ($item['gift'])<p class="cart-gift">Gift wrap &amp; note · +₹60</p>@endif
                <p class="cart-unit">{{ money($product->price) }} each</p>
              </div>
              <div class="cart-qty">
                <div class="qty" style="height:36px">
                  <button type="button" class="js-qty-dec" data-key="{{ $line['key'] }}" style="height:36px;width:36px" aria-label="Decrease quantity of {{ $product->name }}"><svg style="height:11px;width:11px" aria-hidden="true"><use href="#i-minus"/></svg></button>
                  <output style="font-size:12px">{{ $item['qty'] }}</output>
                  <button type="button" class="js-qty-inc" data-key="{{ $line['key'] }}" style="height:36px;width:36px" aria-label="Increase quantity of {{ $product->name }}"><svg style="height:11px;width:11px" aria-hidden="true"><use href="#i-plus"/></svg></button>
                </div>
              </div>
              <p class="cart-line-total">{{ money($line['line_total']) }}</p>
              <button type="button" class="cart-remove js-remove" data-key="{{ $line['key'] }}" aria-label="Remove {{ $product->name }}"><svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-trash"/></svg></button>
            </div>
          @endforeach

          <div style="margin-top:22px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px">
            <a href="{{ route('shop') }}" class="link-arrow"><svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow-left"/></svg> Continue shopping</a>
            <form method="POST" action="{{ route('cart.clear') }}">
              @csrf
              <button type="submit" style="font-size:11.5px;color:var(--muted);transition:color .2s" onclick="return confirm('Empty the cart?')">Empty the cart</button>
            </form>
          </div>
        @else
          <div class="empty-state">
            <svg aria-hidden="true"><use href="#i-cart"/></svg>
            <p class="empty-title">Your cart is empty</p>
            <p class="empty-body">Nothing waiting yet. The jewelry shelf is a good place to start.</p>
            <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Browse the shop</a>
          </div>
        @endif

        <div class="cart-notes">
          <div class="cart-note">
            <svg aria-hidden="true"><use href="#i-leaf"/></svg>
            <div>
              <p class="cart-note-title">Packaging is plastic-free</p>
              <p class="cart-note-body">Kraft boxes, recycled tissue, paper tape. Nothing to throw away later.</p>
            </div>
          </div>
          <div class="cart-note">
            <svg aria-hidden="true"><use href="#i-truck"/></svg>
            <div>
              <p class="cart-note-title">Made to order in 5–7 days</p>
              <p class="cart-note-body">Each piece is finished after you order. We email tracking the day it ships.</p>
            </div>
          </div>
          <div class="cart-note">
            <svg aria-hidden="true"><use href="#i-return"/></svg>
            <div>
              <p class="cart-note-title">30-day returns</p>
              <p class="cart-note-body">Unused pieces only. Earrings must be unopened for hygiene reasons.</p>
            </div>
          </div>
        </div>
      </div>

      <aside>
        <div class="summary">
          <p class="summary-title">Order summary</p>

          <div class="free-ship">
            <div class="free-ship-track"><span class="free-ship-fill {{ $toFree === 0 && $subtotal > 0 ? 'is-done' : '' }}" style="width:{{ $freePct }}%"></span></div>
            <p class="free-ship-note"><span>{{ $toFree > 0 ? 'Add '.money($toFree).' for free delivery' : 'Free delivery unlocked' }}</span><span>{{ $subtotal > 0 ? $freePct.'%' : '' }}</span></p>
          </div>

          <div class="summary-rows">
            <div><span>Subtotal</span><span>{{ money($subtotal) }}</span></div>
            <div><span>Delivery</span><span>{{ $shipping ? money($shipping) : 'Free' }}</span></div>
            <div><span>Gift wrap</span><span>{{ money($giftTotal) }}</span></div>
            <div class="is-total"><span>Total</span><span>{{ money($subtotal + $shipping) }}</span></div>
          </div>

          <a href="{{ route('checkout') }}" class="btn btn-ink btn-block" style="margin-top:16px @if (! $count);pointer-events:none;opacity:.5 @endif" @if (! $count) aria-disabled="true" @endif>
            Checkout
            <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a>

          <div class="summary-trust">
            <svg aria-hidden="true"><use href="#i-lock"/></svg>
            Secure checkout · UPI, cards, net banking or cash on delivery
          </div>
        </div>

        <div class="summary-hint">
          <p class="asym-title">Buying as a gift?</p>
          <p style="margin-top:5px;font-size:11.5px;line-height:1.7;color:var(--muted)">Add gift wrap on the product page and we include a hand-written note. No price is printed on the slip.</p>
        </div>
      </aside>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  $(function () {
    $(document).on('click', '.js-qty-inc, .js-qty-dec', function () {
      var key = $(this).data('key');
      var inc = $(this).hasClass('js-qty-inc');
      var qty = Number($(this).closest('.qty').find('output').text()) + (inc ? 1 : -1);
      if (qty < 1) qty = 1;
      $.ajax({
        url: window.HB.urls.cartQty, method: 'PATCH', data: { key: key, qty: qty },
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' }
      }).done(function () { location.reload(); });
    });
    $(document).on('click', '.js-remove', function () {
      var key = $(this).data('key');
      $.ajax({
        url: window.HB.urls.cartRemove, method: 'DELETE', data: { key: key },
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' }
      }).done(function () { location.reload(); });
    });
  });
</script>
@endpush
