<?php

namespace App\Http\Requests\Student;

use App\Support\Theory\TheoryCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStudent() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'first_name' => trim((string) $this->input('first_name', '')),
            'last_name' => trim((string) $this->input('last_name', '')),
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
            'preferred_category' => ['nullable', 'string', Rule::in(app(TheoryCatalog::class)->keys())],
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
            'first_name.regex' => 'Името може да содржи само букви.',
            'last_name.required' => 'Внесете презиме.',
            'last_name.min' => 'Презимето е прекратко.',
            'last_name.regex' => 'Презимето може да содржи само букви.',
            'preferred_category.in' => 'Избраната категорија не е достапна.',
        ];
    }
}
