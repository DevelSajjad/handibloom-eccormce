@extends('layouts.app')

@section('title', page_title('Sign in'))
@section('description', page_description('Sign in to your {site} account to see orders and saved pieces.'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/auth.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/lockout.css') }}" />
@endpush

@section('content')
  <section class="auth-stage">
    @include('auth.partials.visual', [
      'stamp' => 'A note from the studio',
      'headline' => 'Kept, like a pressed petal.',
      'note' => 'Orders and saved pieces, kept with your name.',
      'art' => 'art-earrings',
      'viewBox' => '0 0 240 268',
      'tint' => '#F8EFE9',
      'sign' => 'Indiranagar · pressed by hand',
    ])

    <div class="auth-card">
      @include('auth.partials.tabs', ['mode' => 'login'])

      <h1>Sign in</h1>
      <p class="auth-lede">Use the email you shopped with. We will take you back to your account.</p>

      <form class="auth-form" method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        @if (session('lockout'))
          @include('partials.lockout')
        @elseif ($errors->any())
          <div class="form-alert" role="alert">
            <svg aria-hidden="true"><use href="#i-shield"/></svg>
            <span>Check your email and password, then try again.</span>
          </div>
        @endif

        <div class="auth-fields">
          <div class="auth-field">
            <label for="email" class="field-label">Email</label>
            <input id="email" name="email" type="email" class="field" autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}" required autofocus />
            @unless (session('lockout'))
              @error('email')<p class="field-error">{{ $message }}</p>@enderror
            @endunless
          </div>
          <div class="auth-field">
            <label for="password" class="field-label">Password</label>
            <div class="auth-control">
              <input id="password" name="password" type="password" class="field" autocomplete="current-password" placeholder="Your password" required />
              <button type="button" class="auth-reveal" data-reveal="password" aria-label="Show password">Show</button>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
          </div>
        </div>

        <label class="auth-remember">
          <input type="checkbox" name="remember" value="1" @checked(old('remember')) />
          <span class="auth-toggle" aria-hidden="true"></span>
          <span>Keep me signed in on this device</span>
        </label>

        <button type="submit" class="btn btn-terra auth-submit">Sign in</button>
      </form>

      <p class="auth-foot">
        New here?
        <a href="{{ route('register') }}">Create an account</a>
      </p>
    </div>
  </section>
@endsection

@push('scripts')
  @include('auth.partials.script')
  <script src="{{ asset('assets/lockout.js') }}"></script>
@endpush
