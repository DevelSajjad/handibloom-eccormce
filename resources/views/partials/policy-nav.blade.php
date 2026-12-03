<nav class="policy-nav" aria-label="Help pages">
  <a href="{{ route('shipping') }}" @if (request()->routeIs('shipping')) aria-current="page" @endif>Shipping</a>
  <a href="{{ route('returns') }}" @if (request()->routeIs('returns')) aria-current="page" @endif>Returns</a>
  <a href="{{ route('faq') }}" @if (request()->routeIs('faq')) aria-current="page" @endif>FAQ</a>
  <a href="{{ route('track') }}" @if (request()->routeIs('track')) aria-current="page" @endif>Track an order</a>
  <a href="{{ route('privacy') }}" @if (request()->routeIs('privacy')) aria-current="page" @endif>Privacy</a>
  <a href="{{ route('terms') }}" @if (request()->routeIs('terms')) aria-current="page" @endif>Terms</a>
</nav>
