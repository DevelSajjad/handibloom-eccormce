@extends('layouts.app')

@section('title', page_title('Checkout'))
@section('description', page_description('Complete your {site} order.'))

@section('content')
  <div class="wrap checkout-wrap">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
      <a href="{{ route('cart') }}">Cart</a><span aria-hidden="true">/</span>
      <span aria-current="page">Checkout</span>
    </nav>

    <header class="page-head">
      <h1 class="h-display">Checkout</h1>
      <ol class="checkout-steps" aria-label="Checkout progress">
        <li class="step is-done"><span class="step-num">1</span>Cart</li>
        <li class="step-line" aria-hidden="true"></li>
        <li class="step is-active" aria-current="step"><span class="step-num">2</span>Details</li>
        <li class="step-line" aria-hidden="true"></li>
        <li class="step"><span class="step-num">3</span>Done</li>
      </ol>
    </header>

    @if ($errors->any())
      <div class="form-alert" role="alert">
        <svg aria-hidden="true"><use href="#i-shield"/></svg>
        <span>{{ $errors->first() }}</span>
      </div>
    @endif

    <form id="checkout-form" action="{{ route('checkout.place') }}" method="POST" class="checkout-layout" novalidate>
      @csrf
      <div>
        <section class="form-section">
          <div class="form-section-title">
            <h2>Delivery details</h2>
            @guest
              <a href="{{ route('login') }}">Have an account?</a>
            @else
              <a href="{{ route('account') }}">Your account</a>
            @endguest
          </div>
          <div class="form-grid two">
            <div>
              <label for="name" class="field-label">Full name</label>
              <input id="name" name="name" class="field" autocomplete="name" placeholder="First and last name" value="{{ old('name', auth()->user()->name ?? '') }}" required />
              @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="phone" class="field-label">Phone</label>
              <div class="phone-field">
                <span class="phone-prefix" aria-hidden="true">BD</span>
                <input id="phone" name="phone" type="tel" inputmode="numeric" class="field" autocomplete="tel" placeholder="01712 345678" maxlength="11" value="{{ old('phone', auth()->user()->phone ?? '') }}" required aria-describedby="phone-hint" />
              </div>
              <p class="field-hint" id="phone-hint">Bangladeshi mobile — 11 digits, starting 013 to 019.</p>
              @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="span-2">
              <label for="address" class="field-label">Address</label>
              <textarea id="address" name="address" class="field" rows="3" autocomplete="street-address" placeholder="House, road, area, district" required>{{ old('address', auth()->user()?->addressLine() ?? '') }}</textarea>
              @error('address')<p class="field-error">{{ $message }}</p>@enderror
            </div>
          </div>
        </section>

        <section class="form-section">
          <div class="ship-head">
            <h2 class="form-section-h2">Delivery method</h2>
            @php
              $nearest = $methods->first(fn ($m) => $m->fee > 0 && $m->free_threshold && $subtotal < $m->free_threshold);
            @endphp
            @if ($nearest)
              <p class="ship-pitch">Add {{ money($nearest->free_threshold - $subtotal) }} more for free {{ strtolower($nearest->name) }}</p>
            @endif
          </div>
          <div class="ship-list" role="radiogroup" aria-label="Delivery method">
            @foreach ($methods as $i => $method)
              @php
                $fee = $method->feeFor($subtotal);
                $unlocked = $method->freeUnlockedAt($subtotal);
              @endphp
              <label class="ship-card {{ $i === 0 ? 'is-checked' : '' }}" data-ship="{{ $method->slug }}">
                <input type="radio" name="shipping" value="{{ $method->slug }}" {{ $i === 0 ? 'checked' : '' }} />

                <span class="ship-tile" aria-hidden="true">
                  <svg viewBox="0 0 24 24"><use href="#{{ $method->icon() }}"/></svg>
                </span>

                <span class="ship-main">
                  <span class="ship-name">
                    {{ $method->name }}
                    @if ($unlocked)<span class="ship-tag">Free unlocked</span>@endif
                  </span>
                  @if ($method->description)
                    <span class="ship-note">{{ $method->description }}</span>
                  @endif
                  @if ($method->free_threshold && $method->fee > 0 && ! $unlocked)
                    <span class="ship-hint">Free over {{ money($method->free_threshold) }}</span>
                  @endif
                </span>

                <span class="ship-cost">
                  @if ($fee === 0)
                    <span class="ship-free">Free</span>
                    @if ($unlocked && $method->fee > 0)<s>{{ money($method->fee) }}</s>@endif
                  @else
                    {{ money($fee) }}
                  @endif
                </span>

                <span class="ship-tick" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
              </label>
            @endforeach
          </div>
        </section>

        <section class="form-section">
          <label class="checkbox-row">
            <input type="checkbox" id="terms" name="terms" required {{ old('terms') ? 'checked' : '' }} />
            <span>I agree to the <a href="{{ route('terms') }}">Terms</a> and <a href="{{ route('returns') }}">Returns policy</a>.</span>
          </label>
          @error('terms')<p class="field-error">{{ $message }}</p>@enderror
        </section>
      </div>

      <aside>
        <div class="summary">
          <div class="summary-head">
            <p class="summary-title">Your order</p>
            <a href="{{ route('cart') }}" class="summary-edit">Edit cart</a>
          </div>

          @php
            $lineCount = count($lines);
            $pieceCount = array_sum(array_column(array_column($lines, 'item'), 'qty'));
          @endphp

          <div class="order-mini-list" tabindex="0" role="group" aria-label="Items in your order">
            @foreach ($lines as $line)
              @php $product = $line['product']; $item = $line['item']; @endphp
              <div class="order-mini">
                <span class="order-mini-media" style="background:{{ $product->tint }}">
                  <span class="order-mini-thumb">
                    @include('partials.line-thumb', ['product' => $product, 'variant' => $item['variant']])
                  </span>
                  <span class="order-mini-qty" aria-label="Quantity {{ $item['qty'] }}">{{ $item['qty'] }}</span>
                </span>
                <div class="order-mini-body">
                  <p class="order-mini-name">{{ $product->name }}</p>
                  <p class="order-mini-variant">{{ $item['variant'] }}{{ $item['gift'] ? ' · gift wrap' : '' }}</p>
                </div>
                <div class="order-mini-figures">
                  <p class="order-mini-price">{{ money($line['line_total']) }}</p>
                  <p class="order-mini-breakdown">{{ $item['qty'] }} × {{ money($product->price) }}</p>
                </div>
              </div>
            @endforeach
          </div>

          @if ($lineCount > 4)
            <p class="order-more">
              <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
              <span>Scroll for all {{ $lineCount }} items · {{ $pieceCount }} {{ \Illuminate\Support\Str::plural('piece', $pieceCount) }}</span>
            </p>
          @endif

          @auth
            <div class="promo-box {{ $promo ? 'is-applied' : '' }}" id="promo-box">
              <div class="promo-view" id="promo-view" @if (! $promo) hidden @endif>
                <span class="promo-tag">
                  <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                  <span id="promo-tag-code">{{ $promo }}</span>
                </span>
                <span class="promo-tag-note" id="promo-tag-note">applied</span>
                <button type="button" class="promo-remove" id="promo-remove">
                  <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                  Remove
                </button>
              </div>

              <div class="promo-form" id="promo-form" @if ($promo) hidden @endif>
                <label for="promo" class="sr-only-label">Promo code</label>
                <input id="promo" type="text" class="field" placeholder="Promo code" autocomplete="off" spellcheck="false" />
                <button type="button" class="btn btn-soft" id="promo-apply">Apply</button>
              </div>
            </div>
            <p id="promo-msg" class="field-error" hidden></p>
          @else
            <a href="{{ route('login') }}" class="promo-signin">
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
              <span>Sign in to use a promo code</span>
              <svg class="promo-signin-go" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </a>
          @endauth

          <div class="summary-rows">
            <div><span>Subtotal</span><span id="sum-sub">{{ money($subtotal) }}</span></div>
            <div id="row-discount" @if (! $promo) hidden @endif><span id="discount-label">Discount{{ $promo ? ' ('.$promo.')' : '' }}</span><span id="sum-discount">—</span></div>
            <div><span>Delivery</span><span id="sum-ship">—</span></div>
            <div class="is-total"><span>Total</span><span id="sum-total">—</span></div>
          </div>

          <button type="submit" class="btn btn-ink btn-block" id="place-order">
            <svg class="btn-ico" aria-hidden="true"><use href="#i-lock"/></svg>
            <span id="place-label">Place order</span>
          </button>

          <div class="summary-trust">
            <svg aria-hidden="true"><use href="#i-shield"/></svg>
            No payment needed now — we'll call to confirm your order.
          </div>
        </div>
      </aside>
    </form>
  </div>
