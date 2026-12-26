<?php

namespace App\Http\Requests\Student;

use App\Models\ExamCombination;
use App\Support\Theory\TheoryCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StartExamRequest extends FormRequest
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
        $catalog = app(TheoryCatalog::class);
        $category = (string) $this->input('category');
        $usesCombinations = $catalog->usesCombinations($category);

        return [
            'category' => ['required', 'string', Rule::in($catalog->keys())],
            'combination_id' => [
                Rule::requiredIf($usesCombinations),
                'nullable',
                'integer',
                Rule::exists('exam_combinations', 'id'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category.required' => 'Изберете категорија.',
            'category.in' => 'Избраната категорија не е достапна.',
            'combination_id.required' => 'Изберете тест.',
            'combination_id.exists' => 'Избраниот тест не е достапен.',
        ];
    }

    /**
     * @return list<callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $catalog = app(TheoryCatalog::class);
                $category = (string) $this->validated('category');

                if (! $catalog->usesCombinations($category)) {
                    return;
                }

                $combination = ExamCombination::query()->find($this->integer('combination_id'));
                $bank = $catalog->combinationBank($category);

                if (! $combination instanceof ExamCombination || $combination->bank !== $bank) {
                    $validator->errors()->add('combination_id', 'Избраниот тест не припаѓа на оваа категорија.');
                }
            },
        ];
    }
}
