@extends('admin.layouts.app')

@section('title', 'Atelier Overview — HandiBloom Admin')

@php
  $orders = [
    ['id' => 'HB20491827', 'name' => 'Amara Okafor', 'initials' => 'AO', 'tint' => 'sage', 'items' => 3, 'total' => 1840, 'status' => 'Packed', 'cash' => 'packed', 'date' => 'Today, 10:24'],
    ['id' => 'HB20491702', 'name' => 'Rhea Menon', 'initials' => 'RM', 'tint' => 'clay', 'items' => 1, 'total' => 620, 'status' => 'Shipped', 'cash' => 'shipped', 'date' => 'Today, 09:12'],
    ['id' => 'HB20491588', 'name' => 'Julian Beck', 'initials' => 'JB', 'tint' => 'gold', 'items' => 2, 'total' => 1290, 'status' => 'Paid', 'cash' => 'paid', 'date' => 'Yesterday'],
    ['id' => 'HB20491410', 'name' => 'Noor Haddad', 'initials' => 'NH', 'tint' => 'terra', 'items' => 4, 'total' => 2460, 'status' => 'Delivered', 'cash' => 'delivered', 'date' => 'Yesterday'],
    ['id' => 'HB20491377', 'name' => 'Elif Demir', 'initials' => 'ED', 'tint' => 'rose', 'items' => 1, 'total' => 480, 'status' => 'Pending', 'cash' => 'pending', 'date' => 'May 28'],
  ];

  $products = [
    ['icon' => '🕯️', 'cls' => 'p1', 'name' => 'Lavender Dream Candle', 'meta' => 'Candles · 312 sold', 'pct' => 86, 'value' => '৳96,720', 'up' => '+18%'],
    ['icon' => '🏺', 'cls' => 'p2', 'name' => 'Terracotta Bud Vase', 'meta' => 'Home Décor · 248 sold', 'pct' => 68, 'value' => '৳74,400', 'up' => '+12%'],
    ['icon' => '🌸', 'cls' => 'p3', 'name' => 'Wildflower Earrings', 'meta' => 'Jewelry · 196 sold', 'pct' => 54, 'value' => '৳58,800', 'up' => '+9%'],
    ['icon' => '🧶', 'cls' => 'p4', 'name' => 'Woven Wall Hanging', 'meta' => 'Home Décor · 143 sold', 'pct' => 41, 'value' => '৳42,900', 'up' => '+6%'],
  ];

  $activity = [
    ['tone' => 't-terra', 'icon' => 'cart', 'text' => '<b>Amara Okafor</b> placed an order for <b>3 items</b>', 'time' => '4 minutes ago'],
    ['tone' => 't-sage', 'icon' => 'box', 'text' => 'Order <b>#HB20491827</b> was marked <b>packed</b>', 'time' => '12 minutes ago'],
    ['tone' => 't-gold', 'icon' => 'star', 'text' => '<b>Rhea Menon</b> left a 5-star review on <b>Bud Vase</b>', 'time' => '38 minutes ago'],
    ['tone' => 't-terra', 'icon' => 'user', 'text' => '<b>Julian Beck</b> created a new account', 'time' => '1 hour ago'],
    ['tone' => 't-sage', 'icon' => 'box', 'text' => 'Restock received: <b>48 candles</b> added to inventory', 'time' => '2 hours ago'],
  ];

  $firstName = explode(' ', trim(auth()->user()?->name ?? 'there'))[0];
@endphp

