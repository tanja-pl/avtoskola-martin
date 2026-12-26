<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_update_profile_and_preferred_category(): void
    {
        $student = User::factory()->student()->create([
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
        ]);

        $this->actingAs($student)
            ->put('/smetka/profil', [
                'first_name' => 'Марија',
                'last_name' => 'Стојанова',
                'preferred_category' => 'B',
            ])
            ->assertRedirect();

        $student->refresh();
        $this->assertSame('Марија', $student->first_name);
        $this->assertSame('Стојанова', $student->last_name);
        $this->assertSame('Марија Стојанова', $student->name);
        $this->assertSame('B', $student->preferred_category);
    }

    public function test_student_can_change_password_with_current_password(): void
    {
        $student = User::factory()->student()->create([
            'password' => 'lozinka1',
        ]);

        $this->actingAs($student)
            ->put('/smetka/profil/lozinka', [
                'current_password' => 'lozinka1',
                'password' => 'novaLoz1',
                'password_confirmation' => 'novaLoz1',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('novaLoz1', $student->fresh()->password));
    }

    public function test_profile_rejects_invalid_name(): void
    {
        $student = User::factory()->student()->create();

        $this->actingAs($student)
            ->from('/smetka/profil')
            ->put('/smetka/profil', [
                'first_name' => 'A',
                'last_name' => 'Петровска',
            ])
            ->assertRedirect('/smetka/profil')
            ->assertSessionHasErrors('first_name');
    }
}
