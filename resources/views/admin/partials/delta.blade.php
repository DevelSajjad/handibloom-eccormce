@if ($value !== null)
  <span class="delta {{ $value >= 0 ? 'up' : 'down' }}">
    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $value >= 0 ? 'M7 17 17 7M9 7h8v8' : 'M7 7l10 10M17 7v10H7' }}"/></svg>
    {{ number_format(abs($value), 1) }}%
  </span>
@endif
