<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\RegisterRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()->to(route('etest').'#registracija');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['first_name', 'last_name', 'email', 'password']);

        $user = User::query()->create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'name' => $data['first_name'].' '.$data['last_name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => User::ROLE_STUDENT,
        ]);

        event(new Registered($user));

        $request->session()->put('verification.email', $user->email);

        return redirect()
            ->route('verification.notice')
            ->with('status', 'Ви испративме линк за потврда на е-поштата. Линкот истекува за 60 минути.');
    }
}
