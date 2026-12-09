@extends('layouts.app')

@section('title', page_title('Terms of service'))
@section('description', page_description('The terms that apply when you buy from {site} in Bangladesh: pricing in Taka, VAT, handmade variation, returns and the law that governs the sale.'))

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Terms</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Legal · last updated December 2026</p>
      <h1 class="h-display" style="margin-top:10px">Terms of service</h1>
      <p class="page-lede">The agreement between you and HandiBloom when you order. Plain language, and it holds up under Bangladeshi law.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <article class="prose" style="max-width:70ch">
        <div class="policy-note">
          <svg aria-hidden="true"><use href="#i-shield"/></svg>
          <span>This is a demonstration storefront. No payment is taken and no goods are shipped. The terms below describe how a live {{ $site->site_name }} store would trade in Bangladesh.</span>
        </div>

        <h2 style="margin-top:26px">1. Who you are dealing with</h2>
        <p>
          {{ $site->site_name }} is a studio store based at
          {{ $site->address ?: 'Dhaka, Bangladesh' }}. We trade as a sole proprietorship registered in Bangladesh;
          our Trade Licence, TIN and, where applicable, BIN (VAT registration number) are available on request and
          are shown on every invoice we issue.
        </p>

        <h2>2. When a contract is formed</h2>
        <p>
          Placing an order is an <strong>offer</strong> to buy. A binding contract is formed when we confirm the order —
          by the confirmation screen, by email, or by a call from the studio. Until then we may decline an order,
          and we will always say why. The common reasons:
        </p>
        <ul>
          <li>The piece has sold out — most of what we make is a run of twelve to thirty.</li>
          <li>The price was displayed in error.</li>
          <li>The delivery address is outside our courier network.</li>
          <li>We cannot reach you on the phone number given. A courier will not make a second trip for free.</li>
        </ul>

        <h2>3. Prices and VAT</h2>
        <p>
          All prices are shown in <strong>Bangladeshi Taka (৳)</strong> and are inclusive of VAT at the applicable rate.
          Delivery and any cash-on-delivery handling charge are shown at checkout before you confirm. We do not add
          charges afterwards, and we do not vary the price you were quoted because a courier's rate changed.
        </p>

        <h2>4. Payment</h2>
        <p>
          We accept mobile financial services (bKash, Nagad, Rocket), cards through a licensed payment gateway, and
          <strong>cash on delivery</strong> within our delivery areas. All online payments are processed by providers
          regulated under the <em>Bangladesh Payment and Settlement Systems Act, 2024</em>. We never see your PIN or
          OTP, and anyone who asks you for one while claiming to be us is not us.
        </p>

        <h2>5. Delivery</h2>
        <p>
          Every piece is made after you order, which adds five to seven working days before dispatch. Delivery is
          made through third-party couriers, normally within two to four working days inside Dhaka and three to seven
          days elsewhere in Bangladesh. Our <a href="{{ route('shipping') }}">shipping page</a> has the detail.
          If you refuse a cash-on-delivery parcel without cause, we may decline further cash-on-delivery orders.
        </p>

        <h2>6. Handmade variation</h2>
        <p>
          Every piece is made by hand. Colour, petal placement, resin tone and finish will vary between pieces and
          from the photographs. This variation is what you are buying — it is not a defect, and under the
          <em>Consumer Rights Protection Act, 2009</em> it does not give rise to a "goods not as described" claim.
          A genuine fault is a different matter and is covered in clause 8.
        </p>

        <h2>7. Design ownership</h2>
        <p>
          The designs, photographs, illustrations and text on this site belong to {{ $site->site_name }} and the
          individual makers, protected under the <em>Copyright Act, 2000</em> and the
          <em>Trade Marks Act, 2009</em>. You are welcome to share our images with credit. You may not resell the
          designs, pass them off as your own, or use them to train generative models.
        </p>

        <h2>8. Faulty goods and returns</h2>
        <p>
          If a piece arrives broken, faulty, or materially different from what you ordered, you are entitled under the
          <em>Consumer Rights Protection Act, 2009</em> to a repair, replacement or refund — and to compensation where
          the law provides for it. Tell us within seven days of delivery with a photograph and we will fix it without
          making you prove anything.
        </p>
        <p>
          Change-of-mind returns are a courtesy we offer beyond the legal minimum, governed by our
          <a href="{{ route('returns') }}">returns policy</a>, which forms part of these terms. For hygiene reasons
          earrings cannot be returned once the seal is broken.
        </p>

        <h2>9. Cancellation</h2>
        <p>
          You may cancel free of charge any time before we dispatch. Because most pieces are made to order, once
          production has begun we may keep the cost of materials already used — we will tell you the amount before
          proceeding.
        </p>

        <h2>10. Our responsibility to you</h2>
        <p>
          We are responsible for delivering what you ordered, in good condition, to the address you gave us. We are
          not responsible for indirect losses — a missed occasion, for instance. Where the law allows us to limit our
          liability, we cap it at the value of the order concerned. Nothing in these terms excludes liability that
          Bangladeshi law does not permit us to exclude, including for death, personal injury or fraud.
        </p>

        <h2>11. Your responsibility to us</h2>
        <p>
          Give us accurate contact details and a reachable phone number. Do not use the site to place fraudulent
          orders or to interfere with it — that would breach the <em>Cyber Security Act, 2023</em>.
        </p>

        <h2>12. Complaints</h2>
        <p>
          Write through the <a href="{{ route('contact') }}">contact form</a> first; a person replies within one
          working day. If we cannot resolve it, you may take the matter to the
          <strong>Directorate of National Consumer Rights Protection (DNCRP)</strong> under the
          <em>Consumer Rights Protection Act, 2009</em>.
        </p>

        <h2>13. Changes to these terms</h2>
        <p>
          We may update these terms. The version that applies to your order is the one live on the day you placed it,
          and we keep previous versions on file in case of a dispute.
        </p>

        <h2>14. Governing law</h2>
        <p>
          These terms are governed by the laws of the <strong>People's Republic of Bangladesh</strong>. Any dispute
          that cannot be settled between us falls to the competent courts of <strong>Dhaka</strong>, and you may also
          pursue the remedies available to you as a consumer under the <em>Consumer Rights Protection Act, 2009</em>.
        </p>

        <h2>15. Contact</h2>
        <p>
          Anything unclear here? Write to us and we will explain it in plainer Bangla or English, whichever you prefer.
        </p>
      </article>

      @include('partials.policy-contact', ['site' => $site])
    </div>
  </div>
@endsection