@section('content')
  @include('admin.partials.topbar', [
    'kicker' => '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Console',
    'title' => 'Atelier',
    'accent' => 'Overview',
    'primary' => '<button class="btn btn-primary" id="addBtn"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg><span class="btn-text">New product</span></button>',
  ])

  <div class="page-head" data-reveal>
    <div>
      <h2 class="greeting">Good morning, <em>{{ $firstName }}</em>.</h2>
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
          <div class="kicker">Total revenue · this week</div>
          <div class="hero-value"><span class="cur">৳</span><span data-count="284560">2,84,560</span></div>
          <div class="hero-sub"><b>+18.2%</b> vs last week · 1,284 orders fulfilled</div>
        </div>
        <span class="chip">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>
          Trending
        </span>
      </div>

      <div class="hero-spark" id="heroSpark" aria-hidden="true"></div>

      <div class="hero-foot">
        <div class="mini"><span>Avg. order</span><b>৳2,340</b></div>
        <div class="sep"></div>
        <div class="mini"><span>Conversion</span><b>4.8%</b></div>
        <div class="sep"></div>
        <div class="mini"><span>Returning</span><b>62%</b></div>
        <a href="#" class="link">View report
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-sage">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18M16 10a4 4 0 0 1-8 0"/></svg>
        </span>
        <span class="delta up">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>12.4%
        </span>
      </div>
      <div class="stat-num" data-count="1284">1,284</div>
      <div class="stat-label">Orders this week</div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-clay">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </span>
        <span class="delta up">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>8.1%
        </span>
      </div>
      <div class="stat-num" data-count="492">492</div>
      <div class="stat-label">New customers</div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-gold">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </span>
        <span class="delta up">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>4.6%
        </span>
      </div>
      <div class="stat-num">৳<span data-count="2340">2,340</span></div>
      <div class="stat-label">Average order value</div>
    </article>

    <article class="card stat" data-reveal>
      <div class="stat-top">
        <span class="stat-ico t-rose">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 15 4-4 3 3 5-6"/></svg>
        </span>
        <span class="delta down">
          <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M7 7l10 10M17 7v10H7"/></svg>0.3%
        </span>
      </div>
      <div class="stat-num"><span data-count="4.8" data-decimals="1">4.8</span>%</div>
      <div class="stat-label">Store conversion</div>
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
      <div class="donut-wrap">
        <svg id="donutSvg" viewBox="0 0 190 190" role="img" aria-label="Sales by category"></svg>
        <div class="donut-center">
          <b>৳8.4L</b>
          <span>This month</span>
        </div>
      </div>
      <div class="donut-legend" id="donutLegend"></div>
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
        <span class="hint">
          <span class="dot" style="position:static;box-shadow:none;width:6px;height:6px"></span>Live
        </span>
      </div>
      <ul class="feed">
        @foreach ($activity as $a)
          <li>
            <span class="fi {{ $a['tone'] }}">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                @switch($a['icon'])
                  @case('cart') <circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h3l2.4 12.4a2 2 0 0 0 2 1.6h8.2a2 2 0 0 0 2-1.6L21.5 7H6"/> @break
                  @case('box') <path d="M21 8v8a2 2 0 0 1-1 1.7l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.7l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/> @break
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
    </article>

    <article class="card card-pad" data-reveal>
      <div class="card-head">
        <div>
          <h2>Top makers' picks</h2>
          <p>Best-selling pieces this week</p>
        </div>
        <a href="#" class="hint">All products →</a>
      </div>
      <div class="products-list">
        @foreach ($products as $p)
          <div class="prow">
            <div class="pthumb {{ $p['cls'] }}">{{ $p['icon'] }}</div>
            <div class="pbody">
              <div class="pn">{{ $p['name'] }}</div>
              <div class="pm">{{ $p['meta'] }}</div>
              <div class="pbar"><i style="width: {{ $p['pct'] }}%"></i></div>
            </div>
            <div class="pval">
              <b>{{ $p['value'] }}</b>
              <span>{{ $p['up'] }}</span>
            </div>
          </div>
        @endforeach
      </div>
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
        <a href="#" class="hint">View all orders →</a>
      </div>
    </div>
    <div class="table-scroll">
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
          @foreach ($orders as $o)
            <tr>
              <td class="oid">#{{ $o['id'] }}</td>
              <td>
                <div class="cust">
                  <span class="ca" style="background: var(--{{ $o['tint'] }})">{{ $o['initials'] }}</span>
                  <div>
                    <b>{{ $o['name'] }}</b>
                    <span>{{ $o['items'] }} {{ \Illuminate\Support\Str::plural('item', $o['items']) }}</span>
                  </div>
                </div>
              </td>
              <td>{{ $o['items'] }}</td>
              <td class="tamount">৳{{ number_format($o['total']) }}</td>
              <td><span class="pill {{ $o['cash'] }}">{{ $o['status'] }}</span></td>
              <td class="tdate">{{ $o['date'] }}</td>
              <td>
                <button class="row-act" aria-label="Open order">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
@endsection
