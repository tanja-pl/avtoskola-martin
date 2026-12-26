@extends('layouts.app')
@section('title', 'Преглед на одговори — Автошкола Мартин')
@section('description', 'Преглед на одговорите од теоретскиот тест.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('student.exam.result', $attempt) }}">Резултат</a><i class="fa-solid fa-chevron-right"></i><span>Преглед</span></div>
    <h1>Преглед на одговори</h1>
    <p>Категорија {{ $categoryLabel }} · {{ $attempt->earned_points }}/{{ $attempt->max_points }} поени</p>
  </div>
</div>

<section class="student-shell">
  <div class="container exam-review-list">
    @foreach ($attempt->questions as $item)
      @php($question = $item->question)
      <article class="dashboard-card exam-review-card {{ $item->is_correct ? 'is-correct' : 'is-wrong' }}">
        <div class="section-tag">Прашање {{ $item->position }} · {{ $item->is_correct ? 'Точно' : 'Неточно' }}</div>
        @if ($question->image_path)
          <img class="exam-image" src="{{ asset($question->image_path) }}" alt="">
        @endif
        <h2 class="exam-prompt">{{ $question->prompt }}</h2>

        @if ($question->type === 'choice')
          <ul class="exam-review-options">
            @foreach ($question->options->where('kind', 'choice') as $option)
              @php($selected = in_array($option->id, $item->answer['selected'] ?? [], false))
              <li @class(['is-selected' => $selected, 'is-correct-option' => $attempt->show_correct_answers && $option->is_correct])>
                @if ($option->image_path)
                  <img src="{{ asset($option->image_path) }}" alt="">
                @endif
                {{ $option->label }}
                @if ($selected) <em>Ваш одговор</em> @endif
                @if ($attempt->show_correct_answers && $option->is_correct) <em>Точен одговор</em> @endif
              </li>
            @endforeach
          </ul>
        @elseif ($question->type === 'matching')
          <ul class="exam-review-options">
            @foreach ($question->options->where('kind', 'match_prompt') as $prompt)
              @php($choiceId = (int) ($item->answer['matches'][$prompt->id] ?? $item->answer['matches'][(string) $prompt->id] ?? 0))
              @php($chosen = $question->options->firstWhere('id', $choiceId))
              @php($correct = $question->options->first(fn ($option) => $option->kind === 'match_choice' && (int) $option->official_answer_id === (int) $prompt->correct_match_official_id))
              <li>
                @if ($prompt->image_path)
                  <img src="{{ asset($prompt->image_path) }}" alt="">
                @endif
                <div>
                  <p>Ваш одговор: {{ $chosen?->label ?? 'Нема одговор' }}</p>
                  @if ($attempt->show_correct_answers)
                    <p>Точен одговор: {{ $correct?->label }}</p>
                  @endif
                </div>
              </li>
            @endforeach
          </ul>
        @else
          <p>Ваш одговор: {{ $item->answer['value'] ?? 'Нема одговор' }}</p>
          @if ($attempt->show_correct_answers)
            <p>Точен одговор: {{ $question->correct_text }}</p>
          @endif
        @endif
      </article>
    @endforeach
    <a href="{{ route('student.exam.result', $attempt) }}" class="btn btn-outline-dark">Назад кон резултатот</a>
  </div>
</section>
@endsection
