<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamCombination;
use App\Models\TheoryQuestion;
use App\Models\User;
use App\Support\Theory\CombinationGenerator;
use App\Support\Theory\CombinationVerifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TheoryCombinationTest extends TestCase
{
    use RefreshDatabase;

    public function test_generated_combinations_follow_the_official_distribution_rules(): void
    {
        $this->seedOfficialBank();

        app(CombinationGenerator::class)->generate();

        $this->assertSame([], app(CombinationVerifier::class)->issues());
        $this->assertSame(25, ExamCombination::query()->where('bank', 'A')->count());
        $this->assertSame(25, ExamCombination::query()->where('bank', 'B')->count());
        $this->assertSame(10, ExamCombination::query()->where('bank', 'C')->count());
        $this->assertSame(10, ExamCombination::query()->where('bank', 'D')->count());
        $this->assertSame(28, ExamCombination::query()->where('bank', 'A')->first()?->questions()->count());
        $this->assertSame(31, ExamCombination::query()->where('bank', 'B')->first()?->questions()->count());
        $this->assertSame(12, ExamCombination::query()->where('bank', 'C')->first()?->questions()->count());
        $this->assertSame(18, ExamCombination::query()->where('bank', 'D')->first()?->questions()->count());

        $removedFromA = array_merge(range(332, 349), range(426, 445), range(506, 525));
        $usedByA = ExamCombination::query()
            ->where('bank', 'A')
            ->with('questions.question')
            ->get()
            ->flatMap(fn (ExamCombination $combination) => $combination->questions->map(
                fn ($slot) => $slot->question?->official_number,
            ))
            ->all();

        $this->assertSame([], array_values(array_intersect($removedFromA, $usedByA)));
    }

    public function test_generate_adds_a_missing_bank_without_replacing_saved_combinations(): void
    {
        $this->seedOfficialBank();
        app(CombinationGenerator::class)->generate();

        $savedB = ExamCombination::query()
            ->where('bank', 'B')
            ->with('questions')
            ->orderBy('number')
            ->get()
            ->map(fn (ExamCombination $combination) => $combination->questions->pluck('theory_question_id')->all())
            ->all();

        ExamCombination::query()->where('bank', 'A')->each(
            fn (ExamCombination $combination) => $combination->questions()->delete(),
        );
        ExamCombination::query()->where('bank', 'A')->delete();

        $this->assertSame(70, app(CombinationGenerator::class)->generate());
        $this->assertSame(25, ExamCombination::query()->where('bank', 'A')->count());
        $this->assertSame(
            $savedB,
            ExamCombination::query()
                ->where('bank', 'B')
                ->with('questions')
                ->orderBy('number')
                ->get()
                ->map(fn (ExamCombination $combination) => $combination->questions->pluck('theory_question_id')->all())
                ->all(),
        );
    }

    public function test_student_sees_available_combinations_and_cannot_start_removed_categories(): void
    {
        $this->seedOfficialBank();
        app(CombinationGenerator::class)->generate();
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/smetka/e-test')
            ->assertOk()
            ->assertSee('25 тестови')
            ->assertSee('10 тестови')
            ->assertSee('data-combination-bank="A"', false)
            ->assertSee('28 прашања')
            ->assertSee('Тест 25')
            ->assertSee('Б автоматски')
            ->assertDontSee('value="BE"', false)
            ->assertDontSee('value="CE"', false);

        $this->actingAs($student)
            ->from('/smetka/e-test')
            ->post('/smetka/e-test', ['category' => 'BE'])
            ->assertRedirect('/smetka/e-test')
            ->assertSessionHasErrors('category');
    }

    public function test_student_can_choose_repeat_and_switch_combinations_without_restrictions(): void
    {
        $this->seedOfficialBank();
        app(CombinationGenerator::class)->generate();
        $student = User::factory()->student()->create();
        $first = ExamCombination::query()->where('bank', 'B')->where('number', 1)->firstOrFail();
        $second = ExamCombination::query()->where('bank', 'B')->where('number', 2)->firstOrFail();

        $this->actingAs($student)
            ->post('/smetka/e-test', [
                'category' => 'B',
                'combination_id' => $first->id,
            ])
            ->assertRedirect();

        $attempt = ExamAttempt::query()->firstOrFail();
        $this->assertSame(1, $attempt->combination_number);
        $this->assertSame(
            $first->questions()->orderBy('position')->pluck('theory_question_id')->all(),
            $attempt->questions()->orderBy('position')->pluck('theory_question_id')->all(),
        );

        $attempt->forceFill([
            'status' => ExamAttempt::STATUS_SUBMITTED,
            'submitted_at' => now(),
            'passed' => false,
            'score_percent' => 10,
            'earned_points' => 1,
            'correct_count' => 1,
            'incorrect_count' => 30,
            'unanswered_count' => 0,
        ])->save();

        $this->actingAs($student)
            ->post('/smetka/e-test', [
                'category' => 'B',
                'combination_id' => $first->id,
            ])
            ->assertRedirect();

        $this->assertSame(2, ExamAttempt::query()->count());

        ExamAttempt::query()->where('status', ExamAttempt::STATUS_IN_PROGRESS)->update([
            'status' => ExamAttempt::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        $this->actingAs($student)
            ->post('/smetka/e-test', [
                'category' => 'B_AUTO',
                'combination_id' => $second->id,
            ])
            ->assertRedirect();

        $latest = ExamAttempt::query()->latest('id')->firstOrFail();
        $this->assertSame('B_AUTO', $latest->category);
        $this->assertSame(2, $latest->combination_number);
        $this->assertSame(3, ExamAttempt::query()->count());
    }

    public function test_student_must_choose_a_combination_for_category_b(): void
    {
        $this->seedOfficialBank();
        app(CombinationGenerator::class)->generate();
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->from('/smetka/e-test')
            ->post('/smetka/e-test', ['category' => 'B'])
            ->assertRedirect('/smetka/e-test')
            ->assertSessionHasErrors('combination_id');
    }

    public function test_student_can_start_category_a_from_a_saved_combination(): void
    {
        $this->seedOfficialBank();
        app(CombinationGenerator::class)->generate();
        $student = User::factory()->student()->create();
        $combination = ExamCombination::query()->where('bank', 'A')->where('number', 1)->firstOrFail();

        $this->actingAs($student)
            ->post('/smetka/e-test', [
                'category' => 'A',
                'combination_id' => $combination->id,
            ])
            ->assertRedirect();

        $attempt = ExamAttempt::query()->firstOrFail();
        $this->assertSame('A', $attempt->category);
        $this->assertSame(1, $attempt->combination_number);
        $this->assertSame(28, $attempt->question_count);
        $this->assertSame(
            $combination->questions()->orderBy('position')->pluck('theory_question_id')->all(),
            $attempt->questions()->orderBy('position')->pluck('theory_question_id')->all(),
        );
    }

    private function seedOfficialBank(): void
    {
        foreach (range(1, 936) as $number) {
            TheoryQuestion::factory()->create([
                'official_number' => $number,
                'category_tags' => ['Б'],
            ]);
        }
    }
}
