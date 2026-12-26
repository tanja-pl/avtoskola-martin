<!DOCTYPE html>
<html lang="mk">
<head>
  <meta charset="UTF-8">
  <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png" sizes="192x192">
  <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Автошкола Мартин')</title>
  <meta name="description" content="@yield('description', 'Автошкола Мартин во Скопје.')">
  <meta name="theme-color" content="#2955A4">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
  <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}?v={{ filemtime(public_path('css/chatbot.css')) }}">
  {{-- Kept in the page so snow still covers the screen when a phone has an older stylesheet cached. --}}
  <style>
    #snow{position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:1050}
  </style>
  @stack('head')
</head>
<body>
@php($nav = $__env->yieldContent('nav'))
<a class="skip-link" href="#main">Прескокни до содржина</a>
<nav class="navbar transparent" id="navbar">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="nav-logo">
      <img src="{{ asset(\App\Support\SiteLogo::path()) }}" class="logo-img{{ \App\Support\SiteLogo::isWinter() ? ' is-winter' : '' }}" alt="Автошкола Мартин">
    </a>
    <ul class="nav-links">
      <li><a href="{{ route('home') }}" class="{{ $nav === 'home' ? 'active' : '' }}">Почетна</a></li>
      <li><a href="{{ route('categories') }}" class="{{ $nav === 'categories' ? 'active' : '' }}">Категории</a></li>
      <li><a href="{{ route('team') }}" class="{{ $nav === 'team' ? 'active' : '' }}">Нашиот Тим</a></li>
      <li><a href="{{ route('videos') }}" class="{{ $nav === 'videos' ? 'active' : '' }}">Видеа</a></li>
      <li><a href="{{ route('blog') }}" class="{{ $nav === 'blog' ? 'active' : '' }}">Блог</a></li>
      <li><a href="{{ route('contact') }}" class="{{ $nav === 'contact' ? 'active' : '' }}">Контакт</a></li>
      @auth
        @if (auth()->user()->isStudent())
          <li><a href="{{ auth()->user()->hasVerifiedEmail() ? route('student.dashboard') : route('verification.notice') }}" class="{{ $nav === 'student' ? 'active' : '' }}">Моја сметка</a></li>
        @endif
      @else
        <li><a href="{{ route('student.login') }}" class="{{ $nav === 'student' ? 'active' : '' }}">Најава</a></li>
      @endauth
      <li><a href="{{ route('etest') }}" class="nav-etest {{ $nav === 'etest' ? 'active' : '' }}">Е-Тест</a></li>
      <li><a href="tel:023114065" class="nav-phone"><i class="fa-solid fa-phone" aria-hidden="true"></i> 02-3114-065</a></li>
    </ul>
    <button class="nav-hamburger" id="navHamburger" aria-label="Мени" aria-expanded="false" aria-controls="navMobile">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
<div class="nav-mobile" id="navMobile">
  <a href="{{ route('home') }}" class="{{ $nav === 'home' ? 'active' : '' }}">Почетна</a>
  <a href="{{ route('categories') }}" class="{{ $nav === 'categories' ? 'active' : '' }}">Категории</a>
  <a href="{{ route('team') }}" class="{{ $nav === 'team' ? 'active' : '' }}">Нашиот Тим</a>
  <a href="{{ route('videos') }}" class="{{ $nav === 'videos' ? 'active' : '' }}">Видеа</a>
  <a href="{{ route('blog') }}" class="{{ $nav === 'blog' ? 'active' : '' }}">Блог</a>
  <a href="{{ route('contact') }}" class="{{ $nav === 'contact' ? 'active' : '' }}">Контакт</a>
  @auth
    @if (auth()->user()->isStudent())
      <a href="{{ auth()->user()->hasVerifiedEmail() ? route('student.dashboard') : route('verification.notice') }}" class="{{ $nav === 'student' ? 'active' : '' }}">Моја сметка</a>
    @endif
  @else
    <a href="{{ route('student.login') }}" class="{{ $nav === 'student' ? 'active' : '' }}">Најава</a>
  @endauth
  <a href="{{ route('etest') }}" class="nav-etest {{ $nav === 'etest' ? 'active' : '' }}">Е-Тест</a>
  <a href="tel:023114065">Повикај 02-3114-065</a>
</div>

<main id="main">
  @if (session('status'))
    <div class="container flash-banner">
      <p class="flash-banner-success">{{ session('status') }}</p>
    </div>
  @endif
  @if ($errors->any())
    <div class="container flash-banner">
      <p class="flash-banner-error">{{ $errors->first() }}</p>
    </div>
  @endif
  @yield('content')
</main>

@include('partials.footer')
<script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}"></script>
@unless (auth()->check() && request()->routeIs(['etest', 'student.etest', 'student.exam.*']))
  <script src="{{ asset('js/snow.js') }}?v={{ filemtime(public_path('js/snow.js')) }}"></script>
@endunless
<script src="{{ asset('js/chatbot.js') }}?v={{ filemtime(public_path('js/chatbot.js')) }}" data-logo="{{ asset(\App\Support\SiteLogo::path()) }}"></script>
@stack('scripts')
</body>
</html>
