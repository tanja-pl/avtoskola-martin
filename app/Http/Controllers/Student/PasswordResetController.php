<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function requestForm(): View
    {
        return view('student.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Внесете е-пошта.',
            'email.email' => 'Внесете валидна е-пошта.',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $user = User::query()->where('email', $email)->first();

        if ($user instanceof User && $user->isStudent()) {
            Password::sendResetLink(['email' => $email]);
        }

        return back()->with('status', 'Ако постои сметка со оваа е-пошта, испративме линк за нова лозинка.');
    }

    public function resetForm(Request $request, string $token): View
    {
        return view('student.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ], [
            'email.required' => 'Внесете е-пошта.',
            'email.email' => 'Внесете валидна е-пошта.',
            'password.required' => 'Внесете лозинка.',
            'password.confirmed' => 'Лозинките не се совпаѓаат.',
            'password.min' => 'Лозинката мора да има најмалку 8 карактери.',
            'password.letters' => 'Лозинката мора да содржи барем една буква.',
            'password.numbers' => 'Лозинката мора да содржи барем еден број.',
        ]);

        $email = strtolower(trim((string) $request->input('email')));
        $user = User::query()->where('email', $email)->first();

        if (! $user instanceof User || ! $user->isStudent()) {
            return back()->withErrors(['email' => 'Линкот за нова лозинка е неважечки или истечен.']);
        }

        $status = Password::reset(
            [
                'email' => $email,
                'password' => $request->input('password'),
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $request->input('token'),
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'Линкот за нова лозинка е неважечки или истечен.']);
        }

        return redirect()
            ->route('student.login')
            ->with('status', 'Лозинката е променета. Најавете се со новата лозинка.');
    }
}
