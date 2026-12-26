@extends('layouts.app')
@section('title', 'Електронски тестови за возачка — Автошкола Мартин')
@section('description', 'Регистрирајте се бесплатно и вежбајте официјални е-тестови за возачка. Прашања по категории, тајмер, резултати и историја — Автошкола Мартин Скопје.')
@section('nav', 'etest')
@section('content')
<div class="page-hero">
  <div class="container page-hero-content">
    <div class="breadcrumb"><a href="{{ route('home') }}">Почетна</a><i class="fa-solid fa-chevron-right"></i><span>Е-Тест</span></div>
    <h1>Електронски тестови за возачка</h1>
    <p>Креирајте профил и вежбајте официјални прашања со тајмер, резултат и историја.</p>
    <div class="etest-hero-nav">
      @auth
        @if (auth()->user()->isStudent() && auth()->user()->hasVerifiedEmail())
          <a href="{{ route('student.etest') }}">Отвори мои е-тестови</a>
        @elseif (auth()->user()->isStudent())
          <a href="{{ route('verification.notice') }}">Потврди е-пошта</a>
        @endif
      @else
        <a href="#registracija">Креирај сметка</a>
        <a href="{{ route('etest', ['forma' => 'najava']) }}#registracija">Најава</a>
      @endauth
    </div>
  </div>
</div>

<nav class="etest-jump" aria-label="Содржина на страницата">
  <div class="container etest-jump-inner">
    <a href="#registracija">Сметка</a>
    <a href="#kategorii-prasanja">Категории</a>
    <a href="#priracnik">Прирачник</a>
  </div>
</nav>

