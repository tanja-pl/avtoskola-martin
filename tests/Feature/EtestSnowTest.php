<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtestSnowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_home_includes_the_snow_script(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('js/snow.js', false);
    }

    public function test_guest_etest_includes_the_snow_script(): void
    {
        $this->get('/e-test')
            ->assertOk()
            ->assertSee('js/snow.js', false);
    }

    public function test_logged_in_public_etest_omits_the_snow_script(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/e-test')
            ->assertOk()
            ->assertDontSee('js/snow.js', false);
    }

    public function test_logged_in_student_etest_omits_the_snow_script(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/smetka/e-test')
            ->assertOk()
            ->assertDontSee('js/snow.js', false);
    }

    public function test_logged_in_exam_page_omits_the_snow_script(): void
    {
        $student = User::factory()->student()->create();
        $attempt = ExamAttempt::factory()->for($student)->create();

        $this->actingAs($student)
            ->get('/smetka/e-test/'.$attempt->id)
            ->assertOk()
            ->assertDontSee('js/snow.js', false);
    }

    public function test_logged_in_home_includes_the_snow_script(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/')
            ->assertOk()
            ->assertSee('js/snow.js', false);
    }

    public function test_logged_in_dashboard_includes_the_snow_script(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->get('/smetka')
            ->assertOk()
            ->assertSee('js/snow.js', false);
    }
}
