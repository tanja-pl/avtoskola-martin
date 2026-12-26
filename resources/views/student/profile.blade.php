@extends('layouts.app')
@section('title', 'Профил — Автошкола Мартин')
@section('description', 'Поставки на студентскиот профил.')
@section('nav', 'student')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('student.dashboard') }}">Моја сметка</a><i class="fa-solid fa-chevron-right"></i><span>Профил</span></div>
    <h1>Поставки на профилот</h1>
    <p>Ажурирајте ги личните податоци, категоријата и лозинката.</p>
  </div>
</div>

<section class="student-shell">
  <div class="container">
    @include('student.partials.nav')
    <div class="student-grid">
      <article class="dashboard-card">
        <div class="section-tag">Податоци</div>
        <h2>Лични податоци</h2>
        <form method="post" action="{{ route('student.profile.update') }}">
          @csrf
          @method('PUT')
          <div class="form-row">
            <div class="form-group">
              <label for="first_name">Име</label>
              <input type="text" id="first_name" name="first_name" value="{{ old('first_name', $student->first_name) }}" required>
              @error('first_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
              <label for="last_name">Презиме</label>
              <input type="text" id="last_name" name="last_name" value="{{ old('last_name', $student->last_name) }}" required>
              @error('last_name')<p class="field-error">{{ $message }}</p>@enderror
            </div>
          </div>
          <div class="form-group">
            <label for="email">Е-пошта</label>
            <input type="email" id="email" value="{{ $student->email }}" disabled>
          </div>
          <div class="form-group">
            <label for="preferred_category">Категорија</label>
            <select id="preferred_category" name="preferred_category">
              <option value="">Не е избрана</option>
              @foreach ($categories as $key => $category)
                <option value="{{ $key }}" @selected(old('preferred_category', $student->preferred_category) === $key)>{{ $category['label'] }}</option>
              @endforeach
            </select>
            @error('preferred_category')<p class="field-error">{{ $message }}</p>@enderror
          </div>
          <button type="submit" class="btn btn-primary">Зачувај профил</button>
        </form>
      </article>

      <article class="dashboard-card">
        <div class="section-tag">Безбедност</div>
        <h2>Промена на лозинка</h2>
        <form method="post" action="{{ route('student.profile.password') }}">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label for="current_password">Тековна лозинка</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
            @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label for="password">Нова лозинка</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
          </div>
          <div class="form-group">
            <label for="password_confirmation">Потврди лозинка</label>
            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
          </div>
          <button type="submit" class="btn btn-primary">Промени лозинка</button>
        </form>
      </article>
    </div>
  </div>
</section>
@endsection
