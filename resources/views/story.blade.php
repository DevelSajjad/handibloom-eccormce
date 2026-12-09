@extends('layouts.app')

@section('title', page_title('Our story'))
@section('description', page_description('{site} began as a shared table in Bengaluru. Twelve makers, one obsession: things made slowly, by hand, in small runs.'))

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">Our Story</span>
    </nav>

    <section class="story-hero">
      <div>
        <p class="eyebrow">Since 2019</p>
        <h1 class="h-display" style="margin-top:12px">We started with one table and too many flowers.</h1>
        <p style="margin-top:18px;max-width:52ch;font-size:13.5px;line-height:1.8;color:var(--muted)">{{ site()->site_name }} is a small shop for things made by hand in India. It began with Rekha pressing flowers on a dining table in Indiranagar, and grew into a shared table: twelve makers, one studio in Bengaluru, and a rule that nothing leaves until it is good enough to give.</p>
        <div class="story-stats">
          <div><p class="story-stat-num">12</p><p class="story-stat-label">makers</p></div>
          <div><p class="story-stat-num">48k</p><p class="story-stat-label">pieces shipped</p></div>
          <div><p class="story-stat-num">4.8</p><p class="story-stat-label">average rating</p></div>
        </div>
      </div>
      <div class="story-figure" aria-hidden="true">
        <svg viewBox="0 0 240 268"><use href="#art-earrings"/></svg>
      </div>
    </section>

    <section class="prose story-prose">
      <h2 style="margin-top:0">Why we make slowly</h2>
      <p>Most of what you see in a shop is made in the thousands and priced for the shelf. We do the opposite. Resin is cast in batches of twelve. Candles are poured by hand, twenty at a time, because that is the number the wick table holds. Baskets are woven over four evenings.</p>
      <p>That means pieces sell out, and sometimes take a week to reach you. It also means every batch is slightly different, and every piece was looked at by a person before it was boxed. We think that trade is worth making.</p>

      <h2 id="process">How a piece gets made</h2>
      <div style="margin-top:8px">
        @foreach ([
          ['01', 'Gathered', 'Petals are pressed the morning they are picked. Eucalyptus, palm and sea glass are sourced from growers and beach clean-ups around Karnataka.'],
          ['02', 'Cast, poured or woven', 'Resin is poured in shallow domes and left to cure for three days. Candles are poured, wicked and cured for a week. Baskets are woven on a bamboo frame.'],
          ['03', 'Finished by hand', 'Edges are sanded, hooks are plated and checked, and every piece is weighed. Anything with a bubble near the surface does not go out.'],
          ['04', 'Packed in paper', 'Kraft boxes, recycled tissue, a hand-written note. No plastic, no plastic tape, nothing to throw away.'],
        ] as [$num, $title, $body])
          <div class="process-step">
            <span class="process-num">{{ $num }}</span>
            <div><h3>{{ $title }}</h3><p>{{ $body }}</p></div>
          </div>
        @endforeach
      </div>
    </section>

    <section id="makers" style="margin-top:56px;padding-top:32px;border-top:1px solid var(--line)">
      <p class="eyebrow">The shared table</p>
      <h2 class="h-section" style="margin-top:8px">Who makes it</h2>
      <p style="margin-top:8px;max-width:58ch;font-size:12.5px;line-height:1.8;color:var(--muted)">Three studios share the space and the shipping table. Each one keeps its own name, and its own shelf.</p>
      <div class="maker-grid">
        @foreach ($makers as $maker)
          <article class="maker-card">
            <div class="maker-avatar" aria-hidden="true">{{ $maker->initials }}</div>
            <h3>{{ $maker->name }}</h3>
            <p class="city">{{ $maker->city }} · since {{ $maker->since }}</p>
            <p>{{ $maker->note }}</p>
          </article>
        @endforeach
      </div>
    </section>

    <section style="margin-top:56px;padding-top:32px;border-top:1px solid var(--line)">
      <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:14px">
        <div>
          <p class="eyebrow">From the studio</p>
          <h2 class="h-section" style="margin-top:8px">Recent notes</h2>
        </div>
        <a href="{{ route('contact') }}" class="link-arrow">Say hello <svg style="height:14px;width:14px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
      </div>
      <div class="maker-grid" style="margin-top:22px">
        @foreach ($notes as $note)
          <article class="maker-card" style="background:var(--paper)">
            <p style="font-size:10px;letter-spacing:.18em;text-transform:uppercase;color:var(--terra)">{{ $note['d'] }}</p>
            <h3>{{ $note['t'] }}</h3>
            <p>{{ $note['b'] }}</p>
          </article>
        @endforeach
      </div>
    </section>

    <section style="margin-top:52px">
      <div class="promo">
        <div class="promo-media">
          <span class="promo-glow" aria-hidden="true"></span>
          <svg viewBox="0 0 200 200" aria-hidden="true"><use href="#art-wreath"/></svg>
        </div>
        <div class="promo-copy">
          <p class="eyebrow" style="color:rgba(95,122,106,.85)">Visit if you can</p>
          <h2 class="promo-title">The studio is<br /><span style="color:var(--sagedeep)">open Thu to Sat</span></h2>
          <p class="promo-body">Indiranagar, Bengaluru. Come see the batches on the drying racks, and take home a sample that did not quite make it.</p>
          <a href="{{ route('contact') }}" class="btn btn-sage" style="margin-top:26px">Get directions <svg style="height:15px;width:15px" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
      </div>
    </section>
  </div>
@endsection
