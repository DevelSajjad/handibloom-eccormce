@if (empty($cartLines))
  <p style="text-align:center;font-size:11px;color:var(--muted)">Free delivery over ৳999.</p>
@else
  @php
    $prog = $cartFreePct;
    $toFree = $cartToFree;
    $sub = $cartSubtotal;
    $ship = $cartShipping;
  @endphp
  <div>
    <div style="display:flex;align-items:center;justify-content:space-between;font-size:11px;color:var(--muted)">
      <span>{{ $toFree > 0 ? 'Add '.money($toFree).' for free delivery' : 'Free delivery unlocked' }}</span>
      <span>{{ $prog }}%</span>
    </div>
    <div style="margin-top:6px;height:4px;overflow:hidden;border-radius:999px;background:#EFE7DC">
      <span style="display:block;height:100%;border-radius:999px;background:{{ $toFree > 0 ? 'var(--clay)' : 'var(--sage)' }};width:{{ $prog }}%"></span>
    </div>
  </div>
  <dl style="margin-top:14px;display:flex;flex-direction:column;gap:6px;font-size:12px">
    <div style="display:flex;justify-content:space-between;color:var(--muted)"><dt>Subtotal</dt><dd>{{ money($sub) }}</dd></div>
    <div style="display:flex;justify-content:space-between;color:var(--muted)"><dt>Delivery</dt><dd>{{ $ship ? money($ship) : 'Free' }}</dd></div>
    <div style="display:flex;justify-content:space-between;padding-top:6px;font-size:14px;font-weight:500"><dt>Total</dt><dd>{{ money($sub + $ship) }}</dd></div>
  </dl>
  <a href="{{ route('checkout') }}" class="btn btn-ink btn-block" style="margin-top:14px">Checkout</a>
  <a href="{{ route('cart') }}" class="btn btn-soft btn-block btn-sm" style="margin-top:8px">View full cart</a>
@endif
