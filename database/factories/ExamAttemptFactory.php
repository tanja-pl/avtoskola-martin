<?php

namespace Database\Factories;

use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamAttempt>
 */
class ExamAttemptFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student(),
            'category' => 'B',
            'status' => ExamAttempt::STATUS_IN_PROGRESS,
            'started_at' => now(),
            'expires_at' => now()->addMinutes(60),
            'submitted_at' => null,
            'duration_minutes' => 60,
            'pass_percent' => 90,
            'question_count' => 1,
            'max_points' => 2,
            'earned_points' => null,
            'correct_count' => null,
            'incorrect_count' => null,
            'unanswered_count' => null,
            'score_percent' => null,
            'passed' => null,
            'allow_review' => true,
            'show_correct_answers' => true,
        ];
    }

    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ExamAttempt::STATUS_SUBMITTED,
            'submitted_at' => now(),
            'earned_points' => 2,
            'correct_count' => 1,
            'incorrect_count' => 0,
            'unanswered_count' => 0,
            'score_percent' => 100,
            'passed' => true,
        ]);
    }
}
