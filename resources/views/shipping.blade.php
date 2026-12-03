@extends('layouts.app')

@section('title', 'Shipping & delivery — HandiBloom')
@section('description', 'How HandiBloom ships: made-to-order timing, delivery partners, free shipping over ₹999 and what happens if something goes wrong.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Shipping</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Help</p>
      <h1 class="h-display" style="margin-top:10px">Shipping &amp; delivery</h1>
      <p class="page-lede">Everything is made after you order. Here is how long that takes, what it costs, and where it goes.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <article class="prose" style="max-width:70ch">
        <h2 style="margin-top:0">Made to order</h2>
        <p>Most pieces are finished after you order, because casts and candle batches do not keep indefinitely. That adds five to seven working days before dispatch. If a piece is already made and sitting on the shelf, we say so on the product page and it ships the next working day.</p>

        <h2>What it costs</h2>
        <ul>
          <li><strong>Free standard delivery</strong> on orders over ₹999.</li>
          <li><strong>₹60</strong> flat for standard delivery under ₹999.</li>
          <li><strong>₹140</strong> for express, only on pieces that are already made.</li>
          <li><strong>Free</strong> studio pickup in Indiranagar, Thursday to Saturday.</li>
          <li><strong>₹40</strong> handling if you choose cash on delivery.</li>
        </ul>

        <h2>How long it takes</h2>
        <div class="ship-table">
          <div class="ship-row"><span>Bengaluru</span><span>1–2 days after dispatch</span></div>
          <div class="ship-row"><span>Metro cities</span><span>2–4 days after dispatch</span></div>
          <div class="ship-row"><span>Rest of India</span><span>4–7 days after dispatch</span></div>
          <div class="ship-row"><span>Studio pickup</span><span>Ready when we email you</span></div>
        </div>

        <h2>Who carries it</h2>
        <p>We ship with Delhivery and India Post depending on the pin code. Every parcel is tracked and we email the tracking number the day it leaves the studio. If you would rather get it on WhatsApp, tell us in the order notes.</p>

        <h2>If something goes wrong</h2>
        <p>Parcels do go missing, and resin does occasionally arrive cracked. Write to us within seven days of the expected date with a photo and we will remake or refund it, whichever you prefer. You do not need to prove anything.</p>

        <h2>Packaging</h2>
        <p>Kraft boxes, recycled tissue, paper tape and a hand-written note. No plastic, no bubble wrap. If a piece is fragile we nest it in shredded paper from the studio's own deliveries.</p>
      </article>
    </div>
  </div>
@endsection
