<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EmailVerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user instanceof User && $user->isStudent() && $user->hasVerifiedEmail()) {
            return redirect()->route('student.dashboard');
        }

        if ($user instanceof User && $user->isAdmin()) {
            return redirect()->route('admin.conversations.index');
        }

        $email = $user instanceof User ? $user->email : $request->session()->get('verification.email');

        return view('student.verify-email', [
            'email' => is_string($email) ? $email : null,
        ]);
    }

    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = User::query()->find($id);

        if (! $user instanceof User || ! $user->isStudent()) {
            abort(403);
        }

        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('verification.email');

        return redirect()
            ->route('student.dashboard')
            ->with('status', 'Е-поштата е потврдена. Добредојдовте!');
    }

    public function send(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user instanceof User && $user->isStudent()) {
            if ($user->hasVerifiedEmail()) {
                return redirect()->route('student.dashboard');
            }

            $user->sendEmailVerificationNotification();

            return back()->with('status', 'Испративме нов линк за потврда. Проверете ја е-поштата.');
        }

        $email = strtolower(trim((string) $request->input('email', $request->session()->get('verification.email', ''))));

        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Внесете е-пошта.',
            'email.email' => 'Внесете валидна е-пошта.',
        ]);

        $student = User::query()
            ->where('email', $email)
            ->where('role', User::ROLE_STUDENT)
            ->first();

        if ($student instanceof User && ! $student->hasVerifiedEmail()) {
            $student->sendEmailVerificationNotification();
            $request->session()->put('verification.email', $student->email);
        }

        return back()->with('status', 'Ако постои непотврдена сметка, испративме нов линк за потврда.');
    }
}
