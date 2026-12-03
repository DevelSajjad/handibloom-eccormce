@extends('layouts.app')

@section('title', 'FAQ — HandiBloom')
@section('description', 'Answers about handmade variation, order timing, gifting, care and the studio.')

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">FAQ</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Help</p>
      <h1 class="h-display" style="margin-top:10px">Frequently asked</h1>
      <p class="page-lede">The questions that actually land in the inbox, answered properly.</p>
    </header>

    <div class="policy-layout">
      @include('partials.policy-nav')

      <div style="max-width:76ch">
        <div class="faq-list">
          @foreach ($groups as $gi => $group)
            <h2 class="h-section" style="margin-top:{{ $gi === 0 ? '0' : '34px' }};margin-bottom:6px">{{ $group['title'] }}</h2>
            @foreach ($group['items'] as $item)
              <div class="faq-item">
                <button type="button" class="faq-q" aria-expanded="false"><span>{{ $item['q'] }}</span>
                  <svg class="acc-icon" aria-hidden="true"><use href="#i-plus"/></svg></button>
                <div class="faq-a"><div><p class="faq-body">{{ $item['a'] }}</p></div></div>
              </div>
            @endforeach
          @endforeach
        </div>

        <div class="policy-cta">
          <div>
            <p style="font-size:13px;font-weight:500">Still stuck?</p>
            <p style="margin-top:4px;font-size:11.5px;color:var(--muted)">A person, not a bot. Usually within a few hours.</p>
          </div>
          <a href="{{ route('contact') }}" class="btn btn-ink btn-sm">Ask us directly</a>
        </div>
      </div>
    </div>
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
