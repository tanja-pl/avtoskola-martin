<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Внесете ја тековната лозинка.',
            'current_password.current_password' => 'Тековната лозинка не е точна.',
            'password.required' => 'Внесете нова лозинка.',
            'password.confirmed' => 'Лозинките не се совпаѓаат.',
            'password.min' => 'Лозинката мора да има најмалку 8 карактери.',
            'password.letters' => 'Лозинката мора да содржи барем една буква.',
            'password.numbers' => 'Лозинката мора да содржи барем еден број.',
        ];
    }
}
