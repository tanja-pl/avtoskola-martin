<?php

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\EnsureUserIsStudent;
use App\Http\Middleware\RedirectLoopbackIp;
use App\Http\Middleware\TrackSiteVisit;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureUserIsAdmin::class,
            'student' => EnsureUserIsStudent::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin', 'admin/*')) {
                return route('admin.login');
            }

            return route('student.login');
        });

        $middleware->redirectUsersTo(function () {
            $user = auth()->user();

            if ($user instanceof User && $user->isAdmin()) {
                return route('admin.conversations.index');
            }

            if ($user instanceof User && $user->isStudent() && ! $user->hasVerifiedEmail()) {
                return route('verification.notice');
            }

            return route('student.dashboard');
        });

        $middleware->prepend(RedirectLoopbackIp::class);
        $middleware->web(append: [
            TrackSiteVisit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (InvalidSignatureException $exception, Request $request) {
            if (! $request->routeIs('verification.verify')) {
                return null;
            }

            return response()->view('student.verify-expired', status: 403);
        });

        $exceptions->respond(function (Response $response) {
            if ($response->getStatusCode() !== 429 || ! request()->is('kontakt', 'kontakt/*')) {
                return $response;
            }

            $message = 'Премногу обиди. Почекајте неколку минути и обидете се повторно.';

            if (request()->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $message,
                ], 429);
            }

            return redirect()->route('contact')->withErrors(['message' => $message]);
        });
    })->create();
