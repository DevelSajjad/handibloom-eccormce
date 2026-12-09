<div class="drawer" id="drawer" data-open="false" aria-hidden="true">
  <div class="drawer-shade" data-drawer-close></div>
  <aside class="drawer-panel" role="dialog" aria-modal="true" aria-label="Shopping cart">
    <header class="drawer-head">
      <div class="drawer-head-left">
        <h2 class="drawer-title">Your cart</h2>
        <span class="js-cart-badge drawer-badge">{{ $cartCount }} {{ $cartCount === 1 ? 'piece' : 'pieces' }}</span>
      </div>
      <button type="button" class="btn btn-soft drawer-close" data-drawer-close aria-label="Close cart">
        <svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-close"/></svg>
      </button>
    </header>
    <div class="js-cart-body drawer-body">
      @include('partials.cart-drawer-body')
    </div>
    <footer class="js-cart-foot drawer-foot">
      @include('partials.cart-drawer-foot')
    </footer>
  </aside>
</div>
