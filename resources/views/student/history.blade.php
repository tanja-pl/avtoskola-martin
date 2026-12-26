@extends('layouts.app')
@section('title', 'Историја на тестови — Автошкола Мартин')
@section('description', 'Историја на завршени теоретски тестови.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('student.dashboard') }}">Моја сметка</a><i class="fa-solid fa-chevron-right"></i><span>Историја</span></div>
    <h1>Историја на тестови</h1>
    <p>Сите предадени обиди се зачувани на вашата сметка.</p>
  </div>
</div>

<section class="student-shell">
  <div class="container">
    @include('student.partials.nav')
    <article class="dashboard-card">
      @if ($attempts->isEmpty())
        <p>Сè уште немате завршени тестови.</p>
        <a href="{{ route('student.etest') }}" class="btn btn-primary">Започни тест</a>
      @else
        <div class="student-table-wrap">
          <table class="student-table">
            <thead>
              <tr>
                <th>Датум</th>
                <th>Категорија</th>
                <th>Точни</th>
                <th>Поени</th>
                <th>Резултат</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach ($attempts as $attempt)
                <tr>
                  <td>{{ $attempt->submitted_at?->timezone(config('analytics.timezone'))->format('d.m.Y H:i') }}</td>
                  <td>
                    {{ $catalog->label($attempt->category) }}
                    @if ($attempt->combination_number)
                      · Тест {{ $attempt->combination_number }}
                    @endif
                  </td>
                  <td>{{ $attempt->correct_count }}/{{ $attempt->question_count }}</td>
                  <td>{{ $attempt->earned_points }}/{{ $attempt->max_points }}</td>
                  <td>{{ $attempt->passed ? 'Положен' : 'Не е положен' }}</td>
                  <td><a href="{{ route('student.exam.result', $attempt) }}">Резултат</a></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        {{ $attempts->links() }}
      @endif
    </article>
  </div>
</section>
@endsection
