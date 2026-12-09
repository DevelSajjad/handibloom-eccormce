@extends('layouts.app')

@section('title', page_title('Returns & exchanges'))
@section('description', page_description('{site} returns across Bangladesh: your rights under the Consumer Rights Protection Act 2009, seven-day change of mind, and how to start a return.'))

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Returns</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Help · last updated December 2026</p>
      <h1 class="h-display" style="margin-top:10px">Returns &amp; exchanges</h1>
      <p class="page-lede">Seven days to change your mind, and your statutory rights if something is wrong. All explained in plain language.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <div style="max-width:70ch">
        <article class="prose">
          <div class="policy-note">
            <svg aria-hidden="true"><use href="#i-shield"/></svg>
            <span>This is a demonstration storefront, so no return is actually processed. The policy below describes how a live {{ $site->site_name }} store handles returns in Bangladesh.</span>
          </div>

          <h2 style="margin-top:26px">The short version</h2>
          <p>
            If a piece is <strong>faulty, damaged or not what you ordered</strong>, the law is on your side. Under the
            <em>Consumer Rights Protection Act, 2009</em> you may ask for a repair, a replacement, a refund, or
            compensation — and we will not make you argue for it.
          </p>
          <p>
            If you simply <strong>changed your mind</strong>, we also accept returns on unused pieces within
            <strong>seven days</strong> of delivery, in the original packaging. Return courier cost is on you unless the
            piece arrived damaged or wrong, in which case we cover it.
          </p>
          <p>
            Because every piece is made by hand, small variations in colour, petal shape and resin tone are not faults.
            They are the reason you bought it.
          </p>

          <h2>What we cannot take back</h2>
          <ul>
            <li><strong>Earrings,</strong> once the hygiene seal is broken — no exceptions, for health reasons.</li>
            <li><strong>Candles that have been lit,</strong> even briefly.</li>
            <li><strong>Custom or commission pieces,</strong> unless something is genuinely wrong with them.</li>
            <li>Anything returned after the seven-day window, where the piece is not faulty.</li>
          </ul>

          <h2>How to start a return</h2>
          <ol class="steps-list">
            <li>Find your order number on the <a href="{{ route('track') }}">tracking page</a> or in your confirmation.</li>
            <li>Write to us through the <a href="{{ route('contact') }}">contact form</a>@if ($site->whatsappUrl()) or
              <a href="{{ $site->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a>@endif with the order number
              and whether you want a refund or an exchange.</li>
            <li>We reply within one working day with a pickup address or a courier booking, depending on who is covering the cost.</li>
            <li>Pack it in the original box if you can, and hand it to the courier along with the slip we send.</li>
          </ol>

          <h2>How long the refund takes</h2>
          <p>We inspect returns on Thursdays and refund the same day. Refunds go back the way you paid:</p>
          <ul>
            <li><strong>bKash, Nagad or Rocket</strong> — usually within 1–2 working days of approval.</li>
            <li><strong>Card</strong> — three to five working days, depending on your bank.</li>
            <li><strong>Cash on delivery</strong> — sent by bKash or bank transfer to a number or account you give us.</li>
          </ul>
          <p>Exchanges ship as soon as the return is logged, so you are not waiting twice.</p>

          <h2>Damaged in transit</h2>
          <p>
            Send a photo within seven days of delivery and we will remake the piece or refund it. You keep the damaged
            one — it is usually still lovely, just not perfect.
          </p>

          <h2>If we cannot agree</h2>
          <p>
            Tell us first; almost everything is fixable in a day. If you are not satisfied, you may complain to the
            <strong>Directorate of National Consumer Rights Protection (DNCRP)</strong> under the
            <em>Consumer Rights Protection Act, 2009</em>.
          </p>
        </article>

        @include('partials.policy-contact', ['site' => $site])
      </div>
    </div>
  </div>
@endsection
