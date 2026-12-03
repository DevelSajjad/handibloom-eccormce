<aside class="auth-sheet">
  <div class="auth-paper">
    <p class="auth-stamp">{{ $stamp }}</p>

    <div class="auth-mount">
      <div class="auth-specimen" style="background: {{ $tint }}">
        <svg class="auth-piece" viewBox="{{ $viewBox }}" aria-hidden="true">
          <use href="#{{ $art }}" />
        </svg>
        <span class="auth-seal" aria-hidden="true">
          <svg><use href="#logo-mark"/></svg>
        </span>
      </div>
      <svg class="auth-sprig" viewBox="0 0 200 140" aria-hidden="true">
        <g stroke="#C9A46B" fill="none" stroke-width="1.3">
          <path d="M10 126c34-24 54-52 90-68"/>
          <path d="M66 92c18-8 30-20 40-36"/>
          <path d="M112 58c12 2 22 2 32-2"/>
        </g>
        <g fill="#D7B589">
          <circle cx="102" cy="56" r="6.5"/>
          <circle cx="120" cy="42" r="4.4"/>
          <circle cx="86" cy="74" r="4.8"/>
          <circle cx="138" cy="58" r="5.2"/>
          <circle cx="124" cy="78" r="3.4"/>
        </g>
      </svg>
    </div>

    <p class="auth-headline">{{ $headline }}</p>
    <p class="auth-sheet-note">{{ $note }}</p>
    <p class="auth-signoff">{{ $sign }}</p>
  </div>
</aside>
