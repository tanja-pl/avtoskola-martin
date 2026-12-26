@extends('layouts.app')
@section('title', 'Најава — Автошкола Мартин')
@section('description', 'Најавете се на вашата сметка за е-тестови на Автошкола Мартин.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Најава</span></div>
    <h1>Најава за кандидати</h1>
    <p>Најавете се за да продолжите со вежбање на е-тестовите.</p>
  </div>
</div>

<section>
  <div class="container auth-wrap">
    <div class="contact-form-wrap auth-card">
      <h3>Добредојдовте назад</h3>
      <p>Внесете ја е-поштата и лозинката од вашата сметка.</p>
      <form method="post" action="{{ route('student.login.store') }}" novalidate>
        @csrf
        <div class="form-group">
          <label for="email">Е-пошта <span class="req">*</span></label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
          @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="form-group">
          <label for="password">Лозинка <span class="req">*</span></label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
          @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <div class="auth-row">
          <label class="auth-check">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
            <span>Задржи ме најавен</span>
          </label>
          <a href="{{ route('student.password.request') }}">Ја заборавив лозинката</a>
        </div>
        <button type="submit" class="btn btn-primary btn-lg auth-submit">Најави се</button>
      </form>
      <p class="auth-switch">Немате сметка? <a href="{{ route('etest') }}#registracija">Регистрирајте се</a></p>
    </div>
  </div>
</section>
@endsection
