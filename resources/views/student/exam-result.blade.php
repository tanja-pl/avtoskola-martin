@extends('layouts.app')
@section('title', 'Резултат од тестот — Автошкола Мартин')
@section('description', 'Резултат од теоретскиот тест.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('student.dashboard') }}">Моја сметка</a><i class="fa-solid fa-chevron-right"></i><span>Резултат</span></div>
    <h1>{{ $attempt->passed ? 'Тестот е положен' : 'Тестот не е положен' }}</h1>
    <p>Категорија {{ $categoryLabel }}@if ($attempt->combination_number) · Тест {{ $attempt->combination_number }}@endif · {{ $attempt->submitted_at?->timezone(config('analytics.timezone'))->format('d.m.Y H:i') }}</p>
  </div>
</div>

<section class="student-shell">
  <div class="container">
    @include('student.partials.nav')
    <div class="student-stats">
      <article>
        <span>Поени</span>
        <strong>{{ $attempt->earned_points }}/{{ $attempt->max_points }}</strong>
      </article>
      <article>
        <span>Процент</span>
        <strong>{{ number_format((float) $attempt->score_percent, 1) }}%</strong>
      </article>
      <article>
        <span>Точни одговори</span>
        <strong>{{ $attempt->correct_count }}</strong>
      </article>
      <article>
        <span>Неточни / неодговорени</span>
        <strong>{{ $attempt->incorrect_count }} / {{ $attempt->unanswered_count }}</strong>
      </article>
    </div>
    <article class="dashboard-card">
      <p>Прагот за положување за овој обид беше {{ $attempt->pass_percent }}% од вкупните поени. Оценувањето е направено на серверот.</p>
      <div class="dashboard-actions">
        @if ($attempt->allow_review)
          <a href="{{ route('student.exam.review', $attempt) }}" class="btn btn-primary">Прегледај одговори</a>
        @endif
        <a href="{{ route('student.etest') }}" class="btn btn-outline-dark">Нов тест</a>
        <a href="{{ route('student.history') }}" class="btn btn-outline-dark">Историја</a>
      </div>
    </article>
  </div>
</section>
@endsection
