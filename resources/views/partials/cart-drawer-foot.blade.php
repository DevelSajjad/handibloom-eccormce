@if (empty($cartLines))
  <p class="drawer-note">Free delivery over ৳999.</p>
@else
  @php
    $prog = $cartFreePct;
    $toFree = $cartToFree;
    $sub = $cartSubtotal;
    $ship = $cartShipping;
  @endphp
  <div>
    <div class="dl-progress-top">
      <span>{{ $toFree > 0 ? 'Add '.money($toFree).' for free delivery' : 'Free delivery unlocked' }}</span>
      <span>{{ $prog }}%</span>
    </div>
    <div class="dl-progress-track">
      <span class="dl-progress-fill" style="background:{{ $toFree > 0 ? 'var(--clay)' : 'var(--sage)' }};width:{{ $prog }}%"></span>
    </div>
  </div>
  <dl class="dl-sum">
    <div><dt>Subtotal</dt><dd>{{ money($sub) }}</dd></div>
    <div><dt>Delivery</dt><dd>{{ $ship ? money($ship) : 'Free' }}</dd></div>
    <div class="is-total"><dt>Total</dt><dd>{{ money($sub + $ship) }}</dd></div>
  </dl>
  <a href="{{ route('checkout') }}" class="btn btn-ink btn-block">Checkout</a>
  <a href="{{ route('cart') }}" class="btn btn-soft btn-block btn-sm">View full cart</a>
@endif
