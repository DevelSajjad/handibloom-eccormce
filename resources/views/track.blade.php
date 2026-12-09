@extends('layouts.app')

@section('title', page_title('Track an order'))
@section('description', page_description('Follow your {site} order from the studio table to your door.'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/order-track.css') }}" />
@endpush

@section('content')
  @php
    $lookup = request()->query('id') ? $orders->firstWhere('order_number', strtoupper(request()->query('id'))) : null;
    $selected = $lookup ?: ($orders->first() ?? null);

    $stageIcons = ['i-check', 'i-leaf', 'i-box', 'i-truck', 'i-heart'];
  @endphp

  <div class="wrap wrap-narrow track-page">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Track an order</span>
    </nav>

    <header class="track-intro">
      <p class="eyebrow">From our table to yours</p>
      <h1 class="h-display">Track an order</h1>
      <p class="track-lede">Enter the order number from your confirmation and watch it move through the studio.</p>
    </header>

    {{-- ============ LOOKUP ============ --}}
    <div class="track-lookup">
      <form class="track-form" method="GET" action="{{ route('track') }}">
        <label for="order-id" class="sr-only-label">Order number</label>
        <div class="track-input">
          <svg aria-hidden="true"><use href="#i-search"/></svg>
          <input id="order-id" name="id" placeholder="HB12345678" autocomplete="off" spellcheck="false"
                 value="{{ request()->query('id') }}" maxlength="20" />
        </div>
        <button type="submit" class="btn btn-ink">Find my order</button>
      </form>

      @if (request()->query('id') && ! $lookup)
        <p class="field-error" style="margin-top:12px">
          We can't find {{ strtoupper(request()->query('id')) }}. Check the number, or place an order to see one here.
        </p>
      @endif

      @if ($orders->count())
        <div class="track-recent-wrap">
          <p class="track-recent-label">Recently placed</p>
          <div class="track-recent">
            @foreach ($orders->take(4) as $o)
              <a href="{{ route('track', ['id' => $o->order_number]) }}"
                 class="{{ $selected && $selected->id === $o->id ? 'is-active' : '' }}">
                {{ $o->order_number }}
              </a>
            @endforeach
          </div>
        </div>
      @endif
    </div>

    @if (! $selected)
      <div class="track-empty">
        <span class="track-empty-mark">
          <svg aria-hidden="true"><use href="#i-box"/></svg>
        </span>
        <p class="empty-title">No orders yet</p>
        <p class="empty-body">Place an order through checkout and it will appear here, with a live timeline you can watch move.</p>
        <a href="{{ route('shop') }}" class="btn btn-ghost btn-sm">Start shopping</a>
      </div>
    @else
      @php
        $stage = $selected->stage();
        $statusClass = $selected->customerStatusClass();
        $statusLabel = $selected->customerStatusLabel();
        $cancelled = $selected->status === 'cancelled';
        $pct = $cancelled ? 0 : (int) round($stage / (count($steps) - 1) * 100);
        $eta = $selected->placed_at ? $selected->placed_at->copy()->addDays(9) : null;
      @endphp

      {{-- ============ RESULT ============ --}}
      <section class="tr-card {{ $cancelled ? 'is-cancelled' : '' }}" data-stage="{{ $stage }}">
        <div class="tr-head">
          <div class="tr-id">
            <span class="tr-id-eyebrow">Order</span>
            <span class="tr-id-number">{{ $selected->order_number }}</span>
            <span class="tr-id-date">Placed {{ $selected->placed_at?->format('j M Y') }}</span>
          </div>
          <span class="order-status {{ $statusClass }}">{{ $statusLabel }}</span>
        </div>

        {{-- progress rail --}}
        <div class="tr-progress" role="img" aria-label="Progress: {{ $statusLabel }}">
          <div class="tr-track"><span class="tr-fill" style="--pct: {{ $pct }}%"></span></div>

          <ol class="tr-steps">
            @foreach ($steps as $i => $step)
              @php
                $cls = $i < $stage ? 'is-done' : ($i === $stage ? 'is-current' : 'is-todo');
                if ($cancelled) { $cls = 'is-todo'; }
              @endphp
              <li class="tr-step {{ $cls }}" style="--i:{{ $i }}">
                <span class="tr-dot">
                  @if ($i < $stage || ($i === $stage && ! $cancelled))
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                  @else
                    <svg aria-hidden="true"><use href="#{{ $stageIcons[$i] ?? 'i-box' }}"/></svg>
                  @endif
                </span>
                <span class="tr-step-title">{{ $step['title'] }}</span>
              </li>
            @endforeach
          </ol>
        </div>

        {{-- the current stage, in words --}}
        <div class="tr-now">
          <span class="tr-now-pip" aria-hidden="true"></span>
          <div>
            <p class="tr-now-title">{{ $cancelled ? 'This order was cancelled' : $steps[$stage]['title'] }}</p>
            <p class="tr-now-note">{{ $cancelled ? 'Nothing further will happen. Get in touch if this was a mistake.' : $steps[$stage]['note'] }}</p>
          </div>
          @if ($eta && ! $cancelled && $stage < 4)
            <span class="tr-eta">Est. {{ $eta->format('j M') }}</span>
          @endif
        </div>

        {{-- facts --}}
        <dl class="tr-facts">
          <div>
            <dt>Total</dt>
            <dd>{{ money($selected->total) }}</dd>
          </div>
          <div>
            <dt>{{ \Illuminate\Support\Str::plural('Piece', (int) $selected->items->sum('qty')) }}</dt>
            <dd>{{ (int) $selected->items->sum('qty') }}</dd>
          </div>
          <div class="tr-facts-wide">
            <dt>Delivering to</dt>
            <dd>{{ $selected->address }}</dd>
          </div>
        </dl>

        {{-- the pieces --}}
        <div class="tr-items">
          @foreach ($selected->items as $item)
            <div class="tr-item" style="--i:{{ $loop->index }}">
              <span class="tr-item-thumb" style="background:{{ $item->tint }}">
                @include('partials.line-thumb', ['product' => $item->product, 'variant' => $item->variant, 'art' => $item->art, 'tint' => $item->tint])
              </span>
              <div class="tr-item-body">
                <p class="tr-item-name">{{ $item->name }}</p>
                <p class="tr-item-variant">{{ $item->variant }}</p>
              </div>
              <span class="tr-item-qty">×{{ $item->qty }}</span>
            </div>
          @endforeach
        </div>

        <div class="tr-actions">
          <a href="{{ route('contact') }}" class="btn btn-soft btn-sm">Ask about this order</a>
          <a href="{{ route('returns') }}" class="btn btn-soft btn-sm">Start a return</a>
        </div>
      </section>

      {{-- journey detail --}}
      <section class="tr-journey">
        <h2 class="h-section">The journey</h2>
        <ol class="tr-log">
          @foreach ($steps as $i => $step)
            @php
              $state = $i < $stage ? 'is-done' : ($i === $stage ? 'is-current' : 'is-todo');
              if ($cancelled) { $state = 'is-todo'; }
            @endphp
            <li class="tr-log-item {{ $state }}" style="--i:{{ $i }}">
              <span class="tr-log-marker" aria-hidden="true"></span>
              <div class="tr-log-body">
                <p class="tr-log-title">{{ $step['title'] }}</p>
                <p class="tr-log-note">{{ $step['note'] }}</p>
                @if ($i === 0 && $selected->placed_at)
                  <span class="tr-log-time">{{ $selected->placed_at->format('j M Y, H:i') }}</span>
                @elseif ($i === $stage && $selected->status_changed_at)
                  <span class="tr-log-time">{{ $selected->status_changed_at->format('j M Y, H:i') }}</span>
                @endif
              </div>
            </li>
          @endforeach
        </ol>
      </section>
    @endif
  </div>
@endsection

@push('scripts')
  <script>
    $(function () {
      /* let the progress bar fill after paint so the transition is visible */
      var fill = document.querySelector('.tr-fill');
      if (fill) {
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { fill.classList.add('is-live'); });
        });
      }
    });
  </script>
@endpush
