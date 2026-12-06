@extends('layouts.app')

@section('title', 'Order placed — HandiBloom')
@section('description', 'Thank you. Your HandiBloom order is confirmed and being packed by hand.')

@section('content')
  <div class="wrap wrap-narrow" style="padding-top:24px">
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
        @endphp
        <div class="confirm-hero">
          <div class="confirm-mark"><svg aria-hidden="true"><use href="#i-check"/></svg></div>
          <h1 class="confirm-title">Thank you, {{ explode(' ', trim($order->name))[0] ?: 'friend' }}</h1>
          <p class="confirm-body">Your order is confirmed. Each piece is finished by hand, so we will call you the day it ships — usually within five working days.</p>

          <dl class="confirm-meta">
            <div><dt>Order number</dt><dd>{{ $order->order_number }}</dd></div>
            <div><dt>Total</dt><dd>{{ money($order->total) }}</dd></div>
            <div><dt>Delivering to</dt><dd>{{ $order->address }}</dd></div>
            <div><dt>Payment</dt><dd>{{ $payLabel }}</dd></div>
          </dl>

          <div class="confirm-actions">
            <a href="{{ route('track', ['id' => $order->order_number]) }}" class="btn btn-ink">Track this order</a>
            <a href="{{ route('shop') }}" class="btn btn-soft">Keep browsing</a>
          </div>
        </div>

      <div class="confirm-panel">
        <div>
          <h2 class="h-section">What happens next</h2>
          <div class="timeline">
            @foreach ($steps as $i => $step)
              <div class="tl-item {{ $i === 0 ? 'is-current' : '' }}">
                <div class="tl-rail"><span class="tl-dot">{{ $i + 1 }}</span></div>
                <div class="tl-body"><p class="tl-title">{{ $step['title'] }}</p><p class="tl-note">{{ $step['note'] }}</p></div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="confirm-side">
          <p class="eyebrow">In this order</p>
          <div style="margin-top:12px">
            @foreach ($order->items as $item)
              <div class="order-mini">
                <span class="order-mini-media" style="background:{{ $item->tint }}">
                  <span class="order-mini-thumb">
                    @include('partials.line-thumb', ['product' => $item->product, 'variant' => $item->variant, 'art' => $item->art, 'tint' => $item->tint])
                  </span>
                  <span class="order-mini-qty" aria-label="Quantity {{ $item->qty }}">{{ $item->qty }}</span>
                </span>
                <div style="min-width:0;flex:1">
                  <p class="order-mini-name">{{ $item->name }}</p>
                  <p class="order-mini-variant">{{ $item->variant }}</p>
                </div>
                <div class="order-mini-figures">
                  <p class="order-mini-price">{{ money($item->price * $item->qty + ($item->gift ? 60 * $item->qty : 0)) }}</p>
                  <p class="order-mini-breakdown">{{ $item->qty }} × {{ money($item->price) }}</p>
                </div>
              </div>
            @endforeach
          </div>
          <div class="confirm-lines">
            <div><span>Subtotal</span><span>{{ money($order->subtotal) }}</span></div>
            @if ($order->discount)
              <div><span>Discount{{ $order->promo ? ' ('.$order->promo.')' : '' }}</span><span>−{{ money($order->discount) }}</span></div>
            @endif
            <div><span>Delivery</span><span>{!! $order->delivery ? money($order->delivery) : '<span class="is-free">Free</span>' !!}</span></div>
            <div class="is-total"><span>Total</span><span>{{ money($order->total) }}</span></div>
          </div>
        </div>
      </div>

      <div class="confirm-help">
        <p style="font-size:13px;line-height:1.75;color:var(--muted)">Something wrong with the address? Call the studio within two hours and we will catch it before packing.</p>
        <a href="{{ route('contact') }}" class="link-arrow">Contact the studio <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>

      <section class="confirm-recs">
        <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:14px">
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
  </div>
@endsection
