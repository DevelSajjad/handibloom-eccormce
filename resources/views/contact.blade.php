@extends('layouts.app')

@section('title', 'Contact — HandiBloom')
@section('description', 'Ask about an order, a commission or a visit to the studio.')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/contact.css') }}" />
@endpush

@section('content')
  @php
    $directions = 'https://www.google.com/maps/search/?api=1&query='.urlencode((string) $site->address);
  @endphp

  <div class="wrap ct-page">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Contact</span>
    </nav>

    <header class="ct-hero">
      <p class="eyebrow">A real person reads these</p>
      <h1 class="h-display">Say hello</h1>
      <p class="ct-lede">Questions about an order, a commission, or a visit to the studio.</p>
      <span class="ct-reply">
        <span class="ct-reply-dot" aria-hidden="true"></span>
        Usually replies the same day
      </span>
    </header>

    {{-- ============ THE STUDIO: MAP + DETAILS ============ --}}
    <section class="ct-studio" aria-label="Where to find the studio">
      <div class="ct-studio-map">
        @if ($site->hasMap())
          <div class="ct-map-live">
            <iframe
              src="{{ $site->mapEmbedUrl() }}"
              title="Studio location"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen></iframe>
            <span class="ct-map-veil" aria-hidden="true"></span>
            <span class="ct-locator" aria-hidden="true">
              <i></i><i></i>
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
            </span>
          </div>
        @else
          <div class="ct-map-drawn">
            <svg viewBox="0 0 640 480" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Stylised map of the studio neighbourhood">
              <defs>
                <radialGradient id="mapGlow" cx="50%" cy="44%" r="46%">
                  <stop offset="0" stop-color="#FBF1E9" stop-opacity="0.9" />
                  <stop offset="1" stop-color="#FBF1E9" stop-opacity="0" />
                </radialGradient>
                <linearGradient id="mapWater" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="#DCE9E4" /><stop offset="1" stop-color="#CBDFD8" />
                </linearGradient>
              </defs>

              <rect width="640" height="480" fill="#F3EDE2" />
              <circle cx="320" cy="210" r="260" fill="url(#mapGlow)" />

              <g class="ct-map-parks">
                <rect x="430" y="34" width="170" height="128" rx="16" fill="#E2ECD9" />
                <rect x="34" y="300" width="140" height="110" rx="14" fill="#E2ECD9" />
                <path d="M-20 408 C 100 376, 200 430, 320 400 S 540 428, 680 396 L 680 490 L -20 490 Z" fill="url(#mapWater)" opacity="0.8" />
              </g>

              <g class="ct-map-blocks" fill="#E8DFD0">
                <rect x="26" y="36" width="86" height="62" rx="6" />
                <rect x="132" y="36" width="104" height="62" rx="6" />
                <rect x="256" y="36" width="74" height="62" rx="6" />
                <rect x="26" y="128" width="86" height="86" rx="6" />
                <rect x="132" y="128" width="104" height="86" rx="6" />
                <rect x="256" y="128" width="74" height="86" rx="6" />
                <rect x="430" y="192" width="80" height="76" rx="6" />
                <rect x="530" y="192" width="72" height="76" rx="6" />
                <rect x="256" y="252" width="104" height="66" rx="6" />
                <rect x="380" y="252" width="60" height="66" rx="6" />
                <rect x="60" y="252" width="70" height="66" rx="6" />
              </g>

              <g class="ct-map-roads" fill="none" stroke-linecap="round">
                <path class="rd rd-1" d="M-20 112 H 660" stroke="#DFD4C2" stroke-width="18" />
                <path class="rd rd-2" d="M222 -20 V 500" stroke="#DFD4C2" stroke-width="14" />
                <path class="rd rd-3" d="M420 -20 V 500" stroke="#DFD4C2" stroke-width="12" />
                <path class="rd rd-4" d="M-20 232 H 660" stroke="#E4DACB" stroke-width="10" />
                <path class="rd rd-5" d="M-20 112 H 660" stroke="#FBF7F0" stroke-width="2.4" />
                <path class="rd rd-6" d="M222 -20 V 500" stroke="#FBF7F0" stroke-width="2.4" />
              </g>

              <g class="ct-map-labels" font-family="Poppins, sans-serif" fill="#A79B8B">
                <text x="34" y="102" font-size="10" letter-spacing="1.8">100 FEET ROAD</text>
                <text x="238" y="466" font-size="10" letter-spacing="1.8">2ND STAGE</text>
              </g>

              <g class="ct-map-pin">
                <circle class="pin-halo" r="18" fill="#C4705B" opacity="0.16" />
                <circle class="pin-halo pin-halo-2" r="18" fill="#C4705B" opacity="0.12" />
                <circle class="pin-dot" r="10" fill="#C4705B" />
                <circle r="3.8" fill="#FCF8F3" />
              </g>
            </svg>
          </div>
        @endif

        @if ($site->address)
          <a class="ct-map-tag" href="{{ $directions }}" target="_blank" rel="noopener">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 20 3 22V6l6-2 6 2 6-2v10"/><path d="M15 20h6M18 17v6"/></svg>
            Get directions
          </a>
        @endif
      </div>

      <div class="ct-studio-info">
        <p class="ct-kicker">The studio</p>

        @if ($site->address)
          <p class="ct-address">{!! nl2br(e($site->address)) !!}</p>
        @endif

        @if ($site->hours)
          <p class="ct-hours">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            {{ $site->hours }}
          </p>
        @endif

        <div class="ct-quick">
          @if ($site->whatsappUrl())
            <a class="ct-quick-row" href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener" style="--i:0">
              <span class="ct-quick-ico t-sage"><svg aria-hidden="true"><use href="#i-whatsapp"/></svg></span>
              <span class="ct-quick-body">
                <span class="ct-quick-label">WhatsApp</span>
                <span class="ct-quick-value">{{ $site->phoneDisplay() }}</span>
              </span>
              <svg class="ct-quick-go" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
          @endif

          @if ($site->email)
            <a class="ct-quick-row" href="mailto:{{ $site->email }}" style="--i:1">
              <span class="ct-quick-ico t-gold"><svg aria-hidden="true"><use href="#i-leaf"/></svg></span>
              <span class="ct-quick-body">
                <span class="ct-quick-label">Email</span>
                <span class="ct-quick-value">{{ $site->email }}</span>
              </span>
              <svg class="ct-quick-go" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
          @endif

          @if ($site->phone)
            <a class="ct-quick-row" href="tel:{{ preg_replace('/\D+/', '', $site->phone) }}" style="--i:2">
              <span class="ct-quick-ico t-clay"><svg aria-hidden="true"><use href="#i-user"/></svg></span>
              <span class="ct-quick-body">
                <span class="ct-quick-label">Call</span>
                <span class="ct-quick-value">{{ $site->phoneDisplay() }}</span>
              </span>
              <svg class="ct-quick-go" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
          @endif
        </div>
      </div>
    </section>

    {{-- ============ FORM + ASIDE ============ --}}
    <div class="ct-main">
      <section class="ct-form-col">
        <div class="ct-form-head">
          <h2 class="h-section">Send a note</h2>
          <p>Tell us what happened, or what you have in mind.</p>
        </div>

        @if (session('contact_sent'))
          <div class="ct-sent">
            <span class="ct-sent-mark"><svg aria-hidden="true"><use href="#i-check"/></svg></span>
            <div>
              <h3>Message received</h3>
              <p>Someone from the studio will reply to <span>{{ session('contact_email') }}</span> within one working day.</p>
              <a href="{{ route('contact') }}" class="btn btn-soft btn-sm">Send another</a>
            </div>
          </div>
        @else
          <form method="POST" action="{{ route('contact.submit') }}" class="ct-form" novalidate>
            @csrf
            <div class="form-grid two">
              <div>
                <label for="c-name" class="field-label">Your name</label>
                <input id="c-name" name="name" class="field" autocomplete="name" value="{{ old('name') }}" required />
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
              </div>
              <div>
                <label for="c-email" class="field-label">Email</label>
                <input id="c-email" name="email" type="email" class="field" autocomplete="email" value="{{ old('email') }}" required />
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
              </div>
              <div class="span-2">
                <label for="c-topic" class="field-label">What is this about?</label>
                <select id="c-topic" name="topic" class="field">
                  @foreach ($topics as $topic)
                    <option @selected(old('topic') === $topic)>{{ $topic }}</option>
                  @endforeach
                </select>
              </div>
              <div class="span-2">
                <label for="c-order" class="field-label">Order number <span class="field-optional">(optional)</span></label>
                <input id="c-order" name="order_number" class="field" placeholder="HB12345678" autocomplete="off" value="{{ old('order_number') }}" />
              </div>
              <div class="span-2">
                <label for="c-message" class="field-label">Message</label>
                <textarea id="c-message" name="message" class="field" rows="5" required placeholder="Tell us what happened, or what you have in mind.">{{ old('message') }}</textarea>
                @error('message')<p class="field-error">{{ $message }}</p>@enderror
              </div>
            </div>

            @if ($errors->any())
              <div class="form-alert" role="alert">
                <svg aria-hidden="true"><use href="#i-shield"/></svg>
                <span>Please check the highlighted fields.</span>
              </div>
            @endif

            <div class="ct-form-foot">
              <button type="submit" class="btn btn-ink">Send message</button>
              @if ($site->email)
                <p>Or email <a href="mailto:{{ $site->email }}">{{ $site->email }}</a></p>
              @endif
            </div>
          </form>
        @endif
      </section>

      <aside class="ct-aside">
        <div class="ct-aside-card">
          <p class="ct-aside-title">What happens next</p>
          <ol class="ct-aside-steps">
            <li><span>1</span>A maker reads your note.</li>
            <li><span>2</span>We reply, usually the same day.</li>
            <li><span>3</span>For commissions we sketch before we cast.</li>
          </ol>
        </div>

        @if (count($site->socialLinks()))
          <div class="ct-aside-card">
            <p class="ct-aside-title">Follow the studio</p>
            <div class="ct-socials">
              @foreach ($site->socialLinks() as $social)
                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}">
                  <svg aria-hidden="true"><use href="#{{ $social['icon'] }}"/></svg>
                  <span>{{ $social['label'] }}</span>
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </aside>
    </div>

    {{-- ============ FAQ ============ --}}
    <section class="ct-faq">
      <h2 class="h-section">Before you write</h2>
      <p class="ct-faq-lede">Three answers that cover most of what lands in the inbox.</p>
      <div class="faq-list ct-faq-list">
        @foreach ($faq as $i => $item)
          <div class="faq-item {{ $i === 0 ? 'is-open' : '' }}">
            <button type="button" class="faq-q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"><span>{{ $item['q'] }}</span>
              <svg class="acc-icon" aria-hidden="true"><use href="#i-plus"/></svg></button>
            <div class="faq-a"><div><p class="faq-body">{{ $item['a'] }}</p></div></div>
          </div>
        @endforeach
      </div>
    </section>
  </div>
@endsection

@push('scripts')
  <script>
    $(document).on('click', '.faq-q', function () {
      var $item = $(this).closest('.faq-item');
      var open = $item.hasClass('is-open');
      $(this).attr('aria-expanded', open ? 'false' : 'true');
      $item.toggleClass('is-open', !open);
    });
  </script>
@endpush
