@extends('layouts.app')
@section('title', 'Теориски тест — Автошкола Мартин')
@section('description', 'Теориски тест во тек.')
@section('nav', 'etest')
@section('content')
<section class="student-shell exam-shell">
  <div class="container">
    <div class="exam-top">
      <div>
        <div class="section-tag">Категорија {{ $categoryLabel }}</div>
        <h1>Прашање {{ $position }} / {{ $attempt->question_count }}</h1>
      </div>
      <div class="exam-timer" id="examTimer" data-expires="{{ $attempt->expires_at->toIso8601String() }}">
        <span>Преостанато време</span>
        <strong id="examTimerValue">--:--</strong>
      </div>
    </div>

    <div class="exam-layout">
      <aside class="exam-palette" aria-label="Преглед на прашања">
        @foreach ($attempt->questions as $item)
          <a href="{{ route('student.exam.show', ['examAttempt' => $attempt, 'p' => $item->position]) }}"
             class="exam-dot {{ $item->position === $position ? 'is-current' : '' }} {{ in_array($item->position, $answeredPositions, true) ? 'is-answered' : 'is-empty' }}"
             data-position="{{ $item->position }}">
            {{ $item->position }}
          </a>
        @endforeach
        <p class="exam-legend"><span class="is-answered"></span> Одговорено <span class="is-empty"></span> Неодговорено</p>
      </aside>

      <article class="dashboard-card exam-card">
        @if ($payload)
          <p class="exam-points">{{ $payload['points'] }} поени</p>
          @if ($payload['image_path'])
            <img class="exam-image" src="{{ asset($payload['image_path']) }}" alt="Слика кон прашањето">
          @endif
          <h2 class="exam-prompt">{{ $payload['prompt'] }}</h2>

          <form method="post" action="{{ route('student.exam.answer', $attempt) }}" id="examAnswerForm">
            @csrf
            <input type="hidden" name="position" value="{{ $position }}">
            <input type="hidden" name="direction" id="examDirection" value="stay">
            <input type="hidden" name="goto" id="examGoto" value="{{ $position }}">
            <input type="hidden" name="finish" id="examFinishFlag" value="0">

            @if ($payload['type'] === 'choice')
              <div class="exam-options">
                @foreach ($payload['choices'] as $choice)
                  <label class="exam-option">
                    @if ($payload['allows_multiple'])
                      <input type="checkbox" name="selected[]" value="{{ $choice['id'] }}" @checked(in_array($choice['id'], $payload['answer']['selected'] ?? [], false))>
                    @else
                      <input type="radio" name="selected[]" value="{{ $choice['id'] }}" @checked(in_array($choice['id'], $payload['answer']['selected'] ?? [], false))>
                    @endif
                    <span>
                      @if ($choice['image_path'])
                        <img src="{{ asset($choice['image_path']) }}" alt="">
                      @endif
                      @if ($choice['label'])
                        {{ $choice['label'] }}
                      @endif
                    </span>
                  </label>
                @endforeach
              </div>
            @elseif ($payload['type'] === 'matching')
              <ol class="exam-match-list">
                @foreach ($payload['match_choices'] as $choice)
                  <li><strong>{{ $choice['number'] }}.</strong> {{ $choice['label'] }}</li>
                @endforeach
              </ol>
              <div class="exam-match-grid">
                @foreach ($payload['prompts'] as $prompt)
                  <label class="exam-match-item">
                    @if ($prompt['image_path'])
                      <img src="{{ asset($prompt['image_path']) }}" alt="Сообраќаен знак">
                    @endif
                    <select name="matches[{{ $prompt['id'] }}]">
                      <option value="">Број</option>
                      @foreach ($payload['match_choices'] as $choice)
                        <option value="{{ $choice['id'] }}" @selected((int) ($payload['answer']['matches'][$prompt['id']] ?? $payload['answer']['matches'][(string) $prompt['id']] ?? 0) === $choice['id'])>
                          {{ $choice['number'] }}
                        </option>
                      @endforeach
                    </select>
                  </label>
                @endforeach
              </div>
            @else
              <div class="form-group">
                <label for="value">Вашиот одговор</label>
                <input type="text" id="value" name="value" value="{{ $payload['answer']['value'] ?? '' }}" maxlength="40" autocomplete="off">
              </div>
            @endif

            <div class="exam-actions">
              <button type="submit" class="btn btn-outline-dark" data-direction="prev" @disabled($position === 1)>Претходно</button>
              <button type="submit" class="btn btn-outline-dark" data-direction="next" @disabled($position === $attempt->question_count)>Следно</button>
              <button type="submit" class="btn btn-primary" id="examFinishButton" data-finish="1">Заврши тест</button>
            </div>
          </form>
          <form method="post" action="{{ route('student.exam.submit', $attempt) }}" id="examFinishForm" hidden>
            @csrf
          </form>
        @endif
      </article>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/theory-exam.js') }}?v={{ filemtime(public_path('js/theory-exam.js')) }}"></script>
@endpush
