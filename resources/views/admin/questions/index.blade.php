@extends('admin.layout')

@section('title', 'Прашања')

@section('content')
  <div class="page">
    <div class="page-head">
      <div>
        <h1>Официјални прашања</h1>
        <p>Банка од {{ $total }} прашања. Увезете ги со <code>php artisan theory:import</code>.</p>
      </div>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.questions.index') }}">
      <div class="filters-grid">
        <label>
          <span>Пребарај</span>
          <input type="search" name="q" value="{{ request('q') }}" placeholder="Број или текст">
        </label>
        <label>
          <span>Тип</span>
          <select name="type">
            <option value="">Сите</option>
            <option value="choice" @selected(request('type') === 'choice')">Избор</option>
            <option value="matching" @selected(request('type') === 'matching')">Поврзување</option>
            <option value="sequence" @selected(request('type') === 'sequence')">Редослед</option>
          </select>
        </label>
      </div>
      <button type="submit">Филтрирај</button>
    </form>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Бр.</th>
            <th>Тип</th>
            <th>Прашање</th>
            <th>Поени</th>
            <th>Активно</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($questions as $question)
            <tr>
              <td>{{ $question->official_number }}</td>
              <td>{{ $question->type }}</td>
              <td>{{ \Illuminate\Support\Str::limit($question->prompt, 90) }}</td>
              <td>{{ $question->points }}</td>
              <td>{{ $question->is_active ? 'Да' : 'Не' }}</td>
              <td><a href="{{ route('admin.questions.edit', $question) }}">Уреди</a></td>
            </tr>
          @empty
            <tr><td colspan="6">Нема прашања. Стартувајте `php artisan theory:import`.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $questions->links() }}
  </div>
@endsection
