@extends('layouts.app')

@section('title', page_title('Privacy policy'))
@section('description', page_description('What {site} collects, why, how long we keep it, and how to have it corrected or deleted under Bangladeshi law.'))

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Privacy</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Legal · last updated December 2026</p>
      <h1 class="h-display" style="margin-top:10px">Privacy policy</h1>
      <p class="page-lede">What we collect, why we collect it, and how to make us stop. Written for customers in Bangladesh.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <article class="prose" style="max-width:70ch">
        <div class="policy-note">
          <svg aria-hidden="true"><use href="#i-shield"/></svg>
          <span>This site is a demonstration store built on Laravel. Cart, wishlist and orders are held in your session on this server, and no payment is ever taken. The policy below describes how a live {{ $site->site_name }} store would handle your data in Bangladesh.</span>
        </div>

        <h2 style="margin-top:26px">1. Who we are</h2>
        <p>
          {{ $site->site_name }} is a small studio store operated from
          {{ $site->address ?: 'Dhaka, Bangladesh' }}. For the purposes of this policy we are the
          <strong>data controller</strong>: we decide what is collected and what happens to it.
        </p>
        <p>
          Bangladesh does not yet have a single comprehensive data protection statute in force. We therefore treat the
          <em>Personal Data Protection Ordinance</em> (in its current draft form) and the
          <em>Digital Security Act, 2018</em> / <em>Cyber Security Act, 2023</em> as our baseline, alongside the
          consumer protections in the <em>Consumer Rights Protection Act, 2009</em>. Where those laws give you a right,
          we honour it whether or not a regulator is watching.
        </p>

        <h2>2. What we collect</h2>
        <p>Only what an order actually needs:</p>
        <ul>
          <li><strong>Your name</strong> — so the courier knows who to hand the parcel to.</li>
          <li><strong>Mobile number</strong> — the courier calls before delivery, and we call if there is a problem. This is the single most important field on a Bangladeshi order.</li>
          <li><strong>Delivery address</strong> — house, road, area, district, and any landmark that helps a rider find you.</li>
          <li><strong>Email address</strong> — optional, used only for the order confirmation.</li>
          <li><strong>Order details</strong> — what you bought, what you paid, and the date.</li>
          <li><strong>Account credentials</strong> — if you create an account, your email and a hashed password. We never see the password itself.</li>
        </ul>
        <p>
          We do <strong>not</strong> collect your National ID (NID), date of birth, religion, gender, or any
          sensitive personal data. We do not ask for them at checkout and do not want them by email either.
        </p>

        <h2>3. What we never do</h2>
        <ul>
          <li>Sell, rent or trade your details to anyone.</li>
          <li>Store card numbers, bKash PINs, Nagad PINs or OTPs. Mobile wallet and card payments are handled entirely by the payment provider; we only ever receive a confirmation and the last four digits.</li>
          <li>Send marketing SMS or email unless you asked for it. Under the <em>Bangladesh Telecommunication Regulation Act, 2001</em> and BTRC directives, unsolicited commercial messaging is restricted — you can reply <strong>STOP</strong> to any message and it stops immediately.</li>
          <li>Track you across other websites, or buy advertising profiles about you.</li>
        </ul>

        <h2>4. Why we are allowed to hold it</h2>
        <p>
          Because you asked us to deliver something. Processing your name, phone and address is necessary to perform
          the contract between us — the order you placed. Keeping the order record afterwards is necessary to comply
          with Bangladeshi tax and company law. Anything beyond that (a newsletter, say) is opt-in and can be withdrawn
          at any time.
        </p>

        <h2>5. Who else sees it</h2>
        <p>Three kinds of people, and only for the length of the job:</p>
        <ul>
          <li><strong>Courier partners</strong> (for example Pathao, Steadfast, RedX or Sundarban) receive your name, phone and address so they can deliver the parcel.</li>
          <li><strong>Payment providers</strong> — bKash, Nagad, Rocket or a card gateway — receive the amount and a reference, not your full details.</li>
          <li><strong>Our hosting provider</strong>, whose servers hold the database. Access is restricted to staff who need it.</li>
        </ul>
        <p>
          We do not transfer your data to a country that has weaker protections than Bangladesh without telling you
          first, and we never share it with a government body unless we are legally compelled to and have checked that
          the request is valid.
        </p>

        <h2>6. Cookies</h2>
        <p>
          The store sets one essential session cookie so your cart and wishlist survive a page reload. There are no
          advertising cookies and no third-party trackers. Web fonts are loaded from Google Fonts, which sees that a
          browser requested a file but not who you are. If we ever add analytics, this section will say so before it
          goes live, and you will be able to refuse.
        </p>

        <h2>7. How long we keep it</h2>
        <ul>
          <li><strong>Order and payment records</strong> — six years, because the <em>Value Added Tax and Supplementary Duty Act, 2012</em> and the <em>Income Tax Act, 2023</em> require business records to be kept and produced on demand.</li>
          <li><strong>Account details</strong> — while your account is open, then up to two years of inactivity before deletion.</li>
          <li><strong>Marketing preferences and contact form messages</strong> — two years.</li>
          <li><strong>Abandoned carts</strong> — cleared with your session, never archived.</li>
        </ul>

        <h2>8. Your rights</h2>
        <p>You can ask us to:</p>
        <ul>
          <li><strong>See</strong> everything we hold about you, in plain language.</li>
          <li><strong>Correct</strong> anything wrong — a misspelt name, an old address.</li>
          <li><strong>Delete</strong> anything we are not legally required to keep. Order records needed for tax stay; everything else goes.</li>
          <li><strong>Withdraw consent</strong> for marketing, at any time, without giving a reason.</li>
          <li><strong>Object</strong> to a particular use, and get a straight answer about it.</li>
        </ul>
        <p>
          Write to <a href="{{ route('contact') }}">the studio</a>@if ($site->email) or email
          <a href="mailto:{{ $site->email }}">{{ $site->email }}</a>@endif. We respond within <strong>seven working days</strong>
          and will never ask you to justify the request. There is no fee.
        </p>

        <h2>9. If we get it wrong</h2>
        <p>
          Tell us first — most things are fixable in a day. If you are not satisfied, you may complain to the
          <strong>Directorate of National Consumer Rights Protection (DNCRP)</strong> under the
          <em>Consumer Rights Protection Act, 2009</em>, or to the Bangladesh Computer Council / Cyber Police Centre
          where the issue concerns the security of your data.
        </p>

        <h2>10. Security</h2>
        <p>
          Passwords are hashed with bcrypt and cannot be read back. The site runs over HTTPS so your details are
          encrypted in transit. Payment credentials never touch our servers. If a breach ever exposed your data, we
          would tell you what was taken and when, without waiting to be asked.
        </p>

        <h2>11. Children</h2>
        <p>
          The store is intended for adults. We do not knowingly collect data from anyone under 18, and a parent or
          guardian can ask us to remove a child's details at any time.
        </p>

        <h2>12. Changes to this policy</h2>
        <p>
          If this policy changes in a way that affects you, we will note the new date at the top and, for anything
          significant, tell account holders by email before it takes effect. The version live on the day you ordered
          is the one that applies to that order.
        </p>

        <h2>13. Contact</h2>
        <p>
          Questions, requests and complaints all go to the same place. A person reads it, not a bot.
        </p>
      </article>

      @include('partials.policy-contact', ['site' => $site])
    </div>
  </div>
@endsection
