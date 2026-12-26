@extends('layouts.app')
@section('title', 'Нова лозинка — Автошкола Мартин')
@section('description', 'Поставете нова лозинка за вашата сметка.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Лозинка</span></div>
    <h1>Нова лозинка</h1>
    <p>Изберете нова лозинка за вашата сметка.</p>
  </div>
</div>

<section>
  <div class="container auth-wrap">
    <div class="contact-form-wrap auth-card">
      <h3>Поставете нова лозинка</h3>
      <p>Лозинката треба да има најмалку 8 карактери, со буква и број.</p>
      <form method="post" action="{{ route('student.password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group">
          <label for="email">Е-пошта <span class="req">*</span></label>
          <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
          @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label for="password">Нова лозинка <span class="req">*</span></label>
          <input type="password" id="password" name="password" autocomplete="new-password" required>
          @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label for="password_confirmation">Потврдете лозинка <span class="req">*</span></label>
          <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-lg auth-submit">Зачувај лозинка</button>
      </form>
    </div>
  </div>
</section>
@endsection
