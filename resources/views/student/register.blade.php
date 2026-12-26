@extends('layouts.app')
@section('title', 'Регистрација — Автошкола Мартин')
@section('description', 'Креирајте сметка за е-тестови на Автошкола Мартин.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Регистрација</span></div>
    <h1>Креирајте сметка</h1>
    <p>Регистрирајте се за да вежбате е-тестови. По регистрацијата ќе добиете линк за потврда на е-поштата.</p>
  </div>
</div>

<section>
  <div class="container auth-wrap">
    <div class="contact-form-wrap auth-card">
      <h3>Регистрација за кандидати</h3>
      <p>Пополнете ги податоците. Секоја е-пошта може да има само една сметка.</p>
      @include('pages.partials.etest-register-form')
      <p class="auth-switch">Веќе имате сметка? <a href="{{ route('student.login') }}">Најавете се</a></p>
    </div>
  </div>
</section>
@endsection
