@extends('layouts.app')

@section('title', page_title('Your account'))
@section('description', page_description('Your {site} orders, saved addresses and details.'))

@section('content')
  @php
    $statusLabels = ['Order placed', 'Being made', 'Packed', 'On its way', 'Delivered'];
    $statusClasses = ['status-placed', 'status-packed', 'status-packed', 'status-shipped', 'status-delivered'];
  @endphp
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Account</span>
    </nav>

    <header class="page-head" style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px">
      <div>
        <p class="eyebrow">Signed in</p>
        <h1 class="h-display" style="margin-top:10px">Hello, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}</h1>
        <p class="page-lede">{{ auth()->user()->email }}. Orders placed with this email show up here.</p>
      </div>
      <div class="acct-head-actions">
        <a href="{{ route('account.profile') }}" class="btn btn-soft btn-sm">
          <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-user"/></svg>
          Profile
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-soft btn-sm">Sign out</button>
        </form>
      </div>
    </header>

    <div class="account-layout">
      <nav class="acct-nav" aria-label="Account sections" role="tablist">
        <button type="button" role="tab" aria-selected="true" data-panel="orders">Orders <span>{{ $orders->count() }}</span></button>
        <button type="button" role="tab" aria-selected="false" data-panel="wishlist">Wishlist <span>{{ $wishlistProducts->count() }}</span></button>
        <button type="button" role="tab" aria-selected="false" data-panel="addresses">Addresses</button>
      </nav>

      <div>
        <section class="acct-panel" role="tabpanel" data-for="orders">
          <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px">
            <h2>Your orders</h2>
            <a href="{{ route('track') }}" class="link-arrow">Track an order <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
          </div>
          <p class="page-lede">Orders placed with {{ auth()->user()->email }}. The status updates as the studio works.</p>

          @if ($orders->count())
            @foreach ($orders as $order)
              <div class="order-card">
                <div class="order-card-head">
                  <div>
                    <p class="order-id">{{ $order->order_number }}</p>
                    <p class="order-date">{{ $order->placed_at->format('j M Y') }} · {{ money($order->total) }}</p>
                  </div>
                  <span class="order-status {{ $order->customerStatusClass() }}">{{ $order->customerStatusLabel() }}</span>
                </div>
                <div class="order-lines">
                  @foreach ($order->items->take(3) as $item)
                    <span class="order-line-pill"><span class="dot" style="background:{{ $item->tint }}"><svg aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $item->art }}"/></svg></span>{{ $item->name }} ×{{ $item->qty }}</span>
                  @endforeach
                  @if ($order->items->count() > 3)
                    <span class="order-line-pill">+{{ $order->items->count() - 3 }} more</span>
                  @endif
                </div>
                <div style="margin-top:14px;display:flex;gap:8px;flex-wrap:wrap">
                  <a href="{{ route('track', ['id' => $order->order_number]) }}" class="btn btn-soft btn-sm">Track</a>
                  <a href="{{ route('returns') }}" class="btn btn-soft btn-sm">Return</a>
                </div>
              </div>
            @endforeach
          @else
            <div class="empty-state" style="margin-top:18px">
              <svg aria-hidden="true"><use href="#i-box"/></svg>
              <p class="empty-title">No orders yet</p>
              <p class="empty-body">Once you check out, your order and its tracking will appear here.</p>
              <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Start shopping</a>
            </div>
          @endif
        </section>

        <section class="acct-panel" role="tabpanel" data-for="wishlist" hidden>
          <h2>Saved pieces</h2>
          <p class="page-lede">Everything you have hearted, in one place.</p>
          <div style="margin-top:18px">
            @if ($wishlistProducts->count())
              @foreach ($wishlistProducts as $p)
                <div class="order-mini" style="align-items:center">
                  <span class="order-mini-thumb">
                    @include('partials.line-thumb', ['product' => $p])
                  </span>
                  <div style="min-width:0;flex:1">
                    <p class="order-mini-name"><a href="{{ route('product.show', $p) }}">{{ $p->name }}</a></p>
                    <p class="order-mini-variant">{{ money($p->price) }}</p>
                  </div>
                  <button type="button" class="btn btn-soft btn-sm" data-add="{{ $p->id }}">Add</button>
                </div>
              @endforeach
              <a href="{{ route('wishlist') }}" class="btn btn-ghost btn-sm" style="margin-top:16px">Open wishlist</a>
            @else
              <p style="font-size:12.5px;line-height:1.75;color:var(--muted)">Nothing saved yet. <a href="{{ route('shop') }}" style="color:var(--terra);text-decoration:underline;text-underline-offset:3px">Browse the shop</a> and tap a heart.</p>
            @endif
          </div>
        </section>

        <section class="acct-panel" role="tabpanel" data-for="addresses" hidden>
          <h2>Saved addresses</h2>
          <p class="page-lede">The last address you checked out with is shown here.</p>
          <div style="margin-top:18px">
            @php $last = $orders->first(); @endphp
            @if ($last)
              <div style="border:1px solid var(--line);border-radius:12px;padding:16px">
                <p style="font-size:12.5px;font-weight:500">{{ $last->name }}</p>
                <p style="margin-top:6px;font-size:12px;line-height:1.7;color:var(--muted)">{{ $last->address }}</p>
                <p style="margin-top:6px;font-size:11.5px;color:var(--muted)">{{ $last->phone }}</p>
                <p style="margin-top:10px;font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--sagedeep)">Default address</p>
              </div>
            @else
              <p style="font-size:12.5px;line-height:1.75;color:var(--muted)">No address saved yet. Check out once and we will remember it here.</p>
            @endif
          </div>
        </section>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  $('.acct-nav button').on('click', function () {
    var panel = $(this).data('panel');
    $('.acct-nav button').attr('aria-selected', 'false');
    $(this).attr('aria-selected', 'true');
    $('.acct-panel').prop('hidden', true);
    $('.acct-panel[data-for="' + panel + '"]').prop('hidden', false);
  });
</script>
@endpush
