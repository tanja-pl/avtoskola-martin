@extends('layouts.app')
@section('title', 'Моја сметка — Автошкола Мартин')
@section('description', 'Вашата сметка за е-тестови на Автошкола Мартин.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Моја сметка</span></div>
    <h1>Здраво, {{ $student->displayName() }}</h1>
    <p>Подгответе се за теоретскиот испит со официјални прашања превземени од МВР, следете ги резултатите и управувајте со профилот.</p>
  </div>
</div>

<section class="student-shell">
  <div class="container">
    @include('student.partials.nav')

    <div class="student-stats">
      <article>
        <span>Завршени тестови</span>
        <strong>{{ $completedCount }}</strong>
      </article>
      <article>
        <span>Положени</span>
        <strong>{{ $passedCount }}</strong>
      </article>
      <article>
        <span>Последен резултат</span>
        <strong>{{ $latestAttempt ? number_format((float) $latestAttempt->score_percent, 0).'%' : '—' }}</strong>
      </article>
      <article>
        <span>Категорија</span>
        <strong>{{ $student->preferred_category ? ($categories[$student->preferred_category]['label'] ?? $student->preferred_category) : 'Не е избрана' }}</strong>
      </article>
    </div>

    @if ($inProgress)
      <div class="student-banner">
        <div>
          <strong>Имате тест во тек</strong>
          <p>Продолжете го тестот за категорија {{ $categories[$inProgress->category]['label'] ?? $inProgress->category }} пред да истече времето.</p>
        </div>
        <a href="{{ route('student.exam.show', $inProgress) }}" class="btn btn-primary">Продолжи тест</a>
      </div>
    @endif

    <div class="student-grid">
      <article class="dashboard-card">
        <div class="section-tag">Категории</div>
        <h2>Достапни категории</h2>
        <p>Изберете категорија за да започнете пробен теоретски тест.</p>
        <div class="student-cat-grid">
          @foreach ($categories as $key => $category)
            <a href="{{ route('student.etest') }}#start-test" class="student-cat-chip">
              <strong>{{ $category['label'] }}</strong>
              <span>{{ $availableCounts[$key] ?? 0 }} прашања · тест {{ $category['question_count'] }}@if (! empty($category['combination_bank'])) · избор на тест @endif</span>
            </a>
          @endforeach
        </div>
      </article>

      <article class="dashboard-card">
        <div class="section-tag">Е-Тест</div>
        <h2>Достапни теоретски тестови</h2>
        <p>За Б, Б автоматски, Ц и Д избирате зачуван тест. Секој тест може да се повтори. Времетраење: {{ $durationMinutes }} мин. Праг: {{ $passPercent }}%.</p>
        <div class="dashboard-actions">
          <a href="{{ route('student.etest') }}" class="btn btn-primary">Започни тест</a>
          <a href="{{ route('student.history') }}" class="btn btn-outline-dark">Историја</a>
        </div>
      </article>
    </div>

    <div class="student-grid">
      <article class="dashboard-card">
        <div class="section-tag">Резултати</div>
        <h2>Последни резултати</h2>
        @if ($latestAttempt)
          <p>
            {{ $categories[$latestAttempt->category]['label'] ?? $latestAttempt->category }}
            · {{ $latestAttempt->submitted_at?->timezone(config('analytics.timezone'))->format('d.m.Y H:i') }}
            · {{ $latestAttempt->passed ? 'Положен' : 'Не е положен' }}
          </p>
          <p><strong>{{ $latestAttempt->earned_points }}/{{ $latestAttempt->max_points }} поени</strong> · {{ number_format((float) $latestAttempt->score_percent, 1) }}%</p>
          <a href="{{ route('student.exam.result', $latestAttempt) }}" class="btn btn-outline-dark">Отвори резултат</a>
        @else
          <p>Сè уште немате завршен тест. Започнете со првиот пробен испит.</p>
        @endif
      </article>

      <article class="dashboard-card">
        <div class="section-tag">Сметка</div>
        <h2>Профил</h2>
        <p><strong>Име:</strong> {{ $student->displayName() }}</p>
        <p><strong>Е-пошта:</strong> {{ $student->email }}</p>
        <div class="dashboard-actions">
          <a href="{{ route('student.profile') }}" class="btn btn-primary">Поставки</a>
          <form method="post" action="{{ route('student.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-dark">Одјави се</button>
          </form>
        </div>
      </article>
    </div>

    <article class="dashboard-card student-history-card">
      <div class="section-tag">Историја</div>
      <h2>Историја на тестови</h2>
      @if ($recentAttempts->isEmpty())
        <p>Нема зачувани обиди.</p>
      @else
        <div class="student-table-wrap">
          <table class="student-table">
            <thead>
              <tr>
                <th>Датум</th>
                <th>Категорија</th>
                <th>Поени</th>
                <th>Резултат</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              @foreach ($recentAttempts as $attempt)
                <tr>
                  <td>{{ $attempt->submitted_at?->timezone(config('analytics.timezone'))->format('d.m.Y H:i') }}</td>
                  <td>
                    {{ $categories[$attempt->category]['label'] ?? $attempt->category }}
                    @if ($attempt->combination_number)
                      · Тест {{ $attempt->combination_number }}
                    @endif
                  </td>
                  <td>{{ $attempt->earned_points }}/{{ $attempt->max_points }}</td>
                  <td>{{ $attempt->passed ? 'Положен' : 'Не е положен' }}</td>
                  <td><a href="{{ route('student.exam.result', $attempt) }}">Детали</a></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <a href="{{ route('student.history') }}" class="btn btn-outline-dark">Цела историја</a>
      @endif
    </article>
  </div>
</section>
@endsection
