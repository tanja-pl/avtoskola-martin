<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\UpdatePasswordRequest;
use App\Http\Requests\Student\UpdateProfileRequest;
use App\Support\Theory\TheoryCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, TheoryCatalog $catalog): View
    {
        return view('student.profile', [
            'student' => $request->user(),
            'categories' => $catalog->categories(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $student = $request->user();

        $student->forceFill([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'name' => $data['first_name'].' '.$data['last_name'],
            'preferred_category' => $data['preferred_category'] ?: null,
        ])->save();

        return back()->with('status', 'Профилот е зачуван.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->forceFill([
            'password' => $request->validated('password'),
        ])->save();

        return back()->with('status', 'Лозинката е променета.');
    }
}
