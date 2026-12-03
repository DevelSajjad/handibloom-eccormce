@extends('layouts.app')

@section('title', 'Contact — HandiBloom')
@section('description', 'Ask about an order, a commission or a visit to the studio in Indiranagar, Bengaluru.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Contact</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">A real person reads these</p>
      <h1 class="h-display" style="margin-top:10px">Say hello</h1>
      <p class="page-lede">Questions about an order, a commission, or a visit to the studio. We answer within one working day, usually sooner.</p>
    </header>

    <div class="contact-layout">
      <div>
        @if (session('contact_sent'))
          <div class="contact-done">
            <div class="confirm-mark" style="margin-inline:0"><svg aria-hidden="true"><use href="#i-check"/></svg></div>
            <h2 style="margin-top:16px;font-size:16px;font-weight:500">Message received</h2>
            <p style="margin-top:6px;max-width:44ch;font-size:12.5px;line-height:1.75;color:var(--muted)">We have it. Someone from the studio will reply to <span style="color:var(--ink)">{{ session('contact_email') }}</span> within one working day.</p>
            <a href="{{ route('contact') }}" class="btn btn-soft btn-sm" style="margin-top:16px">Send another</a>
          </div>
        @else
          <form method="POST" action="{{ route('contact.submit') }}" novalidate style="border:1px solid var(--line-2);border-radius:16px;background:#fff;padding:24px">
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
                <label for="c-order" class="field-label">Order number <span style="text-transform:none;letter-spacing:0;color:var(--muted)">(optional)</span></label>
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

            <div style="margin-top:18px;display:flex;flex-wrap:wrap;align-items:center;gap:12px">
              <button type="submit" class="btn btn-ink">Send message</button>
              <p style="font-size:11px;color:var(--muted)">Or email <a href="mailto:hello@handibloom.example" style="color:var(--terra);text-decoration:underline;text-underline-offset:3px">hello@handibloom.example</a></p>
            </div>
          </form>
        @endif
      </div>

      <aside>
        <div class="contact-cards">
          <div class="contact-card">
            <svg aria-hidden="true"><use href="#i-pin"/></svg>
            <h3>The studio</h3>
            <p>14 Indiranagar 2nd Stage<br />Bengaluru 560038<br />Thu – Sat, 11am to 6pm</p>
          </div>
          <div class="contact-card">
            <svg aria-hidden="true"><use href="#i-whatsapp"/></svg>
            <h3>WhatsApp</h3>
            <p>+91 98765 43210<br />Fastest for order questions</p>
          </div>
          <div class="contact-card">
            <svg aria-hidden="true"><use href="#i-instagram"/></svg>
            <h3>Instagram</h3>
            <p>@handibloom<br />Batch notes and restock announcements</p>
          </div>
        </div>

        <figure class="map-figure" aria-label="Map of the studio in Indiranagar">
          <svg viewBox="0 0 320 220" role="img" aria-label="Stylised map showing the studio near 100 Feet Road">
            <rect width="320" height="220" fill="#F1EBE0" />
            <g stroke="#E3D9C8" stroke-width="10" fill="none"><path d="M-10 60h340M-10 160h340M70 -10v240M200 -10v240" /></g>
            <g stroke="#D6C8B2" stroke-width="4" fill="none"><path d="M-10 110h180M140 -10v60M260 110v120" /></g>
            <g fill="#E7DECD"><rect x="20" y="72" width="38" height="26" rx="3" /><rect x="84" y="72" width="46" height="26" rx="3" /><rect x="214" y="72" width="60" height="26" rx="3" /><rect x="20" y="176" width="38" height="30" rx="3" /><rect x="84" y="176" width="46" height="30" rx="3" /><rect x="214" y="176" width="60" height="30" rx="3" /></g>
            <g fill="#DCE7D8"><rect x="150" y="126" width="38" height="22" rx="4" /><rect x="150" y="14" width="38" height="34" rx="4" /></g>
            <circle cx="160" cy="110" r="17" fill="#C4705B" opacity="0.16" />
            <circle cx="160" cy="110" r="7" fill="#C4705B" />
            <circle cx="160" cy="110" r="2.6" fill="#FCF8F3" />
            <text x="160" y="140" text-anchor="middle" font-family="Poppins, sans-serif" font-size="9" font-weight="500" fill="#22302B">HandiBloom</text>
            <text x="160" y="151" text-anchor="middle" font-family="Poppins, sans-serif" font-size="7.5" fill="#8B857D">2nd Stage</text>
            <text x="24" y="52" font-family="Poppins, sans-serif" font-size="7" letter-spacing="1.4" fill="#A79B8B">100 FEET ROAD</text>
          </svg>
        </figure>
      </aside>
    </div>

    <section style="margin-top:56px;border-top:1px solid var(--line);padding-top:32px">
      <h2 class="h-section">Before you write</h2>
      <p style="margin-top:8px;font-size:12.5px;line-height:1.75;color:var(--muted)">Three answers that cover most of what lands in the inbox.</p>
      <div class="faq-list" style="margin-top:16px;max-width:76ch">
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