<section class="etest-auth-section" id="registracija">
  <div class="container">
    <div class="etest-auth">
      <div class="etest-auth-info">
        <div class="section-tag">Бесплатна сметка</div>
        <h2>Што добивате со регистрација</h2>
        <p>Еден профил за вежбање теорија. По потврда на е-поштата влегувате во вашата контролна табла и продолжувате каде што застанавте.</p>

        <ul class="etest-benefit-list">
          <li>
            <span class="etest-benefit-icon"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
            <div>
              <strong>Официјални прашања од МВР</strong>
              <p>Вежбате со прашања официјални од МВР.</p>
            </div>
          </li>
          <li>
            <span class="etest-benefit-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
            <div>
              <strong>Тестови по категорија</strong>
              <p>Избирате AM, A1, A2, A, Б, Ц или Д. Секој обид ги меша прашањата и одговорите.</p>
            </div>
          </li>
          <li>
            <span class="etest-benefit-icon"><i class="fa-solid fa-stopwatch" aria-hidden="true"></i></span>
            <div>
              <strong>Тест како на полагање</strong>
              <p>Имате {{ $durationMinutes }} минути, тајмер, навигација меѓу прашањата и ознака што е одговорено. Тестот се предава и кога ќе истече времето.</p>
            </div>
          </li>
          <li>
            <span class="etest-benefit-icon"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i></span>
            <div>
              <strong>Резултат веднаш по предавање</strong>
              <p>Гледате поени, процент и дали обидот е положен. Прагот за положување е {{ $passPercent }}%.</p>
            </div>
          </li>
          @if ($allowReview)
            <li>
              <span class="etest-benefit-icon"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
              <div>
                <strong>Преглед на одговорите</strong>
                <p>
                  @if ($showCorrectAnswers)
                    По тестот ги гледате вашите одговори и точните одговори, за да знаете што да повторите.
                  @else
                    По тестот ги гледате вашите одговори и кои прашања треба да ги повторите.
                  @endif
                </p>
              </div>
            </li>
          @endif
          <li>
            <span class="etest-benefit-icon"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span>
            <div>
              <strong>Историја и контролна табла</strong>
              <p>Секој обид се зачувува. На таблата ги гледате завршените тестови, последниот резултат и избраната категорија.</p>
            </div>
          </li>
          <li>
            <span class="etest-benefit-icon"><i class="fa-solid fa-user-gear" aria-hidden="true"></i></span>
            <div>
              <strong>Профил и безбедна сметка</strong>
              <p>Ја менувате лозинката и податоците. Пристапот до тестовите е достапен по потврда на е-поштата.</p>
            </div>
          </li>
        </ul>

        <div class="etest-auth-cats" aria-label="Категории за вежбање">
          @foreach ($categories as $category)
            <span>{{ $category['label'] }} · {{ $category['question_count'] }} прашања</span>
          @endforeach
        </div>

        <ol class="etest-auth-steps">
          <li><strong>1</strong><span>Пополнете ја формата</span></li>
          <li><strong>2</strong><span>Потврдете ја е-поштата</span></li>
          <li><strong>3</strong><span>Изберете категорија и започнете тест</span></li>
        </ol>
      </div>

      <div class="etest-auth-panel">
        @auth
          @if (auth()->user()->isStudent() && auth()->user()->hasVerifiedEmail())
            <div class="section-tag">Најавени сте</div>
            <h3>Здраво, {{ auth()->user()->displayName() }}</h3>
            <p>Продолжете со вежбање од вашата сметка. Таму се тестовите, резултатите и историјата.</p>
            <div class="etest-auth-actions">
              <a href="{{ route('student.etest') }}" class="btn btn-primary btn-lg">Отвори мои е-тестови</a>
              <a href="{{ route('student.dashboard') }}" class="btn btn-outline-dark btn-lg">Контролна табла</a>
            </div>
          @elseif (auth()->user()->isStudent())
            <div class="section-tag">Потврда</div>
            <h3>Потврдете ја е-поштата</h3>
            <p>Сметката е креирана. Отворете го линкот од е-поштата за да започнете со е-тестовите.</p>
            <a href="{{ route('verification.notice') }}" class="btn btn-primary btn-lg auth-submit">Потврди е-пошта</a>
          @else
            <div class="section-tag">Сметка</div>
            <h3>Е-тестовите се за кандидати</h3>
            <p>Најавени сте со службена сметка. Кандидатите се регистрираат со своја е-пошта за да вежбаат.</p>
          @endif
        @else
          <div class="etest-auth-tabs" role="tablist" aria-label="Сметка за е-тестови">
            <button type="button" class="etest-auth-tab {{ $authForm === 'register' ? 'is-active' : '' }}" role="tab" id="tab-register" aria-controls="panel-register" aria-selected="{{ $authForm === 'register' ? 'true' : 'false' }}" data-auth-tab="register">Регистрација</button>
            <button type="button" class="etest-auth-tab {{ $authForm === 'login' ? 'is-active' : '' }}" role="tab" id="tab-login" aria-controls="panel-login" aria-selected="{{ $authForm === 'login' ? 'true' : 'false' }}" data-auth-tab="login">Најава</button>
          </div>

          <div class="etest-auth-form {{ $authForm === 'register' ? 'is-active' : '' }}" id="panel-register" role="tabpanel" aria-labelledby="tab-register" @if ($authForm !== 'register') hidden @endif>
            <h3>Направете бесплатен профил</h3>
            <p>Регистрацијата трае една минута. Потоа добивате линк за потврда на е-поштата.</p>
            @include('pages.partials.etest-register-form')
            <p class="auth-switch">Веќе имате сметка? <button type="button" class="auth-text-btn" data-auth-tab="login">Најавете се</button></p>
          </div>

          <div class="etest-auth-form {{ $authForm === 'login' ? 'is-active' : '' }}" id="panel-login" role="tabpanel" aria-labelledby="tab-login" @if ($authForm !== 'login') hidden @endif>
            <h3>Добредојдовте назад</h3>
            <p>Најавете се за да продолжите со тестовите каде што застанавте.</p>
            @include('pages.partials.etest-login-form')
            <p class="auth-switch">Немате профил? <button type="button" class="auth-text-btn" data-auth-tab="register">Направете бесплатно</button></p>
          </div>
        @endauth
      </div>
    </div>
  </div>
</section>

