<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        RateLimiter::for('contact-form', function (Request $request) {
            $ip = (string) $request->ip();

            return [
                Limit::perMinutes(10, 5)->by('contact-burst:'.$ip),
                Limit::perHour(8)->by('contact-hour:'.$ip),
                Limit::perDay(20)->by('contact-day:'.$ip),
            ];
        });

        RateLimiter::for('student-login', function (Request $request) {
            return Limit::perMinute(5)->by(Str::transliterate(
                Str::lower($request->string('email')->toString()).'|'.$request->ip()
            ));
        });

        RateLimiter::for('student-register', function (Request $request) {
            return Limit::perMinute(5)->by((string) $request->ip());
        });

        RateLimiter::for('student-password', function (Request $request) {
            return Limit::perMinute(5)->by(Str::transliterate(
                Str::lower($request->string('email')->toString()).'|'.$request->ip()
            ));
        });

        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            $minutes = (int) config('auth.verification.expire', 60);

            return (new MailMessage)
                ->subject('Потврдете ја е-поштата — Автошкола Мартин')
                ->greeting('Здраво!')
                ->line('Ви благодариме што се регистриравте за е-тестовите на Автошкола Мартин.')
                ->action('Потврди е-пошта', $url)
                ->line('Линкот истекува за '.$minutes.' минути.')
                ->line('Ако не сте креирале сметка, нема потреба од никакво дејство.')
                ->salutation('Автошкола Мартин');
        });

        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return url(route('student.password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('student.password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
            $minutes = (int) config('auth.passwords.users.expire', 60);

            return (new MailMessage)
                ->subject('Нова лозинка — Автошкола Мартин')
                ->greeting('Здраво!')
                ->line('Добивме барање за нова лозинка на вашата сметка.')
                ->action('Постави нова лозинка', $url)
                ->line('Линкот истекува за '.$minutes.' минути.')
                ->line('Ако не сте побарале нова лозинка, нема потреба од никакво дејство.')
                ->salutation('Автошкола Мартин');
        });
    }
}
