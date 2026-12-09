@extends('layouts.app')

@section('title', page_title('Order placed'))
@section('description', page_description('Thank you. Your {site} order is confirmed and being packed by hand.'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/order-confirm.css') }}" />
@endpush

@section('content')
  <div class="wrap wrap-narrow confirm-page">
    @if (! $order)
      <div class="empty-state" style="margin-top:40px">
        <svg aria-hidden="true"><use href="#i-box"/></svg>
        <p class="empty-title">That order could not be found</p>
        <p class="empty-body">The link may be incomplete. Browse the shop, or place an order to see a confirmation here.</p>
        <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Back to the shop</a>
      </div>
    @else
      @php
        $payLabel = ['upi' => 'UPI', 'card' => 'Card', 'netbanking' => 'Net banking', 'cod' => 'Cash on delivery', 'none' => 'Cash on delivery'][$order->payment_method] ?? 'Cash on delivery';
        $firstName = explode(' ', trim($order->name))[0] ?: 'friend';
        $pieceCount = (int) $order->items->sum('qty');
      @endphp

      {{-- ============ HERO ============ --}}
      <section class="cf-hero">
        <span class="cf-burst" aria-hidden="true">
          @for ($i = 0; $i < 10; $i++)
            <i style="--a:{{ $i * 36 }}deg; --d:{{ 0.08 + ($i % 4) * 0.05 }}s"></i>
          @endfor
        </span>

        <div class="cf-mark" aria-hidden="true">
          <svg viewBox="0 0 52 52" class="cf-tick">
            <circle class="cf-tick-ring" cx="26" cy="26" r="23" />
            <path class="cf-tick-path" d="M15 27.5 23 35l14-16" />
          </svg>
        </div>

        <p class="cf-eyebrow">Order confirmed</p>
        <h1 class="cf-title">Thank you, <em>{{ $firstName }}</em>.</h1>
        <p class="cf-lede">
          {{ $pieceCount }} {{ \Illuminate\Support\Str::plural('piece', $pieceCount) }} reserved from the studio.
          Everything is finished by hand, so we'll call you the day it ships — usually within five working days.
        </p>

        <div class="cf-chips">
          <span class="cf-chip">
            <svg aria-hidden="true"><use href="#i-box"/></svg>
            {{ $order->order_number }}
            <button type="button" class="cf-copy js-copy" data-copy="{{ $order->order_number }}" aria-label="Copy order number" title="Copy order number">
              <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg>
            </button>
          </span>
          <span class="cf-chip">
            <svg aria-hidden="true"><use href="#i-truck"/></svg>
            {{ $payLabel }}
          </span>
        </div>

        <div class="cf-actions">
          <a href="{{ route('track', ['id' => $order->order_number]) }}" class="btn btn-ink">
            Track this order <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg>
          </a>
          <a href="{{ route('shop') }}" class="btn btn-soft">Keep browsing</a>
        </div>
      </section>

      {{-- ============ WHAT HAPPENS NEXT ============ --}}
      <section class="cf-steps">
        <div class="cf-steps-head">
          <h2 class="h-section">What happens next</h2>
          <span class="cf-steps-note">You'll get a nudge at every stage.</span>
        </div>

        <ol class="cf-rail">
          @foreach ($steps as $i => $step)
            <li class="cf-step {{ $i === 0 ? 'is-current' : '' }}" style="--i:{{ $i }}">
              <span class="cf-step-dot">
                @if ($i === 0)
                  <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                @else
                  {{ $i + 1 }}
                @endif
              </span>
              <div class="cf-step-body">
                <p class="cf-step-title">{{ $step['title'] }}</p>
                <p class="cf-step-note">{{ $step['note'] }}</p>
              </div>
            </li>
          @endforeach
        </ol>
      </section>

      {{-- ============ RECEIPT ============ --}}
      <section class="cf-receipt">
        <div class="cf-receipt-head">
          <div>
            <p class="eyebrow">In this order</p>
            <p class="cf-receipt-count">{{ $pieceCount }} {{ \Illuminate\Support\Str::plural('piece', $pieceCount) }}</p>
          </div>
          <a href="{{ route('track', ['id' => $order->order_number]) }}" class="link-arrow">Track <svg style="height:13px;width:13px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>

        <div class="cf-items">
          @foreach ($order->items as $item)
            <div class="cf-item" style="--i:{{ $loop->index }}">
              <span class="cf-item-media" style="background:{{ $item->tint }}">
                <span class="cf-item-thumb">
                  @include('partials.line-thumb', ['product' => $item->product, 'variant' => $item->variant, 'art' => $item->art, 'tint' => $item->tint])
                </span>
                <span class="cf-item-qty">{{ $item->qty }}</span>
              </span>
              <div class="cf-item-body">
                <p class="cf-item-name">{{ $item->name }}</p>
                <p class="cf-item-variant">{{ $item->variant }}{{ $item->gift ? ' · gift wrap' : '' }}</p>
              </div>
              <p class="cf-item-price">{{ money($item->price * $item->qty + ($item->gift ? 60 * $item->qty : 0)) }}</p>
            </div>
          @endforeach
        </div>

        <div class="cf-totals">
          <div><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
          @if ($order->discount)
            <div class="is-discount"><span>Discount{{ $order->promo ? ' ('.$order->promo.')' : '' }}</span><span>−{{ money($order->discount) }}</span></div>
          @endif
          <div><span>Delivery</span><span>{!! $order->delivery ? money($order->delivery) : '<span class="is-free">Free</span>' !!}</span></div>
          <div class="is-total"><span>Total</span><span>{{ money($order->total) }}</span></div>
        </div>

        <div class="cf-address">
          <svg aria-hidden="true"><use href="#i-pin"/></svg>
          <div>
            <p class="cf-address-label">Delivering to</p>
            <p class="cf-address-text">{{ $order->address }}</p>
          </div>
        </div>
      </section>

      <div class="cf-help">
        <p>Something wrong with the address? Call the studio within two hours and we'll catch it before packing.</p>
        <a href="{{ route('contact') }}" class="link-arrow">Contact the studio <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>

      @if ($recs->count())
        <section class="cf-recs">
          <div class="cf-recs-head">
            <h2 class="h-section">Goes well with</h2>
            <a href="{{ route('shop') }}" class="link-arrow">Shop all <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
          </div>
          <div class="grid-4" style="margin-top:20px">
            @foreach ($recs as $rec)
              @include('partials.product-card', ['product' => $rec])
            @endforeach
          </div>
        </section>
      @endif
    @endif
  </div>
@endsection

@push('scripts')
  <script>
    $(function () {
      /* copy the order number */
      $(document).on('click', '.js-copy', function (e) {
        e.preventDefault();
        var text = this.getAttribute('data-copy');
        if (!text) return;
        var btn = this;
        btn.classList.add('is-copied');
        setTimeout(function () { btn.classList.remove('is-copied'); }, 1400);
        if (window.HBUI) window.HBUI.toast('Copied ' + text);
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
    });
  </script>
@endpush
