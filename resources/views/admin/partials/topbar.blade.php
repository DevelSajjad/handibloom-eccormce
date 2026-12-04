@php
  $kicker = $kicker ?? '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Console';
  $title = $title ?? 'Atelier';
  $accent = $accent ?? '';
  $primary = $primary ?? '';
  $account = auth()->user();
  $initials = $account
      ? strtoupper(collect(explode(' ', trim($account->name)))->filter()->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''))
      : 'AR';
@endphp
<header class="topbar">
  <button class="menu-btn" id="menuBtn" aria-label="Open menu">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
  </button>

  <div class="crumbs">
    <div class="kicker">{!! $kicker !!}</div>
    <h1>{{ $title }} @if ($accent)<span>{{ $accent }}</span>@endif</h1>
  </div>

  <div class="topbar-actions">
    <button class="icon-btn" id="paletteOpen" aria-label="Search">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
    </button>
    <button class="icon-btn" id="bellBtn" aria-label="Notifications">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
      <span class="dot"></span>
    </button>
    {!! $primary !!}
    <div class="avatar" role="img" aria-label="{{ $account?->name ?? 'Account' }}">{{ $initials }}</div>
  </div>
</header>
