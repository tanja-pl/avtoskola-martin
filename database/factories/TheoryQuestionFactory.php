<?php

namespace Database\Factories;

use App\Models\TheoryQuestion;
use App\Models\TheoryQuestionOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TheoryQuestion>
 */
class TheoryQuestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'official_number' => fake()->unique()->numberBetween(1, 5000),
            'type' => TheoryQuestion::TYPE_CHOICE,
            'prompt' => 'Тест прашање за проверка на системот?',
            'image_path' => null,
            'category_tags' => ['Б'],
            'points' => 2,
            'allows_multiple' => false,
            'correct_text' => null,
            'is_active' => true,
        ];
    }

    public function choice(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TheoryQuestion::TYPE_CHOICE,
            'allows_multiple' => false,
            'correct_text' => null,
        ])->afterCreating(function (TheoryQuestion $question): void {
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_CHOICE,
                'label' => 'Прва понудена опција',
                'sort_order' => 0,
                'is_correct' => false,
            ]);
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_CHOICE,
                'label' => 'Втора понудена опција',
                'sort_order' => 1,
                'is_correct' => true,
            ]);
        });
    }

    public function multipleChoice(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TheoryQuestion::TYPE_CHOICE,
            'allows_multiple' => true,
            'correct_text' => null,
        ])->afterCreating(function (TheoryQuestion $question): void {
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_CHOICE,
                'label' => 'Прв точен',
                'sort_order' => 0,
                'is_correct' => true,
            ]);
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_CHOICE,
                'label' => 'Втор точен',
                'sort_order' => 1,
                'is_correct' => true,
            ]);
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_CHOICE,
                'label' => 'Погрешен',
                'sort_order' => 2,
                'is_correct' => false,
            ]);
        });
    }

    public function matching(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TheoryQuestion::TYPE_MATCHING,
            'prompt' => 'Поврзете го знакот со точниот назив.',
            'allows_multiple' => true,
            'points' => 8,
        ])->afterCreating(function (TheoryQuestion $question): void {
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_MATCH_PROMPT,
                'official_answer_id' => 11,
                'label' => null,
                'image_path' => 'images/theory/sign-a.jpg',
                'sort_order' => 0,
                'correct_match_official_id' => 21,
            ]);
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_MATCH_CHOICE,
                'official_answer_id' => 21,
                'label' => 'Задолжително запирање',
                'sort_order' => 0,
            ]);
            TheoryQuestionOption::factory()->for($question, 'question')->create([
                'kind' => TheoryQuestionOption::KIND_MATCH_CHOICE,
                'official_answer_id' => 22,
                'label' => 'Забранет сообраќај',
                'sort_order' => 1,
            ]);
        });
    }

    public function sequenceQuestion(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => TheoryQuestion::TYPE_SEQUENCE,
            'prompt' => 'Впишете го редоследот на минување.',
            'correct_text' => '312',
            'points' => 6,
            'allows_multiple' => false,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
