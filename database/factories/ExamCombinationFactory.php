<?php

namespace Database\Factories;

use App\Models\ExamCombination;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExamCombination>
 */
class ExamCombinationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bank' => 'B',
            'number' => fake()->unique()->numberBetween(1, 25),
        ];
    }
}
