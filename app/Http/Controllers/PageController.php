<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function categories(): View
    {
        return view('pages.categories');
    }

    public function category(string $slug): View
    {
        $view = 'pages.categories.'.$slug;
        abort_unless(view()->exists($view), 404);

        return view($view);
    }

    public function team(): View
    {
        return view('pages.team');
    }

    public function etest(): View
    {
        $authForm = old('_auth_form', request()->query('forma') === 'najava' ? 'login' : 'register');

        if (! in_array($authForm, ['login', 'register'], true)) {
            $authForm = 'register';
        }

        return view('pages.etest', [
            'categories' => config('theory.categories'),
            'durationMinutes' => (int) config('theory.duration_minutes'),
            'passPercent' => (int) config('theory.pass_percent'),
            'allowReview' => (bool) config('theory.allow_review'),
            'showCorrectAnswers' => (bool) config('theory.show_correct_answers'),
            'authForm' => $authForm,
        ]);
    }

    public function videos(): View
    {
        return view('pages.videos');
    }
}
