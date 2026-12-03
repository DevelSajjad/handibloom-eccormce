@extends('layouts.app')

@section('title', 'Returns & exchanges — HandiBloom')
@section('description', 'HandiBloom returns: 30 days on unused pieces, what is excluded and how to start a return.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Returns</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Help</p>
      <h1 class="h-display" style="margin-top:10px">Returns &amp; exchanges</h1>
      <p class="page-lede">Thirty days on anything unused. A few sensible exceptions, all listed below.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <div style="max-width:70ch">
        <article class="prose">
          <h2 style="margin-top:0">The short version</h2>
          <p>You have thirty days from delivery to return anything unused, in its original packaging. We refund the piece in full. Return postage is on you unless the piece arrived damaged or wrong, in which case we cover it.</p>
          <p>Because every piece is made by hand, small variations in colour, petal shape and resin tone are not faults. They are the reason you bought it.</p>

          <h2>What we cannot take back</h2>
          <ul>
            <li><strong>Earrings,</strong> once the seal is broken, for hygiene reasons.</li>
            <li><strong>Candles that have been lit,</strong> even briefly.</li>
            <li><strong>Custom or commission pieces,</strong> unless something is wrong with them.</li>
            <li>Anything returned after thirty days.</li>
          </ul>

          <h2>How to start a return</h2>
          <ol class="steps-list">
            <li>Find your order number on the <a href="{{ route('track') }}">tracking page</a> or in your confirmation email.</li>
            <li>Write to us through the <a href="{{ route('contact') }}">contact form</a> with the order number and what you would like — refund or exchange.</li>
            <li>We reply within one working day with a return address and a label if we are covering postage.</li>
            <li>Pack it in the original box if you can, and drop it at any courier point.</li>
          </ol>

          <h2>How long the refund takes</h2>
          <p>We inspect returns on Thursdays and refund the same day. Money reaches your account in three to five working days, or immediately if you paid by UPI. Exchanges ship as soon as the return is logged.</p>

          <h2>Damaged in transit</h2>
          <p>Send a photo within seven days of delivery and we will remake the piece or refund it. You keep the damaged one — it is usually still lovely, just not perfect.</p>
        </article>

        <div class="policy-cta">
          <div>
            <p style="font-size:13px;font-weight:500">Need to return something?</p>
            <p style="margin-top:4px;font-size:11.5px;color:var(--muted)">Send us the order number and we will take it from there.</p>
          </div>
          <a href="{{ route('contact') }}" class="btn btn-ink btn-sm">Start a return</a>
        </div>
      </div>
    </div>
  </div>
@endsection
