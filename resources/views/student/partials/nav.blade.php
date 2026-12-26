<nav class="student-subnav" aria-label="Студентско мени">
  <a href="{{ route('student.dashboard') }}" @class(['is-on' => request()->routeIs('student.dashboard')])>Преглед</a>
  <a href="{{ route('student.etest') }}" @class(['is-on' => request()->routeIs('student.etest', 'student.exam.*')])>Е-тестови</a>
  <a href="{{ route('student.history') }}" @class(['is-on' => request()->routeIs('student.history')])>Историја</a>
  <a href="{{ route('student.profile') }}" @class(['is-on' => request()->routeIs('student.profile')])>Профил</a>
</nav>
