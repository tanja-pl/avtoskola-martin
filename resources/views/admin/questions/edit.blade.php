@extends('admin.layout')

@section('title', 'Уреди прашање')

@section('content')
  <div class="page">
    <div class="page-head">
      <div>
        <h1>Прашање {{ $question->official_number }}</h1>
        <p>Уредете го официјалното прашање и точните одговори.</p>
      </div>
      <a href="{{ route('admin.questions.index') }}">Назад</a>
    </div>

    @if (session('status'))
      <p>{{ session('status') }}</p>
    @endif

    <form method="post" action="{{ route('admin.questions.update', $question) }}">
      @csrf
      @method('PUT')
      <label>
        Текст
        <textarea name="prompt" rows="4" required>{{ old('prompt', $question->prompt) }}</textarea>
      </label>
      <label>
        Категории
        <input type="text" name="category_tags" value="{{ old('category_tags', implode(',', $question->category_tags ?? [])) }}" required>
      </label>
      <label>
        Поени
        <input type="number" name="points" value="{{ old('points', $question->points) }}" min="1" max="20" required>
      </label>
      <label>
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $question->is_active))>
        Активно
      </label>
      @if ($question->type === 'choice')
        <label>
          <input type="checkbox" name="allows_multiple" value="1" @checked(old('allows_multiple', $question->allows_multiple))>
          Повеќе точни одговори
        </label>
      @endif
      @if ($question->type === 'sequence')
        <label>
          Точен одговор
          <input type="text" name="correct_text" value="{{ old('correct_text', $question->correct_text) }}" required>
        </label>
      @endif

      @foreach ($question->options as $option)
        <fieldset>
          <legend>{{ $option->kind }} #{{ $option->official_answer_id }}</legend>
          @if ($option->image_path)
            <img src="{{ asset($option->image_path) }}" alt="" style="max-height:85px">
          @endif
          <label>
            Текст
            <input type="text" name="options[{{ $option->id }}][label]" value="{{ old('options.'.$option->id.'.label', $option->label) }}">
          </label>
          @if ($option->kind === 'choice')
            <label>
              <input type="checkbox" name="options[{{ $option->id }}][is_correct]" value="1" @checked($option->is_correct)>
              Точен одговор
            </label>
          @endif
          @if ($option->kind === 'match_prompt')
            <label>
              Точен ID на назив
              <input type="number" name="options[{{ $option->id }}][correct_match_official_id]" value="{{ $option->correct_match_official_id }}">
            </label>
          @endif
        </fieldset>
      @endforeach

      <button type="submit">Зачувај</button>
    </form>
  </div>
@endsection
