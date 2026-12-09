@extends('layouts.app')

@section('title', page_title('Create an account'))
@section('description', page_description('Create a {site} account to keep your orders and details in one place.'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/auth.css') }}" />
@endpush

@section('content')
  <section class="auth-stage">
    @include('auth.partials.visual', [
      'stamp' => 'Leave your name',
      'headline' => 'A place at the table.',
      'note' => 'So we remember what you ordered, and where to send it.',
      'art' => 'art-wreath',
      'viewBox' => '0 0 200 200',
      'tint' => '#F1F3EC',
      'sign' => 'Bengaluru · made in small batches',
    ])

    <div class="auth-card">
      @include('auth.partials.tabs', ['mode' => 'register'])

      <h1>Create an account</h1>
      <p class="auth-lede">A name, an email and a password. That is all we keep.</p>

      <form class="auth-form" method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        @if ($errors->any())
          <div class="form-alert" role="alert">
            <svg aria-hidden="true"><use href="#i-shield"/></svg>
            <span>A few details need fixing before we can create the account.</span>
          </div>
        @endif

        <div class="auth-fields">
          <div class="auth-field">
            <label for="name" class="field-label">Full name</label>
            <input id="name" name="name" class="field" autocomplete="name" placeholder="First and last name" value="{{ old('name') }}" required autofocus />
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
          </div>
          <div class="auth-field">
            <label for="email" class="field-label">Email</label>
            <input id="email" name="email" type="email" class="field" autocomplete="email" placeholder="you@example.com" value="{{ old('email') }}" required />
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
          </div>
          <div class="auth-field">
            <label for="password" class="field-label">Password</label>
            <div class="auth-control">
              <input id="password" name="password" type="password" class="field" autocomplete="new-password" placeholder="At least 8 characters" required />
              <button type="button" class="auth-reveal" data-reveal="password" aria-label="Show password">Show</button>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
          </div>
          <div class="auth-field">
            <label for="password_confirmation" class="field-label">Confirm password</label>
            <div class="auth-control">
              <input id="password_confirmation" name="password_confirmation" type="password" class="field" autocomplete="new-password" placeholder="Type it once more" required />
              <button type="button" class="auth-reveal" data-reveal="password_confirmation" aria-label="Show password confirmation">Show</button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-terra auth-submit">Create account</button>
      </form>

      <p class="auth-foot">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
      </p>
    </div>
  </section>
@endsection

@push('scripts')
  @include('auth.partials.script')
@endpush
