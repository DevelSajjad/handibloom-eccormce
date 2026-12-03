@extends('layouts.app')

@section('title', 'Track an order — HandiBloom')
@section('description', 'Follow your HandiBloom order from the studio table to your door.')

@section('content')
  @php
    $lookup = request()->query('id') ? $orders->firstWhere('order_number', strtoupper(request()->query('id'))) : null;
    $selected = $lookup ?: ($orders->first() ?? null);
  @endphp
  <div class="wrap wrap-narrow" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Track an order</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">From our table to yours</p>
      <h1 class="h-display" style="margin-top:10px">Track an order</h1>
      <p class="page-lede">Enter the order number from your confirmation email.</p>
    </header>

    <div class="track-lookup">
      <h2>Order number</h2>
      <form class="track-form" method="GET" action="{{ route('track') }}">
        <label for="order-id" class="sr-only-label">Order number</label>
        <input id="order-id" name="id" class="field" placeholder="HB12345678" autocomplete="off" spellcheck="false" value="{{ request()->query('id') }}" />
        <button type="submit" class="btn btn-ink" style="height:46px">Find my order</button>
      </form>
      @if (request()->query('id') && ! $lookup)
        <p class="field-error" style="margin-top:10px">We cannot find {{ strtoupper(request()->query('id')) }}. Check the number, or place an order to see one here.</p>
      @endif

      @if ($orders->count())
        <div class="track-or">
          <p class="eyebrow">Orders placed here</p>
          <div class="track-recent">
            @foreach ($orders->take(4) as $o)
              <a href="{{ route('track', ['id' => $o->order_number]) }}">{{ $o->order_number }}</a>
            @endforeach
          </div>
        </div>
      @endif
    </div>

    @if (! $selected)
      <div class="empty-state" style="margin-top:28px">
        <svg aria-hidden="true"><use href="#i-box"/></svg>
        <p class="empty-title">No orders yet</p>
        <p class="empty-body">Place an order through checkout and it will show up here, with a live timeline you can watch move.</p>
        <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Start shopping</a>
      </div>
    @else
      @php
        $stage = $selected->stage();
        $statusClass = $statusClasses[$stage];
        $statusLabel = $statusLabels[$stage];
      @endphp
      <div class="track-result">
        <div class="track-card">
          <div class="track-head">
            <div>
              <p class="eyebrow">Order</p>
              <p style="margin-top:4px;font-size:15px;font-weight:500">{{ $selected->order_number }}</p>
              <p style="margin-top:3px;font-size:11.5px;color:var(--muted)">Placed {{ $selected->placed_at->format('j F Y') }}</p>
            </div>
            <span class="order-status {{ $statusClass }}">{{ $statusLabel }}</span>
          </div>

          <div class="timeline" style="margin-top:22px">
            @foreach ($steps as $i => $step)
              @php $cls = $i < $stage ? 'is-done' : ($i === $stage ? 'is-current' : ''); @endphp
              <div class="tl-item {{ $cls }}">
                <div class="tl-rail"><span class="tl-dot">{!! $i < $stage ? '✓' : ($i + 1) !!}</span></div>
                <div class="tl-body"><p class="tl-title">{{ $step['title'] }}</p><p class="tl-note">{{ $step['note'] }}</p></div>
              </div>
            @endforeach
          </div>

          <div class="confirm-lines" style="border-top:1px solid var(--line);padding-top:14px;margin-top:8px">
            <div><span>Total</span><span style="color:var(--ink);font-weight:500">{{ money($selected->total) }}</span></div>
            <div><span>Delivering to</span><span style="text-align:end;max-width:60%">{{ $selected->address }}</span></div>
          </div>
        </div>

        <div style="margin-top:20px;display:flex;flex-wrap:wrap;gap:10px">
          <a href="{{ route('contact') }}" class="btn btn-soft btn-sm">Ask about this order</a>
          <a href="{{ route('returns') }}" class="btn btn-soft btn-sm">Start a return</a>
        </div>
      </div>
    @endif
  </div>
@endsection
