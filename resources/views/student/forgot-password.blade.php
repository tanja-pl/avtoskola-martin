@extends('layouts.app')
@section('title', 'Заборавена лозинка — Автошкола Мартин')
@section('description', 'Побарајте линк за нова лозинка.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Лозинка</span></div>
    <h1>Заборавена лозинка</h1>
    <p>Ќе ви испратиме линк за поставување нова лозинка.</p>
  </div>
</div>

<section>
  <div class="container auth-wrap">
    <div class="contact-form-wrap auth-card">
      <h3>Внесете е-пошта</h3>
      <p>Ако постои сметка, ќе добиете порака со линк што истекува.</p>
      <form method="post" action="{{ route('student.password.email') }}" novalidate>
        @csrf
        <div class="form-group">
          <label for="email">Е-пошта <span class="req">*</span></label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
          @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn btn-primary btn-lg auth-submit">Испрати линк</button>
      </form>
      <p class="auth-switch"><a href="{{ route('student.login') }}">Назад кон најава</a></p>
    </div>
  </div>
</section>
@endsection
