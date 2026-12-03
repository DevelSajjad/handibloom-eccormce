@extends('layouts.app')

@section('title', 'Privacy policy — HandiBloom')
@section('description', 'What HandiBloom collects, what it never does with it, and how to have it deleted.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Privacy</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Legal · last updated May 2026</p>
      <h1 class="h-display" style="margin-top:10px">Privacy policy</h1>
      <p class="page-lede">Short, because we collect very little. This is a demo storefront.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <article class="prose" style="max-width:70ch">
        <div class="policy-note">
          <svg aria-hidden="true"><use href="#i-shield"/></svg>
          <span>This site is a demonstration built on Laravel. Orders, cart and wishlist live in your session on this server. No payment is ever taken.</span>
        </div>

        <h2 style="margin-top:26px">What we would collect</h2>
        <p>On a real store, we would keep your name, email, phone and delivery address so we can send an order. We would keep order records for tax purposes, and nothing else. We would not buy lists, rent your details or sell them to anyone, in any format, ever.</p>

        <h2>What we would never do</h2>
        <ul>
          <li>Sell or share your details with advertisers.</li>
          <li>Send marketing unless you ticked the box yourself.</li>
          <li>Store card numbers. Payments would go through a PCI-compliant gateway.</li>
          <li>Track you across other websites.</li>
        </ul>

        <h2>Cookies</h2>
        <p>The demo uses a session cookie so your cart and wishlist survive a reload. There are no advertising cookies and no third-party trackers. Fonts are loaded from Google Fonts, which sees the request but not who you are.</p>

        <h2>Your rights</h2>
        <p>You can ask to see, correct or delete anything we hold about you. On the real store that would be one email to <a href="{{ route('contact') }}">the studio</a>, and we would act on it within seven days without asking why.</p>

        <h2>Retention</h2>
        <p>Order records are kept for seven years because Indian tax law requires it. Everything else — marketing preferences, browsing-related data — is deleted after two years of inactivity.</p>

        <h2>Contact</h2>
        <p>Questions about any of this go to the same inbox as everything else: the <a href="{{ route('contact') }}">contact form</a>. A person reads it.</p>
      </article>
    </div>
  </div>
@endsection
