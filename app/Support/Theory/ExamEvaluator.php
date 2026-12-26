<?php

namespace App\Support\Theory;

use App\Models\ExamAttempt;
use App\Models\ExamAttemptQuestion;
use App\Models\TheoryQuestion;
use App\Models\TheoryQuestionOption;
use Illuminate\Support\Facades\DB;

class ExamEvaluator
{
    public function submit(ExamAttempt $attempt): ExamAttempt
    {
        return DB::transaction(function () use ($attempt): ExamAttempt {
            $locked = ExamAttempt::query()->whereKey($attempt->id)->lockForUpdate()->firstOrFail();

            if ($locked->isSubmitted()) {
                return $locked;
            }

            $locked->load(['questions.question.options']);

            $earned = 0;
            $correct = 0;
            $incorrect = 0;
            $unanswered = 0;
            $maxPoints = 0;

            foreach ($locked->questions as $attemptQuestion) {
                $question = $attemptQuestion->question;
                $maxPoints += (int) $question->points;
                $isAnswered = $attemptQuestion->isAnswered();
                $isCorrect = $isAnswered && $this->isCorrect($attemptQuestion);
                $points = $isCorrect ? (int) $question->points : 0;

                $attemptQuestion->forceFill([
                    'is_correct' => $isCorrect,
                    'earned_points' => $points,
                ])->save();

                $earned += $points;

                if (! $isAnswered) {
                    $unanswered++;
                } elseif ($isCorrect) {
                    $correct++;
                } else {
                    $incorrect++;
                }
            }

            $percent = $maxPoints > 0 ? round(($earned / $maxPoints) * 100, 2) : 0.0;

            $locked->forceFill([
                'status' => ExamAttempt::STATUS_SUBMITTED,
                'submitted_at' => now(),
                'max_points' => $maxPoints,
                'earned_points' => $earned,
                'correct_count' => $correct,
                'incorrect_count' => $incorrect,
                'unanswered_count' => $unanswered,
                'score_percent' => $percent,
                'passed' => $percent >= (float) $locked->pass_percent,
            ])->save();

            return $locked->fresh(['questions.question.options']) ?? $locked;
        });
    }

    public function submitIfExpired(ExamAttempt $attempt): ExamAttempt
    {
        if ($attempt->isInProgress() && $attempt->hasExpired()) {
            return $this->submit($attempt);
        }

        return $attempt;
    }

    private function isCorrect(ExamAttemptQuestion $attemptQuestion): bool
    {
        $question = $attemptQuestion->question;
        $answer = $attemptQuestion->answer ?? [];

        return match ($question->type) {
            TheoryQuestion::TYPE_CHOICE => $this->choiceIsCorrect($question, $answer),
            TheoryQuestion::TYPE_MATCHING => $this->matchingIsCorrect($question, $answer),
            TheoryQuestion::TYPE_SEQUENCE => $this->sequenceIsCorrect($question, $answer),
            default => false,
        };
    }

    /**
     * @param  array<string, mixed>  $answer
     */
    private function choiceIsCorrect(TheoryQuestion $question, array $answer): bool
    {
        $selected = collect($answer['selected'] ?? [])
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $correct = $question->options
            ->where('kind', TheoryQuestionOption::KIND_CHOICE)
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->sort()
            ->values()
            ->all();

        return $selected === $correct && $correct !== [];
    }

    /**
     * @param  array<string, mixed>  $answer
     */
    private function matchingIsCorrect(TheoryQuestion $question, array $answer): bool
    {
        $matches = $answer['matches'] ?? [];
        $prompts = $question->options->where('kind', TheoryQuestionOption::KIND_MATCH_PROMPT);
        $choices = $question->options->where('kind', TheoryQuestionOption::KIND_MATCH_CHOICE)->keyBy('id');

        if ($prompts->isEmpty()) {
            return false;
        }

        foreach ($prompts as $prompt) {
            $choiceId = (int) ($matches[(string) $prompt->id] ?? $matches[$prompt->id] ?? 0);
            $choice = $choices->get($choiceId);

            if ($choice === null || (int) $choice->official_answer_id !== (int) $prompt->correct_match_official_id) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $answer
     */
    private function sequenceIsCorrect(TheoryQuestion $question, array $answer): bool
    {
        $given = preg_replace('/\s+/', '', (string) ($answer['value'] ?? '')) ?? '';
        $expected = preg_replace('/\s+/', '', (string) $question->correct_text) ?? '';

        return $given !== '' && $given === $expected;
    }
}
