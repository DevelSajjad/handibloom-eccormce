<nav class="auth-tabs {{ $mode === 'register' ? 'is-register' : '' }}" aria-label="Account">
  <a href="{{ route('login') }}" @class(['is-current' => $mode === 'login'])>Sign in</a>
  <a href="{{ route('register') }}" @class(['is-current' => $mode === 'register'])>Create account</a>
</nav>
