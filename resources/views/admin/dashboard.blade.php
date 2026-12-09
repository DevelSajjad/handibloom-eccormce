@extends('admin.layouts.app')

@section('title', page_title('Atelier Overview', 'Console'))

@php
  $greeting = now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening');

  $deltaMarkup = function (?float $value) {
      if ($value === null) {
          return '';
      }
      $up = $value >= 0;
      $arrow = $up ? 'M7 17 17 7M9 7h8v8' : 'M7 7l10 10M17 7v10H7';
      return '<span class="delta '.($up ? 'up' : 'down').'">'
          .'<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="'.$arrow.'"/></svg>'
          .number_format(abs($value), 1).'%</span>';
  };
@endphp

@push('styles')
  <script>
    /* data has to exist before admin.js runs, so it lands in the head */
    window.__CHART__ = @json($chart);
    window.__DONUT__ = @json($categories);
    window.__SPARK__ = @json($sparkline);
  </script>
@endpush

@section('content')
  @include('admin.partials.topbar', [
    'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Console',
    'title' => 'Atelier',
    'accent' => 'Overview',
    'primary' => '<a href="'.route('admin.products').'" class="btn btn-primary"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">New product</span></a>',
  ])

  <div class="page-head" data-reveal>
    <div>
      <h2 class="greeting">{{ $greeting }}, <em>{{ $firstName }}</em>.</h2>
      <p>Here's how your atelier is blooming today — {{ now()->format('F j, Y') }}.</p>
    </div>
    <div class="seg" id="periodSeg" role="tablist" aria-label="Revenue period">
      <button class="is-active" data-period="7D" role="tab">7 days</button>
      <button data-period="30D" role="tab">30 days</button>
      <button data-period="90D" role="tab">90 days</button>
    </div>
  </div>

  {{-- KPI GRID --}}
  <section class="kpi-grid" aria-label="Key metrics">
    <article class="card hero" data-reveal>
      <div class="hero-top">
        <div>
          <div class="kicker">Total revenue · last 7 days</div>
          <div class="hero-value"><span class="cur">৳</span><span data-count="{{ $stats['revenue'] }}">{{ number_format($stats['revenue']) }}</span></div>
          <div class="hero-sub">
            @if ($stats['revenue_delta'] !== null)
              <b>{{ $stats['revenue_delta'] >= 0 ? '+' : '' }}{{ number_format($stats['revenue_delta'], 1) }}%</b> vs previous 7 days ·
            @endif
            {{ number_format($stats['orders']) }} {{ \Illuminate\Support\Str::plural('order', $stats['orders']) }} placed
          </div>
        </div>
        <span class="chip">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
          Live
        </span>
      </div>

      <div class="hero-spark" id="heroSpark" aria-hidden="true"></div>

      <div class="hero-foot">
        <div class="mini"><span>Avg. order</span><b>{{ money($stats['aov']) }}</b></div>
        <div class="sep"></div>
        <div class="mini"><span>Today</span><b>{{ money($today['revenue']) }}</b></div>
        <div class="sep"></div>
        <div class="mini"><span>Repeat buyers</span><b>{{ $stats['repeat'] }}</b></div>
        <a href="{{ route('admin.orders') }}" class="link">All orders
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-sage">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
        </span>
        {!! $deltaMarkup($stats['orders_delta']) !!}
      </div>
      <div class="stat-num" data-count="{{ $stats['orders'] }}">{{ number_format($stats['orders']) }}</div>
      <div class="stat-label">Orders this week</div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-clay">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
        {!! $deltaMarkup($stats['customers_delta']) !!}
      </div>
      <div class="stat-num" data-count="{{ $stats['customers'] }}">{{ number_format($stats['customers']) }}</div>
      <div class="stat-label">New customers</div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-gold">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </span>
        {!! $deltaMarkup($stats['aov_delta']) !!}
      </div>
      <div class="stat-num">৳<span data-count="{{ $stats['aov'] }}">{{ number_format($stats['aov']) }}</span></div>
      <div class="stat-label">Average order value</div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-rose">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8v8a2 2 0 0 1-1 1.7l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.7l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>
        </span>
      </div>
      <div class="stat-num" data-count="{{ $stats['pieces'] }}">{{ number_format($stats['pieces']) }}</div>
      <div class="stat-label">Pieces shipped</div>
    </article>
  </section>

  {{-- CHARTS --}}
  <section class="section chart-grid">
    <article class="card card-pad" data-reveal>
      <div class="card-head">
        <div>
          <h2>Revenue &amp; orders</h2>
          <p>Performance across the selected period</p>
        </div>
        <div class="legend">
          <span class="swatch"><i class="a"></i>Revenue</span>
          <span class="swatch"><i class="b"></i>Orders</span>
        </div>
      </div>
      <div class="chart-wrap" id="mainChart">
        <svg id="chartSvg" viewBox="0 0 680 250" preserveAspectRatio="none" role="img" aria-label="Revenue and orders chart"></svg>
        <div class="chart-tip" id="chartTip"></div>
      </div>
      <div class="chart-x" id="chartX"></div>
    </article>

    <article class="card card-pad donut-card" data-reveal>
      <div class="card-head">
        <div>
          <h2>Sales by category</h2>
          <p>Where the bloom comes from</p>
        </div>
      </div>
      @if (count($categories))
        <div class="donut-wrap">
          <svg id="donutSvg" viewBox="0 0 190 190" role="img" aria-label="Sales by category"></svg>
          <div class="donut-center">
            <b>{{ money($categoryTotal) }}</b>
            <span>Last 7 days</span>
          </div>
        </div>
        <div class="donut-legend" id="donutLegend"></div>
      @else
        <p class="dash-empty">No sales in this period yet.</p>
      @endif
    </article>
  </section>

  {{-- ACTIVITY + PRODUCTS --}}
  <section class="section split-grid">
    <article class="card card-pad" data-reveal>
      <div class="card-head">
        <div>
          <h2>Live activity</h2>
          <p>What's happening right now</p>
        </div>
        <span class="hint"><span class="dot" style="position:static;box-shadow:none;width:6px;height:6px"></span>Live</span>
      </div>
      @if (count($activity))
        <ul class="feed">
          @foreach ($activity as $a)
            <li>
              <span class="fi {{ $a['tone'] }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  @switch($a['icon'])
                    @case('cart') <circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.4 12.4a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.6L21.5 7H6"/> @break
                    @case('star') <path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/> @break
                    @case('user') <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/> @break
                  @endswitch
                </svg>
              </span>
              <div class="fc">
                <p>{!! $a['text'] !!}</p>
                <span>{{ $a['time'] }}</span>
              </div>
            </li>
          @endforeach
        </ul>
      @else
        <p class="dash-empty">Nothing has happened yet.</p>
      @endif
    </article>

    <article class="card card-pad" data-reveal>
      <div class="card-head">
        <div>
          <h2>Top sellers</h2>
          <p>Best-selling pieces this week</p>
        </div>
        <a href="{{ route('admin.products') }}" class="hint">All products →</a>
      </div>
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
    </article>
  </section>

  {{-- ORDERS --}}
  <section class="card table-card" data-reveal>
    <div class="card-pad" style="padding-bottom: 0">
      <div class="card-head">
        <div>
          <h2>Recent orders</h2>
          <p>Latest activity from your storefront</p>
        </div>
        <a href="{{ route('admin.orders') }}" class="hint">View all orders →</a>
      </div>
    </div>
    <div class="table-scroll">
      @if (count($recentOrders))
        <table>
          <thead>
            <tr>
              <th>Order</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Total</th>
              <th>Status</th>
              <th>Placed</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recentOrders as $o)
              <tr>
                <td class="oid">
                  <span class="oid-num">#{{ $o['number'] }}</span>
                  <button type="button" class="copy-btn js-copy" data-copy="{{ $o['number'] }}" title="Copy order number" aria-label="Copy order number {{ $o['number'] }}">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
                  </button>
                </td>
                <td>
                  <div class="cust">
                    <span class="ca">{{ $o['initials'] }}</span>
                    <div>
                      <b>{{ $o['name'] }}</b>
                      <span>{{ $o['items'] }} {{ \Illuminate\Support\Str::plural('item', $o['items']) }}</span>
                    </div>
                  </div>
                </td>
                <td>{{ $o['items'] }}</td>
                <td class="tamount">{{ money($o['total']) }}</td>
                <td><span class="pill {{ $o['class'] }}">{{ $o['status'] }}</span></td>
                <td class="tdate">{{ $o['placed'] }}</td>
                <td>
                  <a href="{{ route('admin.orders') }}" class="row-act" aria-label="Open order {{ $o['number'] }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @else
        <p class="dash-empty" style="padding: 0 24px 24px">No orders yet.</p>
      @endif
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    /* copy-to-clipboard for order numbers */
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.js-copy');
      if (!btn) return;
      e.stopPropagation();
      var text = btn.getAttribute('data-copy');
      if (!text) return;

      // feedback first — a stalled clipboard promise must not leave the click dead
      btn.classList.add('is-copied');
      setTimeout(function () { btn.classList.remove('is-copied'); }, 1400);
      if (window.hbToast) window.hbToast('Copied ' + text);

      var ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.top = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      var ok = false;
      try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
      document.body.removeChild(ta);

      if (!ok && navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).catch(function () {});
      }
    });
  </script>
@endpush
