@php
  $openOrders = \App\Models\Order::whereNotIn('status', \App\Models\Order::CLOSED_STATUSES)->count();
  $unreadMessages = \App\Models\ContactMessage::unread()->count();

  $nav = [
    'Workspace' => [
      ['label' => 'Overview', 'icon' => 'grid', 'route' => 'admin.dashboard', 'badge' => null],
      ['label' => 'Orders', 'icon' => 'receipt', 'route' => 'admin.orders', 'badge' => $openOrders ?: null],
      ['label' => 'Products', 'icon' => 'tag', 'route' => 'admin.products', 'badge' => null],
      ['label' => 'Categories', 'icon' => 'folder', 'route' => 'admin.categories', 'badge' => null],
      ['label' => 'Customers', 'icon' => 'users', 'route' => 'admin.customers', 'badge' => null],
      ['label' => 'Messages', 'icon' => 'mail', 'route' => 'admin.messages', 'badge' => $unreadMessages ?: null],
      ['label' => 'Promos', 'icon' => 'ticket', 'route' => 'admin.promos', 'badge' => null],
    ],
    'Studio' => [
      ['label' => 'Collections', 'icon' => 'layers', 'route' => null, 'badge' => null],
      ['label' => 'Slider', 'icon' => 'image', 'route' => 'admin.sliders', 'badge' => null],
      ['label' => 'Home Décor', 'icon' => 'sparkles', 'route' => 'admin.homePromos', 'badge' => null],
      ['label' => 'Real Moments', 'icon' => 'camera', 'route' => 'admin.gallery', 'badge' => null],
      ['label' => 'Makers', 'icon' => 'palette', 'route' => 'admin.makers', 'badge' => null],
      ['label' => 'Reviews', 'icon' => 'star', 'route' => 'admin.reviews', 'badge' => null],
    ],
    'Settings' => [
      ['label' => 'Website', 'icon' => 'globe', 'route' => 'admin.settings.website', 'badge' => null],
      ['label' => 'Courier', 'icon' => 'truck', 'route' => 'admin.settings.courier', 'badge' => null],
      ['label' => 'Delivery', 'icon' => 'box', 'route' => 'admin.settings.delivery', 'badge' => null],
      ['label' => 'Users', 'icon' => 'users', 'route' => 'admin.settings.users', 'badge' => null],
      ['label' => 'Roles & Permissions', 'icon' => 'shield', 'route' => 'admin.settings.roles', 'badge' => null],
    ],
  ];

  $settingsActive = collect($nav['Settings'])->contains(fn ($item) => $item['route'] && request()->routeIs($item['route']));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="theme-color" content="#FBF6EF" />
  <title>@yield('title', page_title('Atelier Console', 'Console'))</title>
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/admin.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-notifications.css') }}" />
  @stack('styles')
