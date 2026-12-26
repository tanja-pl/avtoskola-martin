<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ConversationController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\TheoryQuestionController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\EmailVerificationController;
use App\Http\Controllers\Student\EtestController as StudentEtestController;
use App\Http\Controllers\Student\ExamController;
use App\Http\Controllers\Student\ExamHistoryController;
use App\Http\Controllers\Student\LoginController as StudentLoginController;
use App\Http\Controllers\Student\PasswordResetController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\RegisterController;
use Illuminate\Support\Facades\Route;

$categories = array_keys(config('analytics.categories', []));

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('admin.login.store');

    Route::get('/najava', [StudentLoginController::class, 'create'])->name('student.login');
    Route::post('/najava', [StudentLoginController::class, 'store'])
        ->middleware('throttle:student-login')
        ->name('student.login.store');

    Route::get('/registracija-kandidat', [RegisterController::class, 'create'])->name('student.register');
    Route::post('/registracija-kandidat', [RegisterController::class, 'store'])
        ->middleware('throttle:student-register')
        ->name('student.register.store');

    Route::get('/zaboravena-lozinka', [PasswordResetController::class, 'requestForm'])->name('student.password.request');
    Route::post('/zaboravena-lozinka', [PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:student-password')
        ->name('student.password.email');
    Route::get('/nova-lozinka/{token}', [PasswordResetController::class, 'resetForm'])->name('student.password.reset');
    Route::post('/nova-lozinka', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:student-password')
        ->name('student.password.update');
});

Route::get('/potvrdi-email', [EmailVerificationController::class, 'notice'])->name('verification.notice');
Route::get('/potvrdi-email/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');
Route::post('/potvrdi-email/prati', [EmailVerificationController::class, 'send'])
    ->middleware('throttle:6,1')
    ->name('verification.send');

Route::middleware(['auth', 'student'])->group(function () {
    Route::post('/odjava', [StudentLoginController::class, 'destroy'])->name('student.logout');
});

Route::middleware(['auth', 'student', 'verified'])->group(function () {
    Route::get('/smetka', [DashboardController::class, 'show'])->name('student.dashboard');
    Route::get('/smetka/profil', [ProfileController::class, 'edit'])->name('student.profile');
    Route::put('/smetka/profil', [ProfileController::class, 'update'])->name('student.profile.update');
    Route::put('/smetka/profil/lozinka', [ProfileController::class, 'updatePassword'])->name('student.profile.password');
    Route::get('/smetka/e-test', [StudentEtestController::class, 'show'])->name('student.etest');
    Route::post('/smetka/e-test', [ExamController::class, 'store'])->name('student.exam.store');
    Route::get('/smetka/istorija', [ExamHistoryController::class, 'index'])->name('student.history');
    Route::get('/smetka/e-test/{examAttempt}', [ExamController::class, 'show'])
        ->whereNumber('examAttempt')
        ->name('student.exam.show');
    Route::post('/smetka/e-test/{examAttempt}/odgovor', [ExamController::class, 'answer'])
        ->whereNumber('examAttempt')
        ->name('student.exam.answer');
    Route::post('/smetka/e-test/{examAttempt}/predadi', [ExamController::class, 'submit'])
        ->whereNumber('examAttempt')
        ->name('student.exam.submit');
    Route::get('/smetka/e-test/{examAttempt}/rezultat', [ExamController::class, 'result'])
        ->whereNumber('examAttempt')
        ->name('student.exam.result');
    Route::get('/smetka/e-test/{examAttempt}/pregled', [ExamController::class, 'review'])
        ->whereNumber('examAttempt')
        ->name('student.exam.review');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', fn () => redirect()->route('admin.conversations.index'))->name('admin.home');
    Route::post('/admin/logout', [LoginController::class, 'destroy'])->name('admin.logout');
    Route::get('/admin/razgovori', [ConversationController::class, 'index'])->name('admin.conversations.index');
    Route::get('/admin/analitika', [AnalyticsController::class, 'index'])->name('admin.analytics.index');
    Route::get('/admin/razgovori/{conversation}', [ConversationController::class, 'show'])
        ->whereNumber('conversation')
        ->name('admin.conversations.show');
    Route::get('/admin/prasanja', [TheoryQuestionController::class, 'index'])->name('admin.questions.index');
    Route::get('/admin/prasanja/{theoryQuestion}/uredi', [TheoryQuestionController::class, 'edit'])
        ->whereNumber('theoryQuestion')
        ->name('admin.questions.edit');
    Route::put('/admin/prasanja/{theoryQuestion}', [TheoryQuestionController::class, 'update'])
        ->whereNumber('theoryQuestion')
        ->name('admin.questions.update');
});

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/kategorii', [PageController::class, 'categories'])->name('categories');
Route::get('/tim', [PageController::class, 'team'])->name('team');
Route::get('/e-test', [PageController::class, 'etest'])->name('etest');
Route::get('/video', [PageController::class, 'videos'])->name('videos');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/kontakt', [ContactController::class, 'show'])->name('contact');
Route::post('/kontakt/proverka', [ContactController::class, 'refresh'])
    ->middleware('throttle:30,10')
    ->name('contact.challenge');
Route::post('/kontakt', [ContactController::class, 'store'])
    ->middleware('throttle:contact-form')
    ->name('contact.store');
Route::redirect('/registracija', '/kontakt');
Route::get('/{slug}', [PageController::class, 'category'])
    ->whereIn('slug', $categories)
    ->name('category');

Route::redirect('/index.html', '/');
Route::redirect('/kategorii.html', '/kategorii');
Route::redirect('/tim.html', '/tim');
Route::redirect('/e-test.html', '/e-test');
Route::redirect('/video.html', '/video');
Route::redirect('/blog.html', '/blog');
Route::redirect('/kontakt.html', '/kontakt');
Route::redirect('/registracija.html', '/kontakt');
foreach ($categories as $slug) {
    Route::redirect('/'.$slug.'.html', '/'.$slug);
}
