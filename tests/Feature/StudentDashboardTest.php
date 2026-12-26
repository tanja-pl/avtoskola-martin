<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_welcome_categories_and_empty_history(): void
    {
        $student = User::factory()->student()->create([
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'name' => 'Ана Петровска',
        ]);

        $this->actingAs($student)
            ->get('/smetka')
            ->assertOk()
            ->assertSee('Здраво, Ана Петровска')
            ->assertSee('Достапни категории')
            ->assertSee('Достапни теоретски тестови')
            ->assertSee('Завршени тестови')
            ->assertSee('Историја на тестови')
            ->assertSee('Профил');
    }

    public function test_dashboard_shows_latest_result_and_completed_count(): void
    {
        $student = User::factory()->student()->create();
        ExamAttempt::factory()->submitted()->for($student)->create([
            'category' => 'B',
            'score_percent' => 94,
            'earned_points' => 47,
            'max_points' => 50,
        ]);

        $this->actingAs($student)
            ->get('/smetka')
            ->assertOk()
            ->assertSee('94%')
            ->assertSee('Положен');
    }
}
