@php
  $kicker = $kicker ?? '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v20M2 12h20"/></svg> Console';
  $title = $title ?? 'Atelier';
  $accent = $accent ?? '';
  $primary = $primary ?? '';
  $account = auth()->user();
  $initials = $account
      ? strtoupper(collect(explode(' ', trim($account->name)))->filter()->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode(''))
      : 'AR';

  $notifUnread = \App\Models\AdminNotification::unreadCount();
  $notifItems = \App\Models\AdminNotification::query()->latest('id')->limit(12)->get();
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

    {{-- ============ NOTIFICATIONS ============ --}}
    <div class="notif {{ $notifUnread ? 'has-unread' : '' }}" id="notif"
         data-unread="{{ $notifUnread }}"
         data-url="{{ route('admin.notifications') }}"
         data-url-readall="{{ route('admin.notifications.readAll') }}">
      <button class="notif-bell" id="bellBtn" type="button" aria-expanded="false" aria-controls="notifPanel" aria-label="Notifications{{ $notifUnread ? ' ('.$notifUnread.' unread)' : '' }}">
        <span class="notif-pulse" aria-hidden="true"></span>
        <span class="notif-spark" aria-hidden="true"></span>
        <svg class="notif-glyph" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
          <path d="M13.7 21a2 2 0 0 1-3.4 0"/>
        </svg>
        <span class="notif-badge" id="notifBadge" @if (! $notifUnread) hidden @endif>{{ $notifUnread > 99 ? '99+' : $notifUnread }}</span>
      </button>

      <div class="notif-panel" id="notifPanel" role="dialog" aria-label="Notifications" aria-hidden="true">
        <header class="notif-head">
          <div class="notif-head-text">
            <h2>Notifications</h2>
            <span class="notif-unread-chip" id="notifUnreadChip" @if (! $notifUnread) hidden @endif>{{ $notifUnread }} new</span>
          </div>
          <button type="button" class="notif-markall" id="notifMarkAll">Mark all read</button>
        </header>

        <div class="notif-filters" id="notifFilters" role="tablist" aria-label="Filter notifications">
          <button type="button" class="notif-filter is-active" data-filter="all" role="tab" aria-selected="true">All</button>
          <button type="button" class="notif-filter" data-filter="order" role="tab" aria-selected="false">Orders</button>
          <button type="button" class="notif-filter" data-filter="contact" role="tab" aria-selected="false">Messages</button>
          <button type="button" class="notif-filter" data-filter="customer" role="tab" aria-selected="false">Customers</button>
        </div>

        <div class="notif-list" id="notifList">
          @forelse ($notifItems as $n)
            <a class="notif-item {{ $n->isUnread() ? 'is-unread' : '' }}"
               href="{{ route('admin.notifications.open', $n) }}"
               data-type="{{ $n->type }}" data-id="{{ $n->id }}">
              <span class="notif-ico t-{{ $n->type }}" aria-hidden="true">
                @switch($n->type)
                  @case('order')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8v8a2 2 0 0 1-1 1.7l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.7l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>
                    @break
                  @case('contact')
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>
                    @break
                  @default
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg>
                @endswitch
              </span>
              <span class="notif-main">
                <span class="notif-title">{{ $n->title }}</span>
                @if ($n->body)<span class="notif-body">{{ $n->body }}</span>@endif
                <span class="notif-meta">
                  <time datetime="{{ optional($n->created_at)->toIso8601String() }}">{{ $n->created_at?->diffForHumans() }}</time>
                  @if ($n->isUnread())<span class="notif-dot" aria-label="Unread"></span>@endif
                </span>
              </span>
              <svg class="notif-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
            </a>
          @empty
            <div class="notif-empty">
              <span class="notif-empty-ico" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
              </span>
              <p class="notif-empty-title">All quiet</p>
              <p class="notif-empty-note">Orders, messages and new customers will appear here.</p>
            </div>
          @endforelse
        </div>

        <footer class="notif-foot">
          <span>Newest first</span>
          <a href="{{ route('admin.messages') }}">Open inbox</a>
        </footer>
      </div>
    </div>

    {!! $primary !!}
    <div class="avatar" role="img" aria-label="{{ $account?->name ?? 'Account' }}">{{ $initials }}</div>
  </div>
</header>
