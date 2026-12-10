@if (count($topProducts))
  <div class="products-list">
    @foreach ($topProducts as $p)
      <div class="prow">
        <div class="pthumb p{{ $p['rank'] }}">
          @if ($p['image'])
            <img src="{{ $p['image'] }}" alt="" />
          @else
            {{ $p['rank'] }}
          @endif
        </div>
        <div class="pbody">
          <div class="pn">{{ $p['name'] }}</div>
          <div class="pm">{{ $p['qty'] }} {{ \Illuminate\Support\Str::plural('piece', $p['qty']) }} sold</div>
          <div class="pbar"><i style="width: {{ $p['pct'] }}%"></i></div>
        </div>
        <div class="pval">
          <b>{{ money($p['revenue']) }}</b>
          <span>{{ $p['pct'] }}%</span>
        </div>
      </div>
    @endforeach
  </div>
@else
  <p class="dash-empty">No sales in this period yet.</p>
@endif
