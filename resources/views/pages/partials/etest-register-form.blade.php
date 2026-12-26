<form method="post" action="{{ route('student.register.store') }}" novalidate>
  @csrf
  <input type="hidden" name="_auth_form" value="register">
  <div class="form-hp" aria-hidden="true">
    <label for="website">Website</label>
    <input type="text" id="website" name="website" tabindex="-1" autocomplete="new-password">
  </div>
  <div class="form-row">
    <div class="form-group">
      <label for="first_name">Име <span class="req">*</span></label>
      <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required>
      @error('first_name')<p class="field-error">{{ $message }}</p>@enderror
    </div>
    <div class="form-group">
      <label for="last_name">Презиме <span class="req">*</span></label>
      <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required>
      @error('last_name')<p class="field-error">{{ $message }}</p>@enderror
    </div>
  </div>
  <div class="form-group">
    <label for="email">Е-пошта <span class="req">*</span></label>
    <input type="email" id="email" name="email" value="{{ old('_auth_form') === 'login' ? '' : old('email') }}" autocomplete="email" required>
    @if (old('_auth_form') !== 'login')
      @error('email')<p class="field-error">{{ $message }}</p>@enderror
    @endif
  </div>
  <div class="form-group">
    <label for="password">Лозинка <span class="req">*</span></label>
    <div class="password-field">
      <input type="password" id="password" name="password" autocomplete="new-password" required>
      <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Прикажи ја лозинката">Прикажи</button>
    </div>
    <p class="field-hint">Најмалку 8 карактери, со буква и број.</p>
    @if (old('_auth_form') !== 'login')
      @error('password')<p class="field-error">{{ $message }}</p>@enderror
    @endif
  </div>
  <div class="form-group">
    <label for="password_confirmation">Потврдете лозинка <span class="req">*</span></label>
    <div class="password-field">
      <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
      <button type="button" class="password-toggle" data-password-toggle="password_confirmation" aria-label="Прикажи ја потврдата на лозинката">Прикажи</button>
    </div>
  </div>
  <button type="submit" class="btn btn-primary btn-lg auth-submit">Креирај бесплатна сметка</button>
</form>
