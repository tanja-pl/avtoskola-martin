<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'exam_attempt_id',
    'theory_question_id',
    'position',
    'option_order',
    'answer',
    'is_correct',
    'earned_points',
    'answered_at',
])]
class ExamAttemptQuestion extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'option_order' => 'array',
            'answer' => 'array',
            'is_correct' => 'boolean',
            'answered_at' => 'datetime',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(TheoryQuestion::class, 'theory_question_id');
    }

    public function isAnswered(): bool
    {
        $answer = $this->answer;

        if ($answer === null || $answer === []) {
            return false;
        }

        if (array_key_exists('value', $answer)) {
            return trim((string) $answer['value']) !== '';
        }

        if (array_key_exists('selected', $answer)) {
            return $answer['selected'] !== [];
        }

        if (array_key_exists('matches', $answer)) {
            return $answer['matches'] !== [];
        }

        return false;
    }
}
