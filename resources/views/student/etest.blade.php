@extends('layouts.app')
@section('title', 'Мои е-тестови — Автошкола Мартин')
@section('description', 'Вежбање е-тестови за најавени кандидати на Автошкола Мартин.')
@section('nav', 'etest')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('student.dashboard') }}">Моја сметка</a><i class="fa-solid fa-chevron-right"></i><span>Е-Тест</span></div>
    <h1>Е-тестови за кандидати</h1>
    <p>Изберете категорија и тест. Секој тест може да се повтори колку пати сакате.</p>
  </div>
</div>

<section class="student-shell">
  <div class="container">
    @include('student.partials.nav')

    @if ($inProgress)
      <div class="student-banner">
        <div>
          <strong>Тест во тек</strong>
          <p>Завршете го тековниот обид пред да започнете нов.</p>
        </div>
        <a href="{{ route('student.exam.show', $inProgress) }}" class="btn btn-primary">Продолжи тест</a>
      </div>
    @endif

    <article class="dashboard-card" id="start-test">
      <div class="section-tag">Нов тест</div>
      <h2>Изберете категорија и тест</h2>
      <p>Тестот трае {{ $durationMinutes }} минути. За положување се потребни најмалку {{ $passPercent }}% од поените. Одговорите се мешаат при секој обид.</p>

      @unless ($bankReady)
        <p>Банката со официјални прашања сè уште не е вчитана. Контактирајте ја автошколата.</p>
      @else
        <form method="post" action="{{ route('student.exam.store') }}" class="student-start-form" id="studentStartForm">
          @csrf
          <div class="student-cat-grid">
            @foreach ($categories as $key => $category)
              @php($combinationCount = ($combinationsByCategory[$key] ?? collect())->count())
              <label class="student-cat-choice">
                <input type="radio" name="category" value="{{ $key }}" data-combination-bank="{{ $category['combination_bank'] ?? '' }}" @checked(old('category', $student->preferred_category) === $key) required>
                <strong>{{ $category['label'] }}</strong>
                <span>
                  {{ $availableCounts[$key] ?? 0 }} прашања во фондот · {{ $category['question_count'] }} на тестот
                  @if ($combinationCount > 0)
                    · {{ $combinationCount }} тестови
                  @endif
                </span>
              </label>
            @endforeach
          </div>
          @error('category')<p class="field-error">{{ $message }}</p>@enderror

          <div class="student-combination-panel" id="combinationPanel" hidden>
            <h3>Изберете тест</h3>
            <p>Сите комбинации се достапни. Може да го повторите секој тест без ограничување.</p>
            @foreach ($categories as $key => $category)
              @php($combinations = $combinationsByCategory[$key] ?? collect())
              @if ($combinations->isNotEmpty())
                <div class="student-combination-grid" data-combination-category="{{ $key }}" hidden>
                  @foreach ($combinations as $combination)
                    <label class="student-cat-choice">
                      <input type="radio" name="combination_id" value="{{ $combination->id }}" @checked((int) old('combination_id') === $combination->id)>
                      <strong>Тест {{ $combination->number }}</strong>
                      <span>{{ $category['question_count'] }} прашања</span>
                    </label>
                  @endforeach
                </div>
              @endif
            @endforeach
            @error('combination_id')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <button type="submit" class="btn btn-primary" @disabled($inProgress)>Започни тест</button>
        </form>
      @endunless
    </article>

    <article class="dashboard-card student-official-tests" id="testovi">
      <div class="section-tag">МВР</div>
      <h2>Тестови за возачка дозвола</h2>
      <p>Официјални прашања за вежбање — изберете јазик.</p>
      <div class="etest-lang">
        <a class="etest-lang-btn" href="http://mvr.gov.mk/vozacka-testovi/mkd/prasanja_MK.htm" target="_blank" rel="noopener noreferrer">
          <span class="etest-lang-code">MK</span>
          Тестови (македонски)
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a class="etest-lang-btn" href="http://mvr.gov.mk/vozacka-testovi/alb/prasanja_AL.htm" target="_blank" rel="noopener noreferrer">
          <span class="etest-lang-code">AL</span>
          Тестови (албански)
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
      </div>
    </article>

    <article class="dashboard-card student-official-tests" id="odgovori">
      <div class="section-tag">Проверка</div>
      <h2>Тестови со точни одговори</h2>
      <p>Истите тестови, со означени точни одговори — за учење и самопроверка.</p>
      <div class="etest-lang">
        <a class="etest-lang-btn etest-lang-btn-alt" href="http://mvr.gov.mk/vozacka-testovi/Testovi-so-tocni-odgovori/mk/prasanjaMK.htm" target="_blank" rel="noopener noreferrer">
          <span class="etest-lang-code">MK</span>
          Тестови со одговори
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
        <a class="etest-lang-btn etest-lang-btn-alt" href="http://mvr.gov.mk/vozacka-testovi/Testovi-so-tocni-odgovori/al/prasanjaAL.aspx.htm" target="_blank" rel="noopener noreferrer">
          <span class="etest-lang-code">AL</span>
          Тестови со одговори
          <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
        </a>
      </div>
    </article>
  </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
  const form = document.getElementById('studentStartForm');
  if (!form) return;

  const panel = document.getElementById('combinationPanel');
  const categoryInputs = form.querySelectorAll('input[name="category"]');
  const grids = form.querySelectorAll('[data-combination-category]');

  function selectedCategory() {
    const selected = form.querySelector('input[name="category"]:checked');
    return selected ? selected.value : '';
  }

  function syncCombinations() {
    const category = selectedCategory();
    let visible = false;

    grids.forEach(function (grid) {
      const match = grid.getAttribute('data-combination-category') === category;
      grid.hidden = !match;
      grid.querySelectorAll('input[name="combination_id"]').forEach(function (input) {
        input.disabled = !match;
        input.required = match;
        if (!match) input.checked = false;
      });
      if (match) visible = true;
    });

    if (panel) panel.hidden = !visible;
  }

  categoryInputs.forEach(function (input) {
    input.addEventListener('change', syncCombinations);
  });

  syncCombinations();
})();
</script>
@endpush