<section>
  <div class="container etest-layout">
    <div class="etest-main">
      <div id="kategorii-prasanja" class="etest-block reveal">
        <div class="section-tag">Учење</div>
        <h2>Прашања кои треба да се учат за одредена категорија</h2>
        <p>Опсегот на прашања според официјалниот фонд. Отворете ја категоријата кај нас за услови, часови и испит.</p>
        <div class="etest-cat-study">
          <div class="etest-cat-row">
            <div class="etest-cat-icon"><i class="fa-solid fa-car" aria-hidden="true"></i></div>
            <div>
              <h3>Б категорија</h3>
              <p>Од 1 до 75 и од 91 до 636 прашање · фонд 621</p>
            </div>
          </div>
          <div class="etest-cat-row">
            <div class="etest-cat-icon"><i class="fa-solid fa-truck" aria-hidden="true"></i></div>
            <div>
              <h3>Ц категорија</h3>
              <p>Од 637 до 756 прашање · фонд 120</p>
            </div>
          </div>
          <div class="etest-cat-row">
            <div class="etest-cat-icon"><i class="fa-solid fa-bus" aria-hidden="true"></i></div>
            <div>
              <h3>Д категорија</h3>
              <p>Од 757 до 936 прашање · фонд 180</p>
            </div>
          </div>
          <div class="etest-cat-row">
            <div class="etest-cat-icon"><i class="fa-solid fa-motorcycle" aria-hidden="true"></i></div>
            <div>
              <h3>A / A1 / A2</h3>
              <p>Фонд за учење: 553 прашања · тестот има 28 прашања</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <aside class="etest-aside">
      <div id="priracnik" class="etest-book reveal">
        <div class="section-tag">МВР</div>
        <h2>Прирачник</h2>
        <p>Прирачник за полагање возачки испит — отворете го PDF документот.</p>
        <a class="etest-book-cover" href="http://www.mvr.gov.mk/Upload/Documents/Priracnik-vozacki-ispiti.pdf" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('images/priracnik-cover.png') }}" alt="Прирачник за полагање возачки испит">
          <span class="etest-book-open"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Отвори PDF</span>
        </a>
        <div class="etest-book-counts">
          <div>
            <i class="fa-solid fa-car" aria-hidden="true"></i>
            <strong>621</strong>
            <span>прашања · Б</span>
          </div>
          <div>
            <i class="fa-solid fa-truck" aria-hidden="true"></i>
            <strong>120</strong>
            <span>прашања · Ц</span>
          </div>
          <div>
            <i class="fa-solid fa-bus" aria-hidden="true"></i>
            <strong>180</strong>
            <span>прашања · Д</span>
          </div>
        </div>
      </div>
    </aside>
  </div>
</section>

<section>
  <div class="container">
    <div class="text-center" style="margin-bottom:40px;">
      <div class="section-tag" style="justify-content:center;">На испитот</div>
      <h2>Како изгледа полагањето</h2>
      <p class="section-sub">Податоци од страниците за категории на Автошкола Мартин.</p>
    </div>
    <div class="etest-info-grid">
      <div class="etest-info-card reveal">
        <div class="ei-icon"><i class="fa-solid fa-car"></i></div>
        <h3>Категорија Б</h3>
        <p>Тестот има 31 прашање. Фонд за учење: 621 прашање. По теоријата се полага пробен тест.</p>
      </div>
      <div class="etest-info-card reveal reveal-delay-1">
        <div class="ei-icon"><i class="fa-solid fa-motorcycle"></i></div>
        <h3>Категории A</h3>
        <p>Тестот има 28 прашања. Фонд: 553 прашања. Со Б категорија не се полага теоретски дел.</p>
      </div>
      <div class="etest-info-card reveal reveal-delay-2">
        <div class="ei-icon"><i class="fa-solid fa-truck"></i></div>
        <h3>Категорија Ц</h3>
        <p>Тестот има 12 прашања. Фонд: 120 прашања.</p>
      </div>
      <div class="etest-info-card reveal reveal-delay-3">
        <div class="ei-icon"><i class="fa-solid fa-bus"></i></div>
        <h3>Категорија Д</h3>
        <p>Тестот има 18 прашања. Фонд: 180 прашања.</p>
      </div>
    </div>
  </div>
</section>

<div class="cta-banner">
  <div class="container">
    <div class="cta-inner">
      <div class="cta-text">
        <h2>Подготвени за Е-Тест?</h2>
        <p>Креирајте сметка и вежбајте теорија, или запишете се во Автошкола Мартин за часови и поддршка пред полагање.</p>
      </div>
      <div class="cta-actions">
        @guest
          <a href="#registracija" class="btn btn-yellow btn-lg">Креирај сметка</a>
        @endguest
        <a href="{{ route('contact') }}" class="btn btn-outline btn-lg"><i class="fa-solid fa-phone"></i> Контакт</a>
      </div>
    </div>
  </div>
</div>
@endsection
