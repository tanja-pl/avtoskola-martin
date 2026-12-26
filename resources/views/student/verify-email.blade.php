@extends('layouts.app')
@section('title', 'Потврда на е-пошта — Автошкола Мартин')
@section('description', 'Потврдете ја е-поштата за да пристапите до е-тестовите.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Потврда</span></div>
    <h1>Потврдете ја е-поштата</h1>
    <p>Испративме линк за потврда. Линкот истекува за 60 минути.</p>
  </div>
</div>

<section>
  <div class="container auth-wrap">
    <div class="contact-form-wrap auth-card">
      <h3>Проверете го сандачето</h3>
      <p>
        @if ($email)
          Испративме порака на <strong>{{ $email }}</strong>. Отворете го линкот за да ја активирате сметката.
        @else
          Отворете го линкот од пораката што ја добивте, или побарајте нов линк подолу.
        @endif
      </p>
      <form method="post" action="{{ route('verification.send') }}">
        @csrf
        @guest
          <div class="form-group">
            <label for="email">Е-пошта <span class="req">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
          </div>
        @endguest
        <button type="submit" class="btn btn-primary btn-lg auth-submit">Испрати нов линк</button>
      </form>
      <p class="auth-switch">
        @auth
          <form method="post" action="{{ route('student.logout') }}" class="auth-inline-form">
            @csrf
            <button type="submit" class="auth-link-btn">Одјави се</button>
          </form>
        @else
          <a href="{{ route('student.login') }}">Назад кон најава</a>
        @endauth
      </p>
    </div>
  </div>
</section>
@endsection
