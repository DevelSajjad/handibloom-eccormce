@extends('layouts.app')

@section('title', 'Checkout — HandiBloom')
@section('description', 'Complete your HandiBloom order. Secure checkout with UPI, cards, net banking or cash on delivery.')

@section('content')
  <div class="wrap" style="padding-top:24px">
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
      <div class="form-alert" role="alert" style="max-width:680px">
        <svg aria-hidden="true"><use href="#i-shield"/></svg>
        <span>A few details need fixing before we can place the order.</span>
      </div>
    @endif

    <form id="checkout-form" action="{{ route('checkout.place') }}" method="POST" class="checkout-layout" novalidate>
      @csrf
      <div>
        <section class="form-section">
          <div class="form-section-title">
            <h2>Contact</h2>
            @guest
              <a href="{{ route('login') }}">Have an account?</a>
            @else
              <a href="{{ route('account') }}">Your account</a>
            @endguest
          </div>
          <div class="form-grid two">
            <div class="span-2">
              <label for="email" class="field-label">Email</label>
              <input id="email" name="email" type="email" class="field" autocomplete="email" placeholder="you@example.com" value="{{ old('email', auth()->user()->email ?? '') }}" required />
              @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="span-2">
              <label for="phone" class="field-label">Phone</label>
              <input id="phone" name="phone" type="tel" inputmode="numeric" class="field" autocomplete="tel" placeholder="10-digit mobile number" maxlength="10" value="{{ old('phone') }}" required />
              @error('phone')<p class="field-error">{{ $message }}</p>@enderror
            </div>
          </div>
        </section>

        <section class="form-section">
          <h2 style="font-size:14px;font-weight:500">Delivery address</h2>
          <div class="form-grid two">
            <div class="span-2">
              <label for="name" class="field-label">Full name</label>
              <input id="name" name="name" class="field" autocomplete="name" placeholder="First and last name" value="{{ old('name', auth()->user()->name ?? '') }}" required />
              @error('name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="span-2">
              <label for="address" class="field-label">Address</label>
              <input id="address" name="address" class="field" autocomplete="street-address" placeholder="House, street, area" value="{{ old('address') }}" required />
              @error('address')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="city" class="field-label">City</label>
              <input id="city" name="city" class="field" autocomplete="address-level2" value="{{ old('city') }}" required />
              @error('city')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="state" class="field-label">State</label>
              <select id="state" name="state" class="field" autocomplete="address-level1" required>
                <option value="">Choose a state</option>
                @foreach ($states as $state)
                  <option value="{{ $state }}" @selected(old('state') === $state)>{{ $state }}</option>
                @endforeach
              </select>
              @error('state')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="pin" class="field-label">PIN code</label>
              <input id="pin" name="pin" type="text" inputmode="numeric" class="field" autocomplete="postal-code" maxlength="6" value="{{ old('pin') }}" required />
              @error('pin')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
              <label for="landmark" class="field-label">Landmark <span style="text-transform:none;letter-spacing:0;color:var(--muted)">(optional)</span></label>
              <input id="landmark" name="landmark" class="field" />
            </div>
          </div>
        </section>

        <section class="form-section">
          <h2 style="font-size:14px;font-weight:500">Delivery method</h2>
          <div style="margin-top:14px;display:flex;flex-direction:column;gap:10px" role="radiogroup" aria-label="Delivery method">
            <label class="radio-block is-checked" data-ship="std">
              <input type="radio" name="shipping" value="standard" checked />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">Standard delivery <span class="radio-price">৳60</span></span>
                <span class="radio-note">5–7 days, tracked with Delhivery. Free over ৳999.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-truck"/></svg>
            </label>
            <label class="radio-block" data-ship="express">
              <input type="radio" name="shipping" value="express" />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">Express delivery <span class="radio-price">৳140</span></span>
                <span class="radio-note">2–3 days. Only for pieces already made — we will tell you if not.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-box"/></svg>
            </label>
            <label class="radio-block" data-ship="pickup">
              <input type="radio" name="shipping" value="pickup" />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">Studio pickup <span class="radio-price">Free</span></span>
                <span class="radio-note">Indiranagar, Bengaluru. Thu–Sat, 11am to 6pm.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-pin"/></svg>
            </label>
          </div>
        </section>

        <section class="form-section">
          <h2 style="font-size:14px;font-weight:500">Payment</h2>
          <div style="margin-top:14px;display:flex;flex-direction:column;gap:10px" role="radiogroup" aria-label="Payment method">
            <label class="radio-block is-checked">
              <input type="radio" name="pay" value="upi" checked />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">UPI</span>
                <span class="radio-note">GPay, PhonePe, Paytm or any UPI app.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-upi"/></svg>
            </label>
            <div id="pay-upi" class="pay-detail">
              <label for="upi-id" class="field-label">UPI ID</label>
              <input id="upi-id" name="upi" class="field" placeholder="yourname@okhdfcbank" autocomplete="off" value="{{ old('upi') }}" />
              @error('upi')<p class="field-error">{{ $message }}</p>@enderror
            </div>

            <label class="radio-block">
              <input type="radio" name="pay" value="card" />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">Card</span>
                <span class="radio-note">Visa, Mastercard, RuPay or Amex.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-card"/></svg>
            </label>
            <div id="pay-card" class="pay-detail" hidden>
              <div class="card-fields">
                <div class="span-2">
                  <label for="card-num" class="field-label">Card number</label>
                  <input id="card-num" name="card" class="field" inputmode="numeric" placeholder="4242 4242 4242 4242" autocomplete="cc-number" maxlength="19" />
                  @error('card')<p class="field-error">{{ $message }}</p>@enderror
                </div>
                <div>
                  <label for="card-exp" class="field-label">Expiry</label>
                  <input id="card-exp" name="exp" class="field" placeholder="MM / YY" autocomplete="cc-exp" maxlength="7" />
                </div>
                <div>
                  <label for="card-cvc" class="field-label">CVC</label>
                  <input id="card-cvc" name="cvc" class="field" inputmode="numeric" placeholder="123" autocomplete="cc-csc" maxlength="4" />
                </div>
              </div>
            </div>

            <label class="radio-block">
              <input type="radio" name="pay" value="netbanking" />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">Net banking</span>
                <span class="radio-note">All major Indian banks supported.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-shield"/></svg>
            </label>
            <div id="pay-netbanking" class="pay-detail" hidden>
              <label for="bank" class="field-label">Bank</label>
              <select id="bank" name="bank" class="field">
                <option>HDFC Bank</option><option>ICICI Bank</option><option>State Bank of India</option>
                <option>Axis Bank</option><option>Kotak Mahindra</option><option>Other</option>
              </select>
            </div>

            <label class="radio-block">
              <input type="radio" name="pay" value="cod" />
              <span class="radio-dot" aria-hidden="true"></span>
              <span class="radio-body">
                <span class="radio-title">Cash on delivery <span class="radio-price">+৳40</span></span>
                <span class="radio-note">Pay the courier. Adds a handling fee.</span>
              </span>
              <svg class="radio-icon" aria-hidden="true"><use href="#i-cod"/></svg>
            </label>
          </div>

          <label class="checkbox-row" style="margin-top:18px">
            <input type="checkbox" id="terms" name="terms" required {{ old('terms') ? 'checked' : '' }} />
            <span>I agree to the <a href="{{ route('terms') }}" style="color:var(--terra);text-decoration:underline;text-underline-offset:3px">Terms</a> and <a href="{{ route('returns') }}" style="color:var(--terra);text-decoration:underline;text-underline-offset:3px">Returns policy</a>.</span>
          </label>
          @error('terms')<p class="field-error">{{ $message }}</p>@enderror
        </section>
      </div>

      <aside>
        <div class="summary">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
            <p class="summary-title">Your order</p>
            <a href="{{ route('cart') }}" style="font-size:11.5px;color:var(--terra)">Edit cart</a>
          </div>

          <div style="margin-top:10px">
            @foreach ($lines as $line)
              @php $product = $line['product']; $item = $line['item']; @endphp
              <div class="order-mini">
                <span class="order-mini-thumb" style="background:{{ $product->tint }}">
                  <svg aria-hidden="true" viewBox="0 0 200 200"><use href="#{{ $product->art }}"/></svg>
                  <span class="order-mini-qty">{{ $item['qty'] }}</span></span>
                <div style="min-width:0;flex:1">
                  <p class="order-mini-name">{{ $product->name }}</p>
                  <p class="order-mini-variant">{{ $item['variant'] }}{{ $item['gift'] ? ' · gift wrap' : '' }}</p>
                </div>
                <p class="order-mini-price">{{ money($line['line_total']) }}</p>
              </div>
            @endforeach
          </div>

          <div class="promo-row" style="margin-top:14px">
            <label for="promo" class="sr-only-label">Promo code</label>
            <input id="promo" type="text" class="field" placeholder="Promo code" autocomplete="off" style="height:42px" />
            <button type="button" class="btn btn-soft" id="promo-apply" style="height:42px;padding-inline:18px">Apply</button>
          </div>
          <p id="promo-msg" class="field-error" hidden></p>
          <p id="promo-ok" style="margin-top:6px;font-size:11px;color:var(--sagedeep);display:none"></p>

          <div class="summary-rows">
            <div><span>Subtotal</span><span id="sum-sub">{{ money($subtotal) }}</span></div>
            <div id="row-discount" @if (! $promo) hidden @endif><span id="discount-label">Discount{{ $promo ? ' ('.$promo.')' : '' }}</span><span id="sum-discount">—</span></div>
            <div><span>Delivery</span><span id="sum-ship">{{ $subtotal >= 999 ? 'Free' : money(60) }}</span></div>
            <div id="row-cod" hidden><span>COD handling</span><span>৳40</span></div>
            <div class="is-total"><span>Total</span><span id="sum-total">{{ money($subtotal + ($subtotal >= 999 ? 0 : 60)) }}</span></div>
          </div>

          <button type="submit" class="btn btn-ink btn-block" id="place-order" style="margin-top:16px">
            <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-lock"/></svg>
            <span id="place-label">Place order</span>
          </button>

          <div class="summary-trust">
            <svg aria-hidden="true"><use href="#i-lock"/></svg>
            This is a demo. No card is charged.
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
    var FREE = 999, FLAT = 60, EXPRESS = 140, COD = 40;
    var promo = @json($promo);

    function money(n) { return '\u09F3' + Number(n).toLocaleString('en-IN'); }
    function payMethod() { return $('input[name="pay"]:checked').val(); }

    function discount() {
      if (!promo) return 0;
      var pct = { BLOOM10: 0.10, FIRSTBLOOM: 0.15 }[promo] || 0;
      return Math.round(SUB * pct);
    }
    function shipFee() {
      var method = $('input[name="shipping"]:checked').val();
      if (method === 'pickup') return 0;
      if (method === 'express') return EXPRESS;
      return SUB >= FREE ? 0 : FLAT;
    }
    function codFee() { return payMethod() === 'cod' ? COD : 0; }

    function paint() {
      var disc = discount();
      var ship = shipFee();
      var cod = codFee();
      $('#sum-sub').text(money(SUB));
      if (promo) {
        $('#row-discount').prop('hidden', false);
        $('#discount-label').text('Discount (' + promo + ')');
        $('#sum-discount').text('−' + money(disc));
      } else {
        $('#row-discount').prop('hidden', true);
      }
      $('#sum-ship').html(ship ? money(ship) : '<span class="is-free">Free</span>');
      $('#row-cod').prop('hidden', cod === 0);
      $('#sum-total').text(money(SUB - disc + ship + cod));
      $('#promo-ok').toggle(!!promo);
      if (promo) $('#promo-ok').text('Code ' + promo + ' applied — ' + money(disc) + ' off.');
    }

    function syncRadios() {
      $('.radio-block').each(function () {
        $(this).toggleClass('is-checked', $(this).find('input').is(':checked'));
      });
      $('#pay-upi').prop('hidden', payMethod() !== 'upi');
      $('#pay-card').prop('hidden', payMethod() !== 'card');
      $('#pay-netbanking').prop('hidden', payMethod() !== 'netbanking');
    }

    $('input[name="pay"], input[name="shipping"]').on('change', function () { syncRadios(); paint(); });
    $('.radio-block').on('click', function () {
      $(this).find('input').prop('checked', true);
      syncRadios(); paint();
    });

    $('#promo-apply').on('click', function () {
      var code = String($('#promo').val() || '').trim().toUpperCase();
      var $err = $('#promo-msg');
      if (!code) { $err.text('Enter a code first.').prop('hidden', false); return; }
      $.ajax({
        url: '{{ route('checkout.promo') }}', method: 'POST', data: { promo: code },
        headers: { 'X-CSRF-TOKEN': window.HB.csrf, 'Accept': 'application/json' },
        success: function (res) {
          promo = res.promo; $('#promo').val(''); $err.prop('hidden', true);
          paint(); window.HBUI.toast('Promo applied');
        },
        error: function (xhr) {
          var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'That code did not work.';
          $err.text(msg).prop('hidden', false);
        }
      });
    });

    /* Input formatting */
    $('#card-num').on('input', function () {
      var v = String($(this).val()).replace(/\D/g, '').slice(0, 16);
      $(this).val(v.replace(/(\d{4})(?=\d)/g, '$1 '));
    });
    $('#card-exp').on('input', function () {
      var v = String($(this).val()).replace(/\D/g, '').slice(0, 4);
      $(this).val(v.length > 2 ? v.slice(0, 2) + ' / ' + v.slice(2) : v);
    });
    $('#pin').on('input', function () { $(this).val(String($(this).val()).replace(/\D/g, '')); });
    $('#phone').on('input', function () { $(this).val(String($(this).val()).replace(/\D/g, '')); });

    $('#checkout-form').on('submit', function () {
      $('#place-order').prop('disabled', true);
      $('#place-label').text('Placing order…');
    });

    syncRadios(); paint();
  });
</script>
@endpush
