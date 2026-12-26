<form method="post" action="{{ route('student.login.store') }}" novalidate>
  @csrf
  <input type="hidden" name="_auth_form" value="login">
  <div class="form-group">
    <label for="login_email">Е-пошта <span class="req">*</span></label>
    <input type="email" id="login_email" name="email" value="{{ old('_auth_form') === 'login' ? old('email') : '' }}" autocomplete="username" required>
    @if (old('_auth_form') === 'login')
      @error('email')<p class="field-error">{{ $message }}</p>@enderror
    @endif
  </div>
  <div class="form-group">
    <label for="login_password">Лозинка <span class="req">*</span></label>
    <div class="password-field">
      <input type="password" id="login_password" name="password" autocomplete="current-password" required>
      <button type="button" class="password-toggle" data-password-toggle="login_password" aria-label="Прикажи ја лозинката">Прикажи</button>
    </div>
    @if (old('_auth_form') === 'login')
      @error('password')<p class="field-error">{{ $message }}</p>@enderror
    @endif
  </div>
  <div class="auth-row">
    <label class="auth-check">
      <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
      <span>Задржи ме најавен</span>
    </label>
    <a href="{{ route('student.password.request') }}">Ја заборавив лозинката</a>
  </div>
  <button type="submit" class="btn btn-primary btn-lg auth-submit">Најави се и продолжи</button>
</form>