@endsection

@push('scripts')
<script>
  $(function () {
    var SUB = {{ $subtotal }};
    var promo = @json($promo);
    var PROMO_PCT = @json((int) $promoPercent);
    var METHODS = @json($methodsJson);

    function money(n) { return '\u09F3' + Number(n).toLocaleString('en-IN'); }
    function method() {
      var slug = $('input[name="shipping"]:checked').val();
      return METHODS.filter(function (m) { return m.slug === slug; })[0] || { fee: 0, free_threshold: null };
    }
    function discount() {
      return promo ? Math.round(SUB * PROMO_PCT / 100) : 0;
    }
    function shipFee() {
      var m = method();
      if (m.free_threshold && SUB >= m.free_threshold) return 0;
      return m.fee || 0;
    }

    function paint() {
      var disc = discount(), ship = shipFee();
      $('#sum-sub').text(money(SUB));
      if (promo) {
        $('#row-discount').prop('hidden', false);
        $('#discount-label').text('Discount (' + promo + ')');
        $('#sum-discount').text('\u2212' + money(disc));
      } else {
        $('#row-discount').prop('hidden', true);
      }
      $('#sum-ship').html(ship ? money(ship) : '<span class="is-free">Free</span>');
      $('#sum-total').text(money(SUB - disc + ship));
      paintPromo();
    }

    /* promo box: show either the applied tag or the input, never both */
    function paintPromo() {
      var $box = $('#promo-box');
      if (!$box.length) return;
      $box.toggleClass('is-applied', !!promo);
      $('#promo-view').prop('hidden', !promo);
      $('#promo-form').prop('hidden', !!promo);
      if (promo) {
        $('#promo-tag-code').text(promo);
        $('#promo-tag-note').text('\u2212' + money(discount()));
      }
    }

    function promoError(msg) {
      $('#promo-msg').text(msg).prop('hidden', !msg);
    }

    function syncRadios() {
      $('.ship-card').each(function () {
        $(this).toggleClass('is-checked', $(this).find('input').is(':checked'));
      });
    }

    /* order list: fade the cut-off row only while there is more to scroll */
    function syncOrderList() {
      var $list = $('.order-mini-list');
      if (!$list.length) return;
      var el = $list[0];

      // size the window to exactly four rows, whatever the row height is
      var row = el.querySelector('.order-mini');
      if (row) {
        el.style.maxHeight = (row.getBoundingClientRect().height * 4) + 'px';
      }

      var scrollable = el.scrollHeight - el.clientHeight > 2;
      $list.toggleClass('is-scrollable', scrollable);
      $list.toggleClass('is-at-end', !scrollable || el.scrollTop + el.clientHeight >= el.scrollHeight - 4);
      // the hint is pointless when the list already fits
      $('.order-more').prop('hidden', !scrollable);
    }
    $('.order-mini-list').on('scroll', function () {
      var el = this;
      var list = $(el);
      list.toggleClass('is-at-end', el.scrollTop + el.clientHeight >= el.scrollHeight - 4);
    });
    $(window).on('resize', syncOrderList);
    setTimeout(syncOrderList, 60);

    $('input[name="shipping"]').on('change', function () { syncRadios(); paint(); });
    $('.ship-card').on('click', function () {
      $(this).find('input').prop('checked', true);
      syncRadios(); paint();
    });

    function applyPromo() {
      var code = String($('#promo').val() || '').trim().toUpperCase();
      if (!code) { promoError('Enter a code first.'); return; }
      var $btn = $('#promo-apply').prop('disabled', true).text('Checking…');
      promoError('');

      $.ajax({
        url: '{{ route('checkout.promo') }}', method: 'POST', data: { promo: code },
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' },
        success: function (res) {
          promo = res.promo;
          PROMO_PCT = res.percent || 0;
          $('#promo').val('');
          paint();
          window.HBUI && window.HBUI.toast(res.message || 'Promo applied');
        },
        error: function (xhr) {
          var res = xhr.responseJSON || {};
          if (xhr.status === 401 && res.needs_login) {
            window.location = '{{ route('login') }}';
            return;
          }
          promoError(res.message || 'That code did not work.');
        }
      }).always(function () {
        $btn.prop('disabled', false).text('Apply');
      });
    }

    $('#promo-apply').on('click', applyPromo);
    $('#promo').on('keydown', function (e) {
      if (e.key === 'Enter') { e.preventDefault(); applyPromo(); }
    });

    $('#promo-remove').on('click', function () {
      var $btn = $(this).prop('disabled', true);
      promoError('');
      $.ajax({
        url: '{{ route('checkout.promo.remove') }}', method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' },
        success: function () {
          promo = null;
          PROMO_PCT = 0;
          paint();
          $('#promo').trigger('focus');
          window.HBUI && window.HBUI.toast('Promo removed');
        },
        error: function () {
          promoError('Could not remove the code. Try again.');
        }
      }).always(function () { $btn.prop('disabled', false); });
    });

    /* Bangladeshi mobile: digits only, 11 max */
    $('#phone').on('input', function () {
      var v = String($(this).val()).replace(/\D/g, '');
      if (v.length > 11) v = v.slice(0, 11);
      $(this).val(v);
      var ok = /^01[3-9]\d{0,8}$/.test(v) && v.length === 11;
      $(this).attr('aria-invalid', v.length === 0 ? 'false' : String(!ok));
      $(this).closest('.phone-field').toggleClass('is-ok', ok && v.length === 11);
    });

    $('#checkout-form').on('submit', function () {
      $('#place-order').prop('disabled', true);
      $('#place-label').text('Placing order…');
    });

    syncRadios(); paint();
  });
</script>
@endpush
