<?php

namespace App\Models;

use App\Policies\ExamAttemptPolicy;
use Database\Factories\ExamAttemptFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'category',
    'exam_combination_id',
    'combination_number',
    'status',
    'started_at',
    'expires_at',
    'submitted_at',
    'duration_minutes',
    'pass_percent',
    'question_count',
    'max_points',
    'earned_points',
    'correct_count',
    'incorrect_count',
    'unanswered_count',
    'score_percent',
    'passed',
    'allow_review',
    'show_correct_answers',
])]
#[UsePolicy(ExamAttemptPolicy::class)]
class ExamAttempt extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_SUBMITTED = 'submitted';

    /** @use HasFactory<ExamAttemptFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'submitted_at' => 'datetime',
            'passed' => 'boolean',
            'allow_review' => 'boolean',
            'show_correct_answers' => 'boolean',
            'score_percent' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExamAttemptQuestion::class)->orderBy('position');
    }

    public function combination(): BelongsTo
    {
        return $this->belongsTo(ExamCombination::class, 'exam_combination_id');
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS;
    }

    public function isSubmitted(): bool
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function hasExpired(): bool
    {
        return $this->expires_at !== null && now()->greaterThanOrEqualTo($this->expires_at);
    }
}
