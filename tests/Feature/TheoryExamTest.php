<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\ExamCombination;
use App\Models\TheoryQuestion;
use App\Models\User;
use App\Support\Theory\CombinationGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TheoryExamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'theory.shuffle_questions' => false,
            'theory.shuffle_answers' => false,
            'theory.pass_percent' => 90,
            'theory.duration_minutes' => 45,
            'theory.allow_review' => true,
            'theory.show_correct_answers' => true,
            'theory.categories.B.question_count' => 1,
            'theory.combination_banks' => [
                'B' => [
                    'combination_count' => 1,
                    'positions' => [
                        1 => [10, 10],
                    ],
                ],
            ],
        ]);
    }

    public function test_guest_cannot_start_a_theory_test(): void
    {
        $this->post('/smetka/e-test', ['category' => 'B'])
            ->assertRedirect(route('student.login'));
    }

    public function test_student_can_start_answer_and_submit_a_test_with_backend_scoring(): void
    {
        $this->freezeTime();
        $student = User::factory()->student()->create();
        $question = $this->makeBankQuestion(['points' => 2]);
        $combination = $this->makeCombination();
        $correctId = $question->options()->where('is_correct', true)->value('id');

        $this->actingAs($student)
            ->post('/smetka/e-test', [
                'category' => 'B',
                'combination_id' => $combination->id,
            ])
            ->assertRedirect();

        $attempt = ExamAttempt::query()->first();
        $this->assertNotNull($attempt);
        $this->assertSame(ExamAttempt::STATUS_IN_PROGRESS, $attempt->status);
        $this->assertSame($combination->id, $attempt->exam_combination_id);

        $this->actingAs($student)
            ->get('/smetka/e-test/'.$attempt->id)
            ->assertOk()
            ->assertSee($question->prompt)
            ->assertSee('Втора понудена опција')
            ->assertDontSee('Ваш одговор')
            ->assertSee('Заврши тест');

        $this->actingAs($student)
            ->post('/smetka/e-test/'.$attempt->id.'/odgovor', [
                'position' => 1,
                'selected' => [$correctId],
                'finish' => '1',
                'score_percent' => 1,
                'passed' => false,
            ])
            ->assertRedirect(route('student.exam.result', $attempt));

        $attempt->refresh();
        $this->assertSame(ExamAttempt::STATUS_SUBMITTED, $attempt->status);
        $this->assertSame(2, $attempt->earned_points);
        $this->assertSame(1, $attempt->correct_count);
        $this->assertSame(0, $attempt->incorrect_count);
        $this->assertTrue($attempt->passed);
        $this->assertEquals(100, (float) $attempt->score_percent);

        $this->actingAs($student)
            ->get('/smetka/e-test/'.$attempt->id.'/rezultat')
            ->assertOk()
            ->assertSee('Тестот е положен')
            ->assertSee('2/2');

        $this->actingAs($student)
            ->get('/smetka/e-test/'.$attempt->id.'/pregled')
            ->assertOk()
            ->assertSee('Точен одговор');
    }

    public function test_incorrect_answer_fails_when_below_configured_pass_percent(): void
    {
        $student = User::factory()->student()->create();
        $question = $this->makeBankQuestion(['points' => 2]);
        $combination = $this->makeCombination();
        $wrongId = $question->options()->where('is_correct', false)->value('id');

        $this->actingAs($student)->post('/smetka/e-test', [
            'category' => 'B',
            'combination_id' => $combination->id,
        ]);
        $attempt = ExamAttempt::query()->first();

        $this->actingAs($student)
            ->post('/smetka/e-test/'.$attempt->id.'/predadi', [
                'score_percent' => 100,
                'passed' => true,
            ])
            ->assertRedirect(route('student.exam.result', $attempt));

        $attempt->refresh();
        $this->assertFalse($attempt->passed);
        $this->assertSame(0, $attempt->earned_points);
        $this->assertSame(1, $attempt->unanswered_count);

        $this->actingAs($student)
            ->post('/smetka/e-test/'.$attempt->id.'/odgovor', [
                'position' => 1,
                'selected' => [$wrongId],
            ])
            ->assertForbidden();
    }

    public function test_expired_test_is_submitted_automatically_on_the_server(): void
    {
        $this->freezeTime();
        $student = User::factory()->student()->create();
        $this->makeBankQuestion();
        $combination = $this->makeCombination();

        $this->actingAs($student)->post('/smetka/e-test', [
            'category' => 'B',
            'combination_id' => $combination->id,
        ]);
        $attempt = ExamAttempt::query()->first();

        $this->travel(46)->minutes();

        $this->actingAs($student)
            ->get('/smetka/e-test/'.$attempt->id)
            ->assertRedirect(route('student.exam.result', $attempt));

        $this->assertSame(ExamAttempt::STATUS_SUBMITTED, $attempt->fresh()->status);
        $this->assertFalse($attempt->fresh()->passed);
    }

    public function test_student_cannot_open_another_students_attempt(): void
    {
        $owner = User::factory()->student()->create();
        $other = User::factory()->student()->create();
        $attempt = ExamAttempt::factory()->for($owner)->create();

        $this->actingAs($other)
            ->get('/smetka/e-test/'.$attempt->id)
            ->assertNotFound();
    }

    public function test_multiple_correct_answers_must_all_be_selected(): void
    {
        $student = User::factory()->student()->create();
        $question = TheoryQuestion::factory()->multipleChoice()->create([
            'official_number' => 10,
            'category_tags' => ['Б'],
            'points' => 4,
        ]);
        $combination = $this->makeCombination();
        $correctIds = $question->options()->where('is_correct', true)->pluck('id')->all();

        $this->actingAs($student)->post('/smetka/e-test', [
            'category' => 'B',
            'combination_id' => $combination->id,
        ]);
        $attempt = ExamAttempt::query()->first();

        $this->actingAs($student)
            ->post('/smetka/e-test/'.$attempt->id.'/odgovor', [
                'position' => 1,
                'selected' => [$correctIds[0]],
                'finish' => '1',
            ]);

        $this->assertFalse($attempt->fresh()->passed);
        $this->assertSame(0, $attempt->fresh()->earned_points);
    }

    public function test_review_is_hidden_when_not_permitted(): void
    {
        $student = User::factory()->student()->create();
        $attempt = ExamAttempt::factory()->submitted()->for($student)->create([
            'allow_review' => false,
        ]);

        $this->actingAs($student)
            ->get('/smetka/e-test/'.$attempt->id.'/pregled')
            ->assertForbidden();
    }

    public function test_history_lists_submitted_attempts(): void
    {
        $student = User::factory()->student()->create();
        ExamAttempt::factory()->submitted()->for($student)->create(['category' => 'B']);

        $this->actingAs($student)
            ->get('/smetka/istorija')
            ->assertOk()
            ->assertSee('Историја на тестови')
            ->assertSee('Положен');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function makeBankQuestion(array $attributes = []): TheoryQuestion
    {
        return TheoryQuestion::factory()->choice()->create([
            'official_number' => 10,
            'category_tags' => ['Б'],
            ...$attributes,
        ]);
    }

    private function makeCombination(): ExamCombination
    {
        app(CombinationGenerator::class)->generate();

        return ExamCombination::query()->firstOrFail();
    }
}
