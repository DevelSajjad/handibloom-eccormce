@extends('layouts.app')

@section('title', page_title('Your profile'))
@section('description', page_description('Update the name, email, phone, photo and address on your {site} account.'))

@section('content')
  <div class="wrap" style="padding-top:24px">
    <nav aria-label="Breadcrumb" class="crumbs">
      <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
      <a href="{{ route('account') }}">Account</a><span aria-hidden="true">/</span>
      <span aria-current="page">Profile</span>
    </nav>

    <header class="page-head">
      <p class="eyebrow">Your details</p>
      <h1 class="h-display" style="margin-top:10px">Profile</h1>
      <p class="page-lede">Keep your name, email, phone, photo and address up to date. Orders are matched to your email, so they stay with you if you change it.</p>
    </header>

    <div class="prof-layout">
      <aside class="prof-side">
        <div class="prof-card">
          <span class="prof-avatar" aria-hidden="true" id="profAvatar"
                @if ($user->avatarUrl()) style="background-image:url('{{ $user->avatarUrl() }}')" @endif>
            <span class="prof-avatar-initials">{{ $user->initials() }}</span>
          </span>
          <p class="prof-name" id="profCardName">{{ $user->name }}</p>
          <p class="prof-email">{{ $user->email }}</p>

          <dl class="prof-facts">
            <div>
              <dt>Member since</dt>
              <dd>{{ optional($user->created_at)->format('M Y') }}</dd>
            </div>
            <div>
              <dt>Orders</dt>
              <dd>{{ $orderCount }}</dd>
            </div>
            <div>
              <dt>Phone</dt>
              <dd>{{ $user->phone ?: 'Not added' }}</dd>
            </div>
            <div>
              <dt>Address</dt>
              <dd class="prof-fact-address">{{ $user->addressLine() ?: 'Not added' }}</dd>
            </div>
          </dl>

          <a href="{{ route('account') }}" class="prof-back">
            <svg aria-hidden="true"><use href="#i-arrow-left"/></svg>
            Back to account
          </a>
        </div>
      </aside>

      <div class="prof-main">
        <form method="POST" action="{{ route('account.profile.update') }}" class="acct-panel prof-form" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          @if (session('profile_saved'))
            <div class="prof-alert is-good" role="status">
              <svg aria-hidden="true"><use href="#i-check"/></svg>
              <span>Profile updated.</span>
            </div>
          @endif

          @if ($errors->any())
            <div class="prof-alert is-bad" role="alert">
              <svg aria-hidden="true"><use href="#i-shield"/></svg>
              <span>Please check the highlighted fields.</span>
            </div>
          @endif

          {{-- ============ PHOTO ============ --}}
          <section class="prof-section">
            <div class="prof-section-head">
              <h2>Profile photo</h2>
              <p>A clear square photo works best. Shown only to you and the studio.</p>
            </div>

            <div class="prof-photo-row">
              <span class="prof-photo-preview {{ $user->avatarUrl() ? 'has-photo' : '' }}" id="photoPreview"
                    @if ($user->avatarUrl()) style="background-image:url('{{ $user->avatarUrl() }}')" @endif>
                <span class="prof-photo-initials">{{ $user->initials() }}</span>
              </span>

              <div class="prof-photo-actions">
                <div class="prof-photo-buttons">
                  <label class="btn btn-soft btn-sm prof-photo-pick" for="avatarInput">
                    <svg aria-hidden="true"><use href="#i-camera"/></svg>
                    <span id="photoPickLabel">{{ $user->avatarUrl() ? 'Change photo' : 'Upload photo' }}</span>
                  </label>
                  <input type="file" id="avatarInput" name="avatar" accept="image/png,image/jpeg,image/webp" hidden />

                  <button type="button" class="btn btn-ghost btn-sm" id="photoRemoveBtn"
                          @if (! $user->avatarUrl()) hidden @endif>Remove</button>
                </div>

                <p class="prof-hint">JPG, PNG or WebP · square 1:1 · at least 400×400px · under 2 MB.</p>
                <p class="prof-photo-name" id="photoFileName" hidden></p>
                <input type="hidden" name="remove_avatar" id="removeAvatarInput" value="0" />
                @error('avatar')<p class="field-error">{{ $message }}</p>@enderror
              </div>
            </div>
          </section>

          <section class="prof-section">
            <div class="prof-section-head">
              <h2>The basics</h2>
              <p>How we address you and reach you about an order.</p>
            </div>

            <div class="prof-grid">
              <label class="prof-field">
                <span class="field-label">Full name</span>
                <input type="text" name="name" id="profName" class="field" maxlength="80" required
                       value="{{ old('name', $user->name) }}" autocomplete="name" />
                @error('name')<p class="field-error">{{ $message }}</p>@enderror
              </label>

              <label class="prof-field">
                <span class="field-label">Email</span>
                <input type="email" name="email" class="field" maxlength="255" required
                       value="{{ old('email', $user->email) }}" autocomplete="email" />
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
              </label>

              <label class="prof-field span-2">
                <span class="field-label">Phone</span>
                <input type="tel" name="phone" id="profPhone" class="field" inputmode="numeric" maxlength="11"
                       value="{{ old('phone', $user->phone) }}" autocomplete="tel"
                       placeholder="01712 345678" />
                <span class="prof-hint">Bangladeshi mobile — 11 digits, starting 013 to 019. Used by the courier.</span>
                @error('phone')<p class="field-error">{{ $message }}</p>@enderror
              </label>
            </div>
          </section>

          {{-- ============ ADDRESS ============ --}}
          <section class="prof-section">
            <div class="prof-section-head">
              <h2>Delivery address</h2>
              <p>Where your parcels go. We prefill checkout with this address.</p>
            </div>

            <div class="prof-grid">
              <label class="prof-field span-2">
                <span class="field-label">Street address</span>
                <textarea name="address" class="field prof-textarea" rows="3" maxlength="400"
                          placeholder="House 24, Road 11, Banani" autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
                @error('address')<p class="field-error">{{ $message }}</p>@enderror
              </label>

              <label class="prof-field">
                <span class="field-label">City / district</span>
                <input type="text" name="city" class="field" maxlength="80"
                       value="{{ old('city', $user->city) }}" placeholder="Dhaka" autocomplete="address-level2" />
                @error('city')<p class="field-error">{{ $message }}</p>@enderror
              </label>

              <label class="prof-field">
                <span class="field-label">Postcode</span>
                <input type="text" name="postcode" id="profPostcode" class="field" inputmode="numeric" maxlength="4"
                       value="{{ old('postcode', $user->postcode) }}" placeholder="1213" autocomplete="postal-code" />
                <span class="prof-hint">4 digits.</span>
                @error('postcode')<p class="field-error">{{ $message }}</p>@enderror
              </label>
            </div>
          </section>

          <section class="prof-section">
            <div class="prof-section-head">
              <h2>Password</h2>
              <p>Leave these blank to keep your current password.</p>
            </div>

            <div class="prof-grid">
              <label class="prof-field span-2">
                <span class="field-label">Current password</span>
                <input type="password" name="current_password" class="field" autocomplete="current-password"
                       placeholder="Only if you are changing it" />
                @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
              </label>

              <label class="prof-field">
                <span class="field-label">New password</span>
                <input type="password" name="password" class="field" autocomplete="new-password"
                       placeholder="At least 8 characters" />
                @error('password')<p class="field-error">{{ $message }}</p>@enderror
              </label>

              <label class="prof-field">
                <span class="field-label">Confirm new password</span>
                <input type="password" name="password_confirmation" class="field" autocomplete="new-password"
                       placeholder="Repeat it" />
              </label>
            </div>
          </section>

          <footer class="prof-foot">
            <a href="{{ route('account') }}" class="btn btn-ghost btn-sm">Cancel</a>
            <button type="submit" class="btn btn-ink">Save changes</button>
          </footer>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    $(function () {
      /* digits-only fields */
      $('#profPhone').on('input', function () {
        this.value = String(this.value).replace(/\D/g, '').slice(0, 11);
      });
      $('#profPostcode').on('input', function () {
        this.value = String(this.value).replace(/\D/g, '').slice(0, 4);
      });

      /* live mirror of the name in the sidebar */
      $('#profName').on('input', function () {
        var name = this.value.trim();
        $('#profCardName').text(name || 'Your name');
        var parts = name.split(/\s+/).filter(Boolean);
        var initials = ((parts[0] || '')[0] || '') + ((parts[1] || '')[0] || '');
        $('.prof-photo-initials, .prof-avatar-initials').text(initials.toUpperCase() || 'A');
      });

      /* photo picker with a live preview */
      var $input = $('#avatarInput');
      var $preview = $('#photoPreview');
      var $remove = $('#photoRemoveBtn');
      var $name = $('#photoFileName');
      var $removeFlag = $('#removeAvatarInput');
      var $pickLabel = $('#photoPickLabel');
      var objectUrl = null;

      $input.on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;

        if (!/^image\/(png|jpe?g|webp)$/.test(file.type)) {
          window.HBUI.toast('Use a JPG, PNG or WebP image.');
          this.value = '';
          return;
        }
        if (file.size > 2 * 1024 * 1024) {
          window.HBUI.toast('Keep the photo under 2 MB.');
          this.value = '';
          return;
        }

        if (objectUrl) URL.revokeObjectURL(objectUrl);
        objectUrl = URL.createObjectURL(file);
        $preview.css('background-image', 'url("' + objectUrl + '")').addClass('has-photo');
        $remove.prop('hidden', false);
        $removeFlag.val('0');
        $pickLabel.text('Change photo');
        $name.text(file.name).prop('hidden', false);
      });

      $remove.on('click', function () {
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
        $input.val('');
        $preview.css('background-image', '').removeClass('has-photo');
        $(this).prop('hidden', true);
        $removeFlag.val('1');
        $pickLabel.text('Upload photo');
        $name.prop('hidden', true).text('');
      });
    });
  </script>
@endpush