</head>
<body>
<div class="shell">
  {{-- ============ SIDEBAR ============ --}}
  <aside class="sidebar" id="sidebar" aria-label="Admin navigation">
    <div class="brand">
      <div class="brand-mark" aria-hidden="true">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 12c0-3.9 2.4-6.6 6.6-6.6C18.6 9.3 16.2 12 12 12Z" opacity=".9"/>
          <path d="M12 12c0-3.9-2.4-6.6-6.6-6.6C5.4 9.3 7.8 12 12 12Z" opacity=".72"/>
          <path d="M12 12c3.9 0 6.6 2.4 6.6 6.6C14.7 18.6 12 16.2 12 12Z" opacity=".6"/>
          <circle cx="12" cy="12" r="1.9"/>
        </svg>
      </div>
      <div class="brand-text">
        <strong>{{ site()->site_name }}</strong>
        <span>Atelier Admin</span>
      </div>
    </div>

    <div class="side-search">
      <svg class="s-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="text" id="sideSearch" placeholder="Search anything" aria-label="Search" />
      <kbd>⌘K</kbd>
    </div>

    <nav class="nav">
      @foreach ($nav as $group => $items)
        @php $isSettings = $group === 'Settings'; @endphp
        <div class="nav-group {{ $isSettings ? 'nav-group--collapsible' : '' }}" @if ($isSettings) data-collapsed="{{ $settingsActive ? 'false' : 'true' }}" @endif>
          @if ($isSettings)
            <button type="button" class="nav-title nav-title--toggle" id="settingsToggle" aria-expanded="{{ $settingsActive ? 'true' : 'false' }}" aria-controls="settingsItems">
              <span>{{ $group }}</span>
              <svg class="nav-caret" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="nav-sub" id="settingsItems">
          @else
            <div class="nav-title">{{ $group }}</div>
            <div class="nav-sub">
          @endif
          @foreach ($items as $item)
            @php $isActive = $item['route'] && request()->routeIs($item['route']); @endphp
            <a href="{{ $item['route'] ? route($item['route']) : '#' }}"
               class="nav-item {{ $isActive ? 'is-active' : '' }}"
               data-tip="{{ $item['label'] }}"
               @if ($item['route']) data-link="1" @endif>
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                @switch($item['icon'])
                  @case('grid')
                    <rect x="3" y="3" width="7" height="7" rx="1.6"/><rect x="14" y="3" width="7" height="7" rx="1.6"/><rect x="3" y="14" width="7" height="7" rx="1.6"/><rect x="14" y="14" width="7" height="7" rx="1.6"/>
                    @break
                  @case('receipt')
                    <path d="M5 3h14v18l-2.3-1.6L14.5 21l-2.5-1.6L9.5 21l-2.2-1.6L5 21Z"/><path d="M9 8h6M9 12h6"/>
                    @break
                  @case('tag')
                    <path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1.2"/>
                    @break
                  @case('users')
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    @break
                  @case('mail')
                    <rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/>
                    @break
                  @case('layers')
                    <path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 12 10 5 10-5M2 17l10 5 10-5"/>
                    @break
                  @case('palette')
                    <path d="M12 22a10 10 0 1 1 10-10c0 2.2-2 3.2-3.8 3.2H16a2 2 0 0 0-2 2c0 1 .6 1.4.6 2.6A2.2 2.2 0 0 1 12 22Z"/><circle cx="7.5" cy="11" r="1"/><circle cx="12" cy="7.5" r="1"/><circle cx="16.5" cy="11" r="1"/>
                    @break
                  @case('star')
                    <path d="m12 2.8 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.6 6.2 20.7l1.1-6.5L2.6 9.6l6.5-.9Z"/>
                    @break
                  @case('shield')
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>
                    @break
                  @case('image')
                    <rect x="3" y="3" width="18" height="18" rx="2.5"/><circle cx="8.5" cy="8.5" r="1.6"/><path d="m21 15.5-5-5L5 21"/>
                    @break
                  @case('folder')
                    <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>
                    @break
                  @case('ticket')
                    <path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><path d="M13 7v10M7 7v10" stroke-dasharray="2 3"/>
                    @break
                  @case('truck')
                    <path d="M1 6h13v11H3l-2-4Z"/><path d="M14 9h4l3 4v4h-7z"/><circle cx="6" cy="17" r="1.6"/><circle cx="17" cy="17" r="1.6"/>
                    @break
                  @case('sparkles')
                    <path d="m12 3 1.8 4.7L18.5 9.5l-4.7 1.8L12 16l-1.8-4.7L5.5 9.5l4.7-1.8Z"/><path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9Z"/>
                    @break
                  @case('camera')
                    <path d="M3 8a2 2 0 0 1 2-2h2l1.5-2h7l1.5 2h2a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/><circle cx="12" cy="13" r="3.2"/>
                    @break
                  @case('globe')
                    <circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 3 3.5 6 3.5 9s-1 6-3.5 9c-2.5-3-3.5-6-3.5-9s1-6 3.5-9"/>
                    @break
                  @case('box')
                    <path d="M21 8v8a2 2 0 0 1-1 1.7l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.7l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/>
                    @break
                @endswitch
              </svg>
              <span class="nav-label">{{ $item['label'] }}</span>
              @if ($item['badge'])
                <span class="nav-badge">{{ $item['badge'] }}</span>
              @endif
            </a>
          @endforeach
            </div>
        </div>
      @endforeach
    </nav>

    <div class="side-foot">
      <svg class="ring" viewBox="0 0 46 46" aria-hidden="true">
        <defs>
          <linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#E4B49F" />
            <stop offset="1" stop-color="#9FB7A4" />
          </linearGradient>
        </defs>
        <circle class="track" cx="23" cy="23" r="19" />
        <circle class="fill" cx="23" cy="23" r="19" stroke-dasharray="119.4" stroke-dashoffset="38.2" />
        <text x="23" y="27" text-anchor="middle">68%</text>
      </svg>
      <div class="user-meta">
        <strong>{{ auth()->user()?->name ?? 'Ayesha Rahman' }}</strong>
        <span>{{ auth()->user()?->getRoleNames()->first() ?? 'Studio Manager' }}</span>
      </div>
      <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="logout-btn" title="Log out" aria-label="Log out">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5M21 12H9"/></svg>
        </button>
      </form>
    </div>
  </aside>

  <button class="collapse-btn" id="collapseBtn" aria-label="Collapse sidebar">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
  </button>

  <div class="overlay" id="overlay"></div>

  {{-- ============ MAIN ============ --}}
  <main class="main">
    @yield('content')
  </main>
</div>

{{-- ============ COMMAND PALETTE ============ --}}
<div class="palette" id="palette" role="dialog" aria-modal="true" aria-label="Command menu">
  <div class="palette-box">
    <div class="palette-input">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
      <input type="text" id="paletteInput" placeholder="Search pages, orders, products…" />
      <kbd>esc</kbd>
    </div>
    <div class="palette-list" id="paletteList"></div>
  </div>
</div>

{{-- ============ TOAST ============ --}}
<div class="toast" id="toast" role="status" aria-live="polite">
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
  <span id="toastText">Saved</span>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('assets/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
