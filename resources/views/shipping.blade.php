@extends('layouts.app')

@section('title', page_title('Shipping & delivery'))
@section('description', page_description('How {site} ships across Bangladesh: made-to-order timing, courier partners, free delivery over ৳999 and what happens if something goes wrong.'))

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Shipping</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Help · last updated December 2026</p>
      <h1 class="h-display" style="margin-top:10px">Shipping &amp; delivery</h1>
      <p class="page-lede">Everything is made after you order. Here is how long that takes across Bangladesh, what it costs, and who carries it.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <div style="max-width:70ch">
        <article class="prose">
          <div class="policy-note">
            <svg aria-hidden="true"><use href="#i-shield"/></svg>
            <span>This is a demonstration storefront - no parcel is actually dispatched. The details below describe how a live {{ $site->site_name }} store ships within Bangladesh.</span>
          </div>

          <h2 style="margin-top:26px">Made to order</h2>
          <p>
            Most pieces are finished after you order, because resin casts and candle batches do not keep indefinitely.
            That adds <strong>five to seven working days</strong> before dispatch. If a piece is already made and
            sitting on the shelf, the product page says so and it ships the next working day.
          </p>

          <h2>What it costs</h2>
          <ul>
            <li><strong>Free standard delivery</strong> on orders over ৳999.</li>
            <li><strong>৳60</strong> flat for standard delivery under ৳999.</li>
            <li><strong>৳140</strong> for express, only on pieces that are already made.</li>
            <li><strong>Free</strong> studio pickup{{ $site->address ? ' from '.$site->address : ' from the studio' }}.</li>
            <li><strong>৳40</strong> handling if you choose cash on delivery.</li>
          </ul>
          <p>
            All prices are in Bangladeshi Taka and include VAT at the applicable rate. Nothing is added after checkout.
          </p>

          <h2>How long it takes</h2>
          <div class="ship-table">
            <div class="ship-row"><span>Inside Dhaka</span><span>1–2 days after dispatch</span></div>
            <div class="ship-row"><span>Dhaka suburbs &amp; Gazipur</span><span>2–3 days after dispatch</span></div>
            <div class="ship-row"><span>Chattogram, Sylhet, Khulna, Rajshahi</span><span>3–5 days after dispatch</span></div>
            <div class="ship-row"><span>Rest of Bangladesh</span><span>4–7 days after dispatch</span></div>
            <div class="ship-row"><span>Studio pickup</span><span>Ready when we call you</span></div>
          </div>

          <h2>Who carries it</h2>
          <p>
            We ship with <strong>Pathao Courier, Steadfast, RedX</strong> or <strong>Sundarban Courier</strong>
            depending on your district. Every parcel is tracked. The courier calls the mobile number you gave us
            before delivery — please keep it switched on, because a rider will not make a second free trip.
          </p>

          <h2>Cash on delivery</h2>
          <p>
            Cash on delivery is available across most of Bangladesh for a ৳40 handling fee. Please have the exact
            amount ready. If a cash-on-delivery parcel is refused without cause, we may ask for prepayment on your
            next order.
          </p>

          <h2>Outside Bangladesh</h2>
          <p>
            Not yet. Customs paperwork and the drying times do not mix well. We are working on it.
          </p>

          <h2>If something goes wrong</h2>
          <p>
            Parcels do go missing, and resin does occasionally arrive cracked. Write to us within
            <strong>seven days</strong> of the expected date with a photo and we will remake or refund it, whichever
            you prefer. You do not need to prove anything.
          </p>

          <h2>Packaging</h2>
          <p>
            Kraft boxes, recycled tissue, paper tape and a hand-written note. No plastic, no bubble wrap. If a piece
            is fragile we nest it in shredded paper from the studio's own deliveries.
          </p>
        </article>

        @include('partials.policy-contact', ['site' => $site])
      </div>
    </div>
  </div>
@endsection
