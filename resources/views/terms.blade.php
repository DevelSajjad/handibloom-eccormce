@extends('layouts.app')

@section('title', 'Terms of service — HandiBloom')
@section('description', 'The terms that apply when you buy from HandiBloom: pricing, handmade variation, licensing of designs and liability.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Terms</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Legal · last updated May 2026</p>
      <h1 class="h-display" style="margin-top:10px">Terms of service</h1>
      <p class="page-lede">The agreement between you and HandiBloom when you order. Plain language, no traps.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <article class="prose" style="max-width:70ch">
        <h2 style="margin-top:0">1. Who we are</h2>
        <p>HandiBloom is a small studio store based in Bengaluru, India. This site is a design demonstration; no payment is taken and no goods are shipped.</p>

        <h2>2. Orders</h2>
        <p>An order is an offer. It becomes a contract when we confirm it by email. We may decline an order if the piece has sold out, if the price was listed in error, or if we cannot deliver to the address.</p>

        <h2>3. Prices</h2>
        <p>Prices are in Indian rupees and include GST where applicable. Delivery and any cash-on-delivery fee are shown before you pay. We do not add surprise charges after checkout.</p>

        <h2>4. Handmade variation</h2>
        <p>Every piece is made by hand. Colour, petal placement, resin tone and finish will vary between pieces and from the photographs. This variation is part of what you are buying, and it is not a defect for the purposes of returns.</p>

        <h2>5. Design ownership</h2>
        <p>The designs, photographs and illustrations on this site belong to HandiBloom and the individual makers. You may share our images with credit. You may not resell the designs, print them as your own, or use them to train generative models.</p>

        <h2>6. Returns</h2>
        <p>Returns are governed by our <a href="{{ route('returns') }}">returns policy</a>, which forms part of these terms. Thirty days on unused pieces, with the hygiene exceptions listed there.</p>

        <h2>7. Liability</h2>
        <p>We are responsible for delivering what you ordered, in good condition. We are not responsible for indirect losses such as a missed occasion. Where the law allows, our liability is capped at the value of your order.</p>

        <h2>8. Changes</h2>
        <p>We may update these terms. The version that applies to your order is the one live on the day you placed it.</p>

        <h2>9. Governing law</h2>
        <p>These terms are governed by Indian law, and disputes fall under the courts of Bengaluru, Karnataka.</p>

        <h2>10. Questions</h2>
        <p>Write through the <a href="{{ route('contact') }}">contact form</a>. A person replies.</p>
      </article>
    </div>
  </div>
@endsection
