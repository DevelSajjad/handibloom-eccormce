<div class="drawer" id="search-drawer" data-open="false" aria-hidden="true">
  <div class="drawer-shade" data-search-close></div>
  <aside class="drawer-panel" style="max-width:520px" role="dialog" aria-modal="true" aria-label="Search">
    <header style="display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px">
      <h2 style="font-size:16px;font-weight:500">Search</h2>
      <button type="button" class="btn btn-soft" style="height:40px;width:40px;padding:0;border-radius:999px" data-search-close aria-label="Close search">
        <svg style="height:16px;width:16px" aria-hidden="true"><use href="#i-close"/></svg>
      </button>
    </header>
    <div style="padding:0 20px">
      <div style="display:flex;align-items:center;gap:10px;border-bottom:1px solid var(--line-2);padding-bottom:10px">
        <svg style="height:18px;width:18px;color:var(--muted)" aria-hidden="true"><use href="#i-search"/></svg>
        <label for="hb-search" class="sr-only-label">Search products</label>
        <input id="hb-search" type="search" placeholder="Try “resin”, “candle”, “bangle”…" autocomplete="off" style="height:40px;width:100%;border:0;background:transparent;font-size:14px;outline:none" />
      </div>
      <p class="js-search-hint" style="margin-top:10px;font-size:11px;color:var(--muted)"></p>
    </div>
    <div class="js-search-results" style="flex:1;overflow-y:auto;padding:12px 20px 24px"></div>
  </aside>
</div>
