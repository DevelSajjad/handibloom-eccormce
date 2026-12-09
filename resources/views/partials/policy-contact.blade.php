{{--
  Studio contact card shown at the foot of the help + legal pages.
  Reads everything from Settings → Website so there is one source of truth.

  $site  App\Models\SiteSetting
--}}
@php
  $site = $site ?? \App\Models\SiteSetting::current();
  $wa = $site->whatsappUrl();
  $tel = $site->phone ? 'tel:'.preg_replace('/\D+/', '', $site->phone) : null;
@endphp
<aside class="policy-contact" aria-label="Studio contact details">
  <div class="policy-contact-head">
    <span class="policy-contact-ico" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
    </span>
    <div>
      <p class="policy-contact-title">Talk to the studio</p>
      <p class="policy-contact-note">A person answers, usually the same day.</p>
    </div>
  </div>

  <ul class="policy-contact-list">
    @if ($site->phone)
      <li>
        <span class="pc-label">Call</span>
        <a href="{{ $tel }}">{{ $site->phoneDisplay() }}</a>
      </li>
    @endif
    @if ($wa)
      <li>
        <span class="pc-label">WhatsApp</span>
        <a href="{{ $wa }}" target="_blank" rel="noopener">{{ $site->phoneDisplay() }}</a>
      </li>
    @endif
    @if ($site->email)
      <li>
        <span class="pc-label">Email</span>
        <a href="mailto:{{ $site->email }}">{{ $site->email }}</a>
      </li>
    @endif
    @if ($site->address)
      <li>
        <span class="pc-label">Studio</span>
        <span>{!! nl2br(e($site->address)) !!}@if ($site->hours)<br />{{ $site->hours }}@endif</span>
      </li>
    @endif
  </ul>

  <a href="{{ route('contact') }}" class="btn btn-ink btn-sm policy-contact-cta">Send a message</a>
</aside>
