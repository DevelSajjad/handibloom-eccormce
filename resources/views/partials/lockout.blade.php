@if (session('lockout'))
  @php $lockSeconds = max(1, (int) (session('lockout.seconds') ?? 300)); @endphp
  <div class="lockout" id="lockout" data-seconds="{{ $lockSeconds }}" role="status" aria-live="polite">
    <div class="lockout-badge" aria-hidden="true">
      <span class="lockout-halo"></span>
      <span class="lockout-orbit"></span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
        <rect x="4" y="10.5" width="16" height="10" rx="2.5"/>
        <path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/>
        <circle cx="12" cy="15.6" r="1.25" fill="currentColor" stroke="none"/>
      </svg>
    </div>
    <h3 class="lockout-title">A little breather</h3>
    <p class="lockout-sub">Too many tries — we&rsquo;ve paused sign-in for a moment to keep your account safe.</p>
    <div class="lockout-time">
      <b id="lockoutClock" aria-hidden="true">05:00</b>
      <span id="lockoutHint">until you can try again</span>
    </div>
    <div class="lockout-bar"><i id="lockoutBar"></i></div>
    <p class="lockout-ready">You&rsquo;re all set — try again now.</p>
  </div>
@endif
