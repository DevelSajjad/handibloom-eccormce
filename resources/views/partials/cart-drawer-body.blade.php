@if (empty($cartLines))
  <div style="display:grid;place-items:center;height:100%;padding:40px 0;text-align:center">
    <div style="max-width:240px">
      <span style="margin:0 auto;display:grid;place-items:center;height:56px;width:56px;border-radius:999px;border:1px solid var(--line);background:#fff">
        <svg style="height:22px;width:22px;color:var(--muted)" aria-hidden="true"><use href="#i-cart"/></svg></span>
      <p style="margin-top:16px;font-size:15px;font-weight:500">Nothing here yet</p>
      <p style="margin-top:4px;font-size:12px;line-height:1.7;color:var(--muted)">Pick a piece and it will wait here for you.</p>
      <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm" style="margin-top:18px">Browse the shop</a>
    </div>
  </div>
@else
  @foreach ($cartLines as $line)
    @php $product = $line['product']; $item = $line['item']; @endphp
    <div style="display:flex;gap:12px;border-bottom:1px solid rgba(237,230,220,.8);padding:14px 0">
      <span style="display:grid;place-items:center;height:76px;width:60px;flex-shrink:0;overflow:hidden;border-radius:10px;border:1px solid var(--line);background:{{ $product->tint }}">
        <svg style="height:100%;width:100%" aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $product->art }}"/></svg>
      </span>
      <div style="min-width:0;flex:1">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
          <div style="min-width:0">
            <p style="font-size:12px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $product->name }}</p>
            <p style="margin-top:2px;font-size:10.5px;color:var(--muted)">{{ $item['variant'] }}</p>
            @if ($item['gift'])
              <p style="font-size:10px;color:var(--sagedeep);margin-top:2px">Gift wrap included</p>
            @endif
          </div>
          <button type="button" class="js-line-remove" data-key="{{ $line['key'] }}" style="display:grid;place-items:center;height:28px;width:28px;flex-shrink:0;border-radius:999px;color:var(--muted);transition:color .2s" aria-label="Remove {{ $product->name }}">
            <svg style="height:13px;width:13px" aria-hidden="true"><use href="#i-close"/></svg>
          </button>
        </div>
        <div style="margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px">
          <div class="qty" style="height:32px">
            <button type="button" class="js-line-dec" data-key="{{ $line['key'] }}" style="height:32px;width:32px" aria-label="Decrease quantity"><svg style="height:12px;width:12px" aria-hidden="true"><use href="#i-minus"/></svg></button>
            <output style="font-size:11.5px">{{ $item['qty'] }}</output>
            <button type="button" class="js-line-inc" data-key="{{ $line['key'] }}" style="height:32px;width:32px" aria-label="Increase quantity"><svg style="height:12px;width:12px" aria-hidden="true"><use href="#i-plus"/></svg></button>
          </div>
          <span style="font-size:12px;font-weight:500">{{ money($line['line_total']) }}</span>
        </div>
      </div>
    </div>
  @endforeach
@endif
