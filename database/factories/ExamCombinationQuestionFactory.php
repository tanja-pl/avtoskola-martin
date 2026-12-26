<?php

namespace Database\Factories;

use App\Models\ExamCombination;
use App\Models\ExamCombinationQuestion;
use App\Models\TheoryQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamCombinationQuestion>
 */
class ExamCombinationQuestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'exam_combination_id' => ExamCombination::factory(),
            'theory_question_id' => TheoryQuestion::factory(),
            'position' => 1,
        ];
    }
}
