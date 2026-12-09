<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="theme-color" content="#FBF6EF" />
  <title>{{ page_title('Sign in', 'Console') }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('assets/admin.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/admin-login.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/lockout.css') }}" />
</head>
<body class="login-body">
<div class="login-shell">
  <section class="login-brand">
    <div class="lb-top">
      <div class="lb-mark" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
          <path d="M12 12c0-3.9 2.4-6.6 6.6-6.6C18.6 9.3 16.2 12 12 12Z" opacity=".9"/>
          <path d="M12 12c0-3.9-2.4-6.6-6.6-6.6C5.4 9.3 7.8 12 12 12Z" opacity=".72"/>
          <path d="M12 12c3.9 0 6.6 2.4 6.6 6.6C14.7 18.6 12 16.2 12 12Z" opacity=".6"/>
          <circle cx="12" cy="12" r="1.9"/>
        </svg>
      </div>
      <div>
        <strong>{{ site()->site_name }}</strong>
        <span>Atelier Console</span>
      </div>
    </div>

    <div class="lb-mid">
      <div class="lb-eyebrow">Welcome back</div>
      <h1>Where your atelier<br>finds its rhythm.</h1>
      <p>Sign in to manage orders, makers and the small stories behind every handmade piece.</p>
    </div>

    <div class="lb-foot">
      <div><b>1,284</b><span>orders this week</span></div>
      <div><b>4.8%</b><span>conversion</span></div>
    </div>
  </section>

  <section class="login-panel">
    <div class="login-card">
      <div class="lc-mobile-mark">
        <div class="mm" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 12c0-3.9 2.4-6.6 6.6-6.6C18.6 9.3 16.2 12 12 12Z" opacity=".9"/>
            <path d="M12 12c0-3.9-2.4-6.6-6.6-6.6C5.4 9.3 7.8 12 12 12Z" opacity=".72"/>
            <path d="M12 12c3.9 0 6.6 2.4 6.6 6.6C14.7 18.6 12 16.2 12 12Z" opacity=".6"/>
            <circle cx="12" cy="12" r="1.9"/>
          </svg>
        </div>
        <b>{{ site()->site_name }}</b>
      </div>

      <div class="lc-head">
        <h2>Sign in</h2>
        <p>Use your {{ site()->site_name }} admin credentials.</p>
      </div>

      @if (session('lockout'))
        @include('partials.lockout')
      @elseif ($errors->any())
        <div class="login-error" role="alert">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.attempt') }}" class="login-form">
        @csrf
        <label class="lf">
          <span>Email address</span>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="you@handibloom.test" required autofocus autocomplete="email" />
        </label>
        <label class="lf">
          <span>Password</span>
          <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
        </label>
        <div class="lf-row">
          <label class="remember">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) />
            <span>Keep me signed in</span>
          </label>
          <span class="muted-link">Need help?</span>
        </div>
        <button type="submit" class="login-submit">
          Sign in to console
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </form>

      <div class="login-hint">
        <strong>Demo access</strong>
        <span>admin@handibloom.test · password</span>
      </div>

      <a class="back-store" href="{{ route('home') }}">← Back to storefront</a>
    </div>
  </section>
</div>
<script src="{{ asset('assets/lockout.js') }}"></script>
</body>
</html>
