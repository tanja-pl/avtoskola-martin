<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $website = $this->input('website');
        if (is_array($website) || (is_string($website) && trim($website) !== '')) {
            throw new HttpResponseException(
                redirect()->route('student.verification.notice')
                    ->with('status', 'Проверете ја вашата е-пошта за линкот за потврда.')
            );
        }

        $this->merge([
            'first_name' => trim((string) $this->input('first_name', '')),
            'last_name' => trim((string) $this->input('last_name', '')),
            'email' => strtolower(trim((string) $this->input('email', ''))),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\p{L} .\'’\-]+$/u'],
            'last_name' => ['required', 'string', 'min:2', 'max:80', 'regex:/^[\p{L} .\'’\-]+$/u'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'website' => ['nullable', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Внесете име.',
            'first_name.min' => 'Името е прекратко.',
            'first_name.max' => 'Името е предолго.',
            'first_name.regex' => 'Името може да содржи само букви.',
            'last_name.required' => 'Внесете презиме.',
            'last_name.min' => 'Презимето е прекратко.',
            'last_name.max' => 'Презимето е предолго.',
            'last_name.regex' => 'Презимето може да содржи само букви.',
            'email.required' => 'Внесете е-пошта.',
            'email.email' => 'Внесете валидна е-пошта.',
            'email.max' => 'Е-поштата е предолга.',
            'email.unique' => 'Веќе постои сметка со оваа е-пошта.',
            'password.required' => 'Внесете лозинка.',
            'password.confirmed' => 'Лозинките не се совпаѓаат.',
            'password.min' => 'Лозинката мора да има најмалку 8 карактери.',
            'password.letters' => 'Лозинката мора да содржи барем една буква.',
            'password.numbers' => 'Лозинката мора да содржи барем еден број.',
        ];
    }
}
