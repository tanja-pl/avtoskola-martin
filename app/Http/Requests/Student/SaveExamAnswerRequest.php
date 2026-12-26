<?php

namespace App\Http\Requests\Student;

use App\Models\ExamAttempt;
use App\Models\ExamAttemptQuestion;
use App\Models\TheoryQuestion;
use App\Models\TheoryQuestionOption;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveExamAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        $attempt = $this->route('examAttempt');

        return $attempt instanceof ExamAttempt
            && ($this->user()?->can('update', $attempt) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'position' => ['required', 'integer', 'min:1'],
            'selected' => ['nullable', 'array'],
            'selected.*' => ['integer'],
            'matches' => ['nullable', 'array'],
            'matches.*' => ['nullable', 'integer'],
            'value' => ['nullable', 'string', 'max:40'],
            'direction' => ['nullable', 'in:stay,prev,next,goto'],
            'goto' => ['nullable', 'integer', 'min:1'],
            'finish' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $attemptQuestion = $this->attemptQuestion();

                if ($attemptQuestion === null) {
                    $validator->errors()->add('position', 'Прашањето не е дел од овој тест.');

                    return;
                }

                $question = $attemptQuestion->question;
                $allowed = $question->options->pluck('id')->all();

                if ($question->type === TheoryQuestion::TYPE_CHOICE) {
                    foreach ($this->input('selected', []) as $id) {
                        if (! in_array((int) $id, $allowed, true)) {
                            $validator->errors()->add('selected', 'Избраниот одговор не е валиден.');
                        }
                    }

                    if (! $question->allows_multiple && count($this->input('selected', [])) > 1) {
                        $validator->errors()->add('selected', 'За ова прашање може да се избере само еден одговор.');
                    }
                }

                if ($question->type === TheoryQuestion::TYPE_MATCHING) {
                    $promptIds = $question->options
                        ->where('kind', TheoryQuestionOption::KIND_MATCH_PROMPT)
                        ->pluck('id')
                        ->all();
                    $choiceIds = $question->options
                        ->where('kind', TheoryQuestionOption::KIND_MATCH_CHOICE)
                        ->pluck('id')
                        ->all();

                    foreach ($this->input('matches', []) as $promptId => $choiceId) {
                        if (! in_array((int) $promptId, $promptIds, true) || ($choiceId !== null && $choiceId !== '' && ! in_array((int) $choiceId, $choiceIds, true))) {
                            $validator->errors()->add('matches', 'Поврзувањето не е валидно.');
                        }
                    }
                }
            },
        ];
    }

    public function attemptQuestion(): ?ExamAttemptQuestion
    {
        $attempt = $this->route('examAttempt');

        if (! $attempt instanceof ExamAttempt) {
            return null;
        }

        return $attempt->questions()
            ->with('question.options')
            ->where('position', $this->integer('position'))
            ->first();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function storedAnswer(): ?array
    {
        $question = $this->attemptQuestion()?->question;

        if ($question === null) {
            return null;
        }

        if ($question->type === TheoryQuestion::TYPE_CHOICE) {
            $selected = collect($this->input('selected', []))
                ->map(fn ($id): int => (int) $id)
                ->unique()
                ->values()
                ->all();

            return $selected === [] ? null : ['selected' => $selected];
        }

        if ($question->type === TheoryQuestion::TYPE_MATCHING) {
            $matches = [];

            foreach ($this->input('matches', []) as $promptId => $choiceId) {
                if ($choiceId === null || $choiceId === '') {
                    continue;
                }

                $matches[(string) (int) $promptId] = (int) $choiceId;
            }

            return $matches === [] ? null : ['matches' => $matches];
        }

        $value = trim((string) $this->input('value', ''));

        return $value === '' ? null : ['value' => $value];
    }
}
