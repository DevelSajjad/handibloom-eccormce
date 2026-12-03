<div class="drawer" id="drawer" data-open="false" aria-hidden="true">
  <div class="drawer-shade" data-drawer-close></div>
  <aside class="drawer-panel" role="dialog" aria-modal="true" aria-label="Shopping cart">
    <header style="display:flex;align-items:center;justify-content:space-between;gap:16px;border-bottom:1px solid var(--line);padding:18px 20px">
      <div style="display:flex;align-items:center;gap:10px">
        <h2 style="font-size:16px;font-weight:500">Your cart</h2>
        <span class="js-cart-badge" style="border-radius:999px;background:var(--sand);padding:3px 9px;font-size:10px;color:rgba(34,48,43,.7)">{{ $cartCount }} {{ $cartCount === 1 ? 'piece' : 'pieces' }}</span>
      </div>
      <button type="button" class="btn btn-soft" style="height:40px;width:40px;padding:0;border-radius:999px" data-drawer-close aria-label="Close cart">
        <svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-close"/></svg>
      </button>
    </header>
    <div class="js-cart-body" style="flex:1;overflow-y:auto;padding:6px 20px 20px">
      @include('partials.cart-drawer-body')
    </div>
    <footer class="js-cart-foot" style="border-top:1px solid var(--line);padding:16px 20px max(16px, env(safe-area-inset-bottom))">
      @include('partials.cart-drawer-foot')
    </footer>
  </aside>
</div>
