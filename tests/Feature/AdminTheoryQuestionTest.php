<?php

namespace Tests\Feature;

use App\Models\TheoryQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTheoryQuestionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_and_update_an_imported_question(): void
    {
        $admin = User::factory()->admin()->create();
        $question = TheoryQuestion::factory()->choice()->create([
            'official_number' => 26,
            'prompt' => 'Старо прашање',
        ]);

        $this->actingAs($admin)
            ->get('/admin/prasanja')
            ->assertOk()
            ->assertSee('26')
            ->assertSee('Старо прашање');

        $this->actingAs($admin)
            ->put('/admin/prasanja/'.$question->id, [
                'prompt' => 'Ажурирано прашање',
                'points' => 3,
                'is_active' => '1',
                'category_tags' => 'Б',
                'allows_multiple' => '0',
            ])
            ->assertRedirect(route('admin.questions.edit', $question));

        $this->assertSame('Ажурирано прашање', $question->fresh()->prompt);
        $this->assertSame(3, $question->fresh()->points);
    }

    public function test_student_cannot_manage_questions(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)->get('/admin/prasanja')->assertForbidden();
    }
}
