@php
  $site = $site ?? \App\Models\SiteSetting::current();

  $foot = [
    ['title' => 'Shop', 'links' => [
      ['route' => 'shop', 'label' => 'All pieces'],
      ['route' => 'shop', 'query' => ['cat' => 'jewelry'], 'label' => 'Jewelry'],
      ['route' => 'shop', 'query' => ['cat' => 'bangles'], 'label' => 'Bangles'],
      ['route' => 'shop', 'query' => ['cat' => 'candles'], 'label' => 'Candles'],
      ['route' => 'shop', 'query' => ['cat' => 'decor'], 'label' => 'Home Décor'],
    ]],
    ['title' => 'Help', 'links' => [
      ['route' => 'contact', 'label' => 'Contact us'],
      ['route' => 'track', 'label' => 'Track an order'],
      ['route' => 'shipping', 'label' => 'Shipping & delivery'],
      ['route' => 'returns', 'label' => 'Returns'],
      ['route' => 'faq', 'label' => 'FAQ'],
    ]],
  ];

  $urlFor = function ($link) {
    $url = route($link['route'], $link['query'] ?? []);
    if (! empty($link['fragment'])) {
      $url .= '#'.$link['fragment'];
    }
    return $url;
  };

  $socials = $site->socialLinks();
@endphp
<footer class="hb-footer">
  <div class="wrap hb-footer-wrap">
    <div class="footer-cols-grid">
      <div class="hb-footer-brand">
        <a href="{{ route('home') }}" class="hb-logo" aria-label="{{ $site->site_name }} home">
          @if ($site->logoUrl())
            <img class="hb-logo-img" src="{{ $site->logoUrl() }}" alt="" />
          @else
            <svg style="height:32px;width:32px" aria-hidden="true"><use href="#logo-mark"/></svg>
          @endif
          <span style="line-height:1.15">
            <span style="display:block;font-size:19px;font-weight:500;letter-spacing:-.015em;color:var(--ink)">{{ $site->site_name }}</span>
            @if ($site->tagline)
              <span style="margin-top:2px;display:block;font-size:11px;letter-spacing:.06em;color:var(--muted)">{{ $site->tagline }}</span>
            @endif
          </span>
        </a>

        <p class="hb-footer-note">Small-batch jewelry, candles and home pieces, made by hand. Every piece is finished by a maker, not a machine.</p>

        @if ($site->address || $site->phone || $site->email || $site->hours)
          <ul class="hb-footer-contact">
            @if ($site->address)
              <li><svg aria-hidden="true"><use href="#i-pin"/></svg><span>{{ $site->address }}</span></li>
            @endif
            @if ($site->phone)
              <li><svg aria-hidden="true"><use href="#i-user"/></svg><a href="tel:{{ preg_replace('/\D+/', '', $site->phone) }}">{{ $site->phoneDisplay() }}</a></li>
            @endif
            @if ($site->email)
              <li><svg aria-hidden="true"><use href="#i-leaf"/></svg><a href="mailto:{{ $site->email }}">{{ $site->email }}</a></li>
            @endif
            @if ($site->hours)
              <li><svg aria-hidden="true"><use href="#i-truck"/></svg><span>{{ $site->hours }}</span></li>
            @endif
          </ul>
        @endif

        @if (count($socials))
          <div class="hb-footer-social">
            @foreach ($socials as $social)
              <a href="{{ $social['url'] }}" aria-label="{{ $social['label'] }}" target="_blank" rel="noopener" class="hb-icon">
                <svg aria-hidden="true"><use href="#{{ $social['icon'] }}"/></svg>
              </a>
            @endforeach
          </div>
        @endif
      </div>

      <div class="footer-cols">
        @foreach ($foot as $col)
          <div class="footer-col">
            <p class="footer-col-title">{{ $col['title'] }}</p>
            <ul class="footer-col-links">
              @foreach ($col['links'] as $link)
                <li><a href="{{ $urlFor($link) }}" class="footer-link">{{ $link['label'] }}</a></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </div>

    <div class="hb-footer-base">
      <p>&copy; {{ now()->year }} {{ $site->site_name }}. Handmade, one piece at a time.</p>
      <div class="hb-footer-legal">
        <a href="{{ route('privacy') }}">Privacy Policy</a>
        <a href="{{ route('terms') }}">Terms of Service</a>
        <a href="{{ route('shipping') }}">Shipping</a>
        <a href="{{ route('returns') }}">Returns</a>
        <a href="{{ route('faq') }}">FAQ</a>
      </div>
    </div>
  </div>
</footer>