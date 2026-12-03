@php
  $foot = [
    ['title' => 'Shop', 'links' => [
      ['route' => 'shop', 'label' => 'All pieces'],
      ['route' => 'shop', 'query' => ['cat' => 'jewelry'], 'label' => 'Jewelry'],
      ['route' => 'shop', 'query' => ['cat' => 'bangles'], 'label' => 'Bangles'],
      ['route' => 'shop', 'query' => ['cat' => 'candles'], 'label' => 'Candles'],
      ['route' => 'shop', 'query' => ['cat' => 'decor'], 'label' => 'Home Décor'],
      ['route' => 'shop', 'query' => ['sort' => 'new'], 'label' => 'New in'],
    ]],
    ['title' => 'Studio', 'links' => [
      ['route' => 'story', 'label' => 'Our story'],
      ['route' => 'story', 'fragment' => 'makers', 'label' => 'The makers'],
      ['route' => 'story', 'fragment' => 'process', 'label' => 'How it is made'],
      ['route' => 'contact', 'label' => 'Visit the studio'],
      ['route' => 'collections', 'label' => 'Collections'],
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
@endphp
<footer style="border-top:1px solid var(--line);background:var(--paper);margin-top:64px">
  <div class="wrap" style="padding-block:52px 24px">
    <div class="footer-cols-grid" style="display:grid;gap:36px;grid-template-columns:1fr">
      <div style="max-width:320px">
        <a href="{{ route('home') }}" class="hb-logo" style="display:flex;align-items:center;gap:10px;color:var(--terra)" aria-label="HandiBloom home">
          <svg style="height:32px;width:32px" aria-hidden="true"><use href="#logo-mark"/></svg>
          <span style="line-height:1.15">
            <span style="display:block;font-size:19px;font-weight:500;letter-spacing:-.015em;color:var(--ink)">HandiBloom</span>
            <span style="margin-top:2px;display:block;font-size:9.5px;letter-spacing:.06em;color:var(--muted)">Handmade with Love</span>
          </span>
        </a>
        <p style="margin-top:14px;font-size:12px;line-height:1.75;color:var(--muted)">Small-batch jewelry, candles and home pieces, made by hand in India. Twelve makers, one shared table.</p>
        <div style="margin-top:16px;display:flex;align-items:center;gap:6px">
          @foreach (['i-facebook' => 'Facebook', 'i-instagram' => 'Instagram', 'i-youtube' => 'YouTube', 'i-whatsapp' => 'WhatsApp', 'i-tiktok' => 'TikTok'] as $icon => $label)
            <a href="{{ route('contact') }}" aria-label="{{ $label }}" class="hb-icon" style="display:grid;place-items:center;height:36px;width:36px;border-radius:999px;color:rgba(34,48,43,.7);transition:background .2s,color .2s"><svg style="height:17px;width:17px" aria-hidden="true"><use href="#{{ $icon }}"/></svg></a>
          @endforeach
        </div>
      </div>
      <div class="footer-cols" style="display:grid;gap:28px;grid-template-columns:repeat(3,minmax(0,1fr))">
        @foreach ($foot as $col)
          <div>
            <p style="font-size:10px;font-weight:500;letter-spacing:.2em;text-transform:uppercase;color:var(--muted)">{{ $col['title'] }}</p>
            <ul style="margin-top:12px;display:flex;flex-direction:column;gap:9px;font-size:12px">
              @foreach ($col['links'] as $link)
                <li><a href="{{ $urlFor($link) }}" class="footer-link" style="color:rgba(34,48,43,.72);transition:color .2s">{{ $link['label'] }}</a></li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </div>
    <div style="margin-top:40px;display:flex;flex-direction:column;gap:12px;border-top:1px solid var(--line);padding-top:20px;font-size:11px;color:var(--muted)">
      <p>&copy; 2026 HandiBloom. A demo storefront — no payments are taken.</p>
      <div style="display:flex;flex-wrap:wrap;gap:20px">
        <a href="{{ route('privacy') }}" style="transition:color .2s">Privacy Policy</a>
        <a href="{{ route('terms') }}" style="transition:color .2s">Terms of Service</a>
        <a href="{{ route('shipping') }}" style="transition:color .2s">Shipping</a>
        <a href="{{ route('returns') }}" style="transition:color .2s">Returns</a>
        <a href="{{ route('faq') }}" style="transition:color .2s">FAQ</a>
      </div>
    </div>
  </div>
</footer>
