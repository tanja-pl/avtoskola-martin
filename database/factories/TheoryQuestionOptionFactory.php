<?php

namespace Database\Factories;

use App\Models\TheoryQuestion;
use App\Models\TheoryQuestionOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TheoryQuestionOption>
 */
class TheoryQuestionOptionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'theory_question_id' => TheoryQuestion::factory(),
            'kind' => TheoryQuestionOption::KIND_CHOICE,
            'official_answer_id' => fake()->unique()->numberBetween(1000, 90000),
            'label' => fake()->sentence(4),
            'image_path' => null,
            'sort_order' => 0,
            'is_correct' => false,
            'correct_match_official_id' => null,
        ];
    }
}
