<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class StudentAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_registration_and_login_pages(): void
    {
        $this->get('/registracija-kandidat')
            ->assertRedirect(route('etest').'#registracija');

        $this->get('/najava')
            ->assertOk()
            ->assertSee('Најава за кандидати')
            ->assertSee(route('etest').'#registracija', false);
    }

    public function test_guest_menu_hides_registration_and_highlights_etest(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Е-Тест')
            ->assertSee('nav-etest', false)
            ->assertDontSee('>Регистрација</a>', false);
    }

    public function test_student_can_register_and_receives_verification_email(): void
    {
        Notification::fake();

        $this->post('/registracija-kandidat', [
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'email' => 'Ana@Example.com',
            'password' => 'lozinka1',
            'password_confirmation' => 'lozinka1',
        ])->assertRedirect(route('verification.notice'));

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'ana@example.com',
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'role' => User::ROLE_STUDENT,
            'email_verified_at' => null,
        ]);

        $student = User::query()->where('email', 'ana@example.com')->first();
        $this->assertNotNull($student);
        $this->assertTrue(Hash::check('lozinka1', $student->password));
        Notification::assertSentTo($student, VerifyEmail::class);
    }

    public function test_registration_rejects_duplicate_email_and_mismatched_password(): void
    {
        User::factory()->student()->create(['email' => 'ana@example.com']);

        $this->from('/e-test')->post('/registracija-kandidat', [
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
            'password_confirmation' => 'druga1',
        ])->assertRedirect('/e-test')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_unverified_student_cannot_open_dashboard_or_etests(): void
    {
        $student = User::factory()->student()->unverified()->create();

        $this->get('/smetka')->assertRedirect(route('student.login'));
        $this->get('/smetka/e-test')->assertRedirect(route('student.login'));

        $this->actingAs($student)->get('/smetka')->assertRedirect(route('verification.notice'));
        $this->actingAs($student)->get('/smetka/e-test')->assertRedirect(route('verification.notice'));
    }

    public function test_verification_link_logs_student_in_and_opens_dashboard(): void
    {
        $student = User::factory()->student()->unverified()->create([
            'email' => 'ana@example.com',
        ]);

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $student->id,
            'hash' => sha1($student->email),
        ]);

        $this->get($url)
            ->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($student);
        $this->assertNotNull($student->fresh()->email_verified_at);

        $this->get('/smetka')
            ->assertOk()
            ->assertSee('Моја сметка')
            ->assertSee($student->displayName());
    }

    public function test_expired_verification_link_is_rejected(): void
    {
        $this->freezeTime();

        $student = User::factory()->student()->unverified()->create();
        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $student->id,
            'hash' => sha1($student->email),
        ]);

        $this->travel(61)->minutes();

        $this->get($url)
            ->assertForbidden()
            ->assertSee('Линкот е неважечки');

        $this->assertGuest();
        $this->assertNull($student->fresh()->email_verified_at);
    }

    public function test_student_can_resend_verification_email(): void
    {
        Notification::fake();

        $student = User::factory()->student()->unverified()->create();

        $this->actingAs($student)
            ->from(route('verification.notice'))
            ->post('/potvrdi-email/prati')
            ->assertRedirect(route('verification.notice'));

        Notification::assertSentTo($student, VerifyEmail::class);
    }

    public function test_verified_student_can_login_open_dashboard_and_logout(): void
    {
        $student = User::factory()->student()->create([
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ]);

        $this->post('/najava', [
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertAuthenticatedAs($student);

        $this->get('/smetka/e-test')
            ->assertOk()
            ->assertSee('Е-тестови за кандидати')
            ->assertSee('Тестови за возачка дозвола')
            ->assertSee('Тестови со точни одговори')
            ->assertSee('http://mvr.gov.mk/vozacka-testovi/mkd/prasanja_MK.htm', false)
            ->assertSee('http://mvr.gov.mk/vozacka-testovi/Testovi-so-tocni-odgovori/mk/prasanjaMK.htm', false);

        $this->post('/odjava')->assertRedirect(route('student.login'));
        $this->assertGuest();
    }

    public function test_unverified_student_login_goes_to_verification_notice(): void
    {
        $student = User::factory()->student()->unverified()->create([
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ]);

        $this->post('/najava', [
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ])->assertRedirect(route('verification.notice'));

        $this->assertAuthenticatedAs($student);
        $this->get('/smetka')->assertRedirect(route('verification.notice'));
    }

    public function test_student_cannot_use_admin_login_or_admin_pages(): void
    {
        $student = User::factory()->student()->create([
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ])->assertRedirect('/admin/login')->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($student)->get('/admin/razgovori')->assertForbidden();
        $this->actingAs($student)->get('/admin/analitika')->assertForbidden();
    }

    public function test_admin_cannot_use_student_login(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ]);

        $this->from('/najava')->post('/najava', [
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ])->assertRedirect('/najava')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_student_can_reset_password_via_email(): void
    {
        Notification::fake();

        $student = User::factory()->student()->create([
            'email' => 'ana@example.com',
            'password' => 'lozinka1',
        ]);

        $this->post('/zaboravena-lozinka', [
            'email' => 'ana@example.com',
        ])->assertSessionHas('status');

        Notification::assertSentTo($student, ResetPassword::class, function (ResetPassword $notification) use ($student) {
            $this->post('/nova-lozinka', [
                'token' => $notification->token,
                'email' => $student->email,
                'password' => 'novaLoz1',
                'password_confirmation' => 'novaLoz1',
            ])->assertRedirect(route('student.login'));

            return true;
        });

        $this->post('/najava', [
            'email' => 'ana@example.com',
            'password' => 'novaLoz1',
        ])->assertRedirect(route('student.dashboard'));
    }

    public function test_dashboard_escapes_student_name(): void
    {
        $student = User::factory()->student()->create([
            'first_name' => '<script>alert(1)</script>',
            'last_name' => 'Тест',
            'name' => '<script>alert(1)</script> Тест',
        ]);

        $this->actingAs($student)
            ->get('/smetka')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_public_etest_page_still_works_for_guests(): void
    {
        $this->get('/e-test')
            ->assertOk()
            ->assertSee('Електронски тестови за возачка')
            ->assertSee('Регистрација')
            ->assertSee('Што добивате со регистрација')
            ->assertSee('Креирај бесплатна сметка')
            ->assertSee('Официјални прашања од МВР')
            ->assertSee('Историја и контролна табла')
            ->assertSee('name="first_name"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertDontSee('Тестирај се онлајн, демо верзија')
            ->assertDontSee('http://etest.amsm.mk/', false)
            ->assertDontSee('http://mvr.gov.mk/vozacka-testovi/mkd/prasanja_MK.htm', false)
            ->assertDontSee('http://mvr.gov.mk/vozacka-testovi/Testovi-so-tocni-odgovori/mk/prasanjaMK.htm', false);
    }

    public function test_public_etest_page_can_open_the_login_form(): void
    {
        $this->get('/e-test?forma=najava')
            ->assertOk()
            ->assertSee('Најави се и продолжи')
            ->assertSee('Ја заборавив лозинката');
    }

    public function test_guest_can_register_from_the_etest_page(): void
    {
        Notification::fake();

        $this->from('/e-test')->post('/registracija-kandidat', [
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'email' => 'ana.etest@example.com',
            'password' => 'lozinka1',
            'password_confirmation' => 'lozinka1',
            '_auth_form' => 'register',
        ])->assertRedirect(route('verification.notice'));

        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'email' => 'ana.etest@example.com',
            'role' => User::ROLE_STUDENT,
            'email_verified_at' => null,
        ]);

        $student = User::query()->where('email', 'ana.etest@example.com')->first();
        $this->assertNotNull($student);
        Notification::assertSentTo($student, VerifyEmail::class);
    }

    public function test_invalid_registration_from_etest_returns_to_the_form(): void
    {
        $this->from('/e-test')->post('/registracija-kandidat', [
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'email' => 'not-an-email',
            'password' => 'lozinka1',
            'password_confirmation' => 'lozinka1',
            '_auth_form' => 'register',
        ])->assertRedirect('/e-test')
            ->assertSessionHasErrors(['email']);

        $this->followingRedirects()
            ->from('/e-test')
            ->post('/registracija-kandidat', [
                'first_name' => 'Ана',
                'last_name' => 'Петровска',
                'email' => 'not-an-email',
                'password' => 'lozinka1',
                'password_confirmation' => 'lozinka1',
                '_auth_form' => 'register',
            ])
            ->assertOk()
            ->assertSee('Внесете валидна е-пошта.');
    }

    public function test_failed_login_from_etest_keeps_the_login_form_visible(): void
    {
        $this->followingRedirects()
            ->from('/e-test')
            ->post('/najava', [
                'email' => 'nema@example.com',
                'password' => 'pogresna1',
                '_auth_form' => 'login',
            ])
            ->assertOk()
            ->assertSee('Погрешна е-пошта или лозинка.')
            ->assertSee('Најави се и продолжи');
    }

    public function test_verified_student_sees_account_actions_on_the_public_etest_page(): void
    {
        $student = User::factory()->student()->create([
            'first_name' => 'Ана',
            'last_name' => 'Петровска',
            'name' => 'Ана Петровска',
        ]);

        $this->actingAs($student)
            ->get('/e-test')
            ->assertOk()
            ->assertSee('Здраво, Ана Петровска')
            ->assertSee('Отвори мои е-тестови')
            ->assertDontSee('Креирај бесплатна сметка');
    }

    public function test_unverified_student_is_asked_to_confirm_email_on_the_public_etest_page(): void
    {
        $student = User::factory()->student()->unverified()->create();

        $this->actingAs($student)
            ->get('/e-test')
            ->assertOk()
            ->assertSee('Потврдете ја е-поштата')
            ->assertDontSee('Креирај бесплатна сметка');
    }
}
