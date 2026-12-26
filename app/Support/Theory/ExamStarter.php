<?php

namespace App\Support\Theory;

use App\Models\ExamAttempt;
use App\Models\ExamAttemptQuestion;
use App\Models\ExamCombination;
use App\Models\TheoryQuestion;
use App\Models\TheoryQuestionOption;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ExamStarter
{
    public function __construct(private TheoryCatalog $catalog) {}

    public function start(User $user, string $categoryKey, ?int $combinationId = null): ExamAttempt
    {
        $existing = ExamAttempt::query()
            ->whereBelongsTo($user)
            ->where('status', ExamAttempt::STATUS_IN_PROGRESS)
            ->latest('id')
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        $category = $this->catalog->category($categoryKey);

        if ($category === null) {
            throw new RuntimeException('Непозната категорија.');
        }

        $combination = null;
        $selected = $this->catalog->usesCombinations($categoryKey)
            ? $this->questionsFromCombination($categoryKey, $combinationId, $combination)
            : $this->randomQuestions($category);

        $needed = $selected->count();

        return DB::transaction(function () use ($user, $categoryKey, $selected, $needed, $combination): ExamAttempt {
            $duration = (int) config('theory.duration_minutes');
            $attempt = ExamAttempt::query()->create([
                'user_id' => $user->id,
                'category' => $categoryKey,
                'exam_combination_id' => $combination?->id,
                'combination_number' => $combination?->number,
                'status' => ExamAttempt::STATUS_IN_PROGRESS,
                'started_at' => now(),
                'expires_at' => now()->addMinutes($duration),
                'duration_minutes' => $duration,
                'pass_percent' => (int) config('theory.pass_percent'),
                'question_count' => $needed,
                'max_points' => $selected->sum('points'),
                'allow_review' => (bool) config('theory.allow_review'),
                'show_correct_answers' => (bool) config('theory.show_correct_answers'),
            ]);

            foreach ($selected as $index => $question) {
                ExamAttemptQuestion::query()->create([
                    'exam_attempt_id' => $attempt->id,
                    'theory_question_id' => $question->id,
                    'position' => $index + 1,
                    'option_order' => $this->optionOrder($question),
                ]);
            }

            return $attempt->fresh(['questions']) ?? $attempt;
        });
    }

    /**
     * @param  array{label: string, tags: list<string>, question_count: int}  $category
     * @return Collection<int, TheoryQuestion>
     */
    private function randomQuestions(array $category): Collection
    {
        $pool = $this->catalog->questionsForTags($category['tags']);
        $needed = (int) $category['question_count'];

        if ($pool->count() < $needed) {
            throw new RuntimeException('Нема доволно активни прашања за избраната категорија.');
        }

        return config('theory.shuffle_questions')
            ? $pool->shuffle()->take($needed)->values()
            : $pool->take($needed)->values();
    }

    /**
     * @return Collection<int, TheoryQuestion>
     */
    private function questionsFromCombination(string $categoryKey, ?int $combinationId, ?ExamCombination &$combination): Collection
    {
        $bank = $this->catalog->combinationBank($categoryKey);

        if ($combinationId === null || $bank === null) {
            throw new RuntimeException('Изберете тест.');
        }

        $combination = ExamCombination::query()
            ->where('bank', $bank)
            ->whereKey($combinationId)
            ->with(['questions.question.options'])
            ->first();

        if ($combination === null) {
            throw new RuntimeException('Избраниот тест не е достапен.');
        }

        $selected = $combination->questions
            ->map(fn ($slot) => $slot->question)
            ->filter()
            ->values();

        if ($selected->isEmpty()) {
            throw new RuntimeException('Избраниот тест нема прашања.');
        }

        return $selected;
    }

    /**
     * @return array<string, list<int>>
     */
    private function optionOrder(TheoryQuestion $question): array
    {
        $shuffle = (bool) config('theory.shuffle_answers');

        if ($question->type === TheoryQuestion::TYPE_CHOICE) {
            $ids = $question->options
                ->where('kind', TheoryQuestionOption::KIND_CHOICE)
                ->pluck('id')
                ->all();

            return ['choices' => $shuffle ? collect($ids)->shuffle()->values()->all() : $ids];
        }

        if ($question->type === TheoryQuestion::TYPE_MATCHING) {
            $prompts = $question->options
                ->where('kind', TheoryQuestionOption::KIND_MATCH_PROMPT)
                ->pluck('id')
                ->all();
            $choices = $question->options
                ->where('kind', TheoryQuestionOption::KIND_MATCH_CHOICE)
                ->pluck('id')
                ->all();

            return [
                'prompts' => $prompts,
                'choices' => $shuffle ? collect($choices)->shuffle()->values()->all() : $choices,
            ];
        }

        return [];
    }
}
