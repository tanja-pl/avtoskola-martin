@extends('layouts.app')
@section('title', 'Линкот е истечен — Автошкола Мартин')
@section('description', 'Линкот за потврда е неважечки или истечен.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Потврда</span></div>
    <h1>Линкот е неважечки</h1>
    <p>Линкот за потврда е истечен или веќе не важи. Побарајте нов линк.</p>
  </div>
</div>

<section>
  <div class="container auth-wrap">
    <div class="contact-form-wrap auth-card">
      <h3>Побарајте нов линк</h3>
      <p>Внесете ја е-поштата од регистрацијата и ќе ви испратиме нова порака.</p>
      <a href="{{ route('verification.notice') }}" class="btn btn-primary btn-lg auth-submit">Кон потврда на е-пошта</a>
    </div>
  </div>
</section>
@endsection
