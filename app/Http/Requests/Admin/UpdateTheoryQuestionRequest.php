<?php

namespace App\Http\Requests\Admin;

use App\Models\TheoryQuestion;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTheoryQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $question = $this->route('theoryQuestion');
        $type = $question instanceof TheoryQuestion ? $question->type : null;

        return [
            'prompt' => ['required', 'string', 'max:5000'],
            'points' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['sometimes', 'boolean'],
            'allows_multiple' => ['sometimes', 'boolean'],
            'correct_text' => [$type === TheoryQuestion::TYPE_SEQUENCE ? 'required' : 'nullable', 'string', 'max:40'],
            'category_tags' => ['required', 'string', 'max:80'],
            'options' => ['nullable', 'array'],
            'options.*.label' => ['nullable', 'string', 'max:1000'],
            'options.*.is_correct' => ['sometimes', 'boolean'],
            'options.*.correct_match_official_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'prompt.required' => 'Внесете го текстот на прашањето.',
            'points.required' => 'Внесете поени.',
            'category_tags.required' => 'Внесете категории.',
            'correct_text.required' => 'Внесете го точниот одговор.',
        ];
    }
}
