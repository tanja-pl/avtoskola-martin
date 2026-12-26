<?php

namespace Tests\Feature;

use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamAttemptPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_view_own_attempt_and_cannot_view_another_students_attempt(): void
    {
        $owner = User::factory()->student()->create();
        $other = User::factory()->student()->create();
        $attempt = ExamAttempt::factory()->for($owner)->create();

        $this->assertTrue($owner->can('view', $attempt));
        $this->assertFalse($other->can('view', $attempt));
    }

    public function test_review_is_allowed_only_after_submission_when_enabled(): void
    {
        $student = User::factory()->student()->create();
        $inProgress = ExamAttempt::factory()->for($student)->create();
        $submitted = ExamAttempt::factory()->submitted()->for($student)->create();
        $hidden = ExamAttempt::factory()->submitted()->for($student)->create([
            'allow_review' => false,
        ]);

        $this->assertFalse($student->can('review', $inProgress));
        $this->assertTrue($student->can('review', $submitted));
        $this->assertFalse($student->can('review', $hidden));
    }
}
