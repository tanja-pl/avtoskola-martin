<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Tests\TestCase;

class SiteLogoTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_homepage_shows_the_winter_logo_during_the_season(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-08 12:00:00', 'Europe/Skopje'));

        $this->get('/')
            ->assertOk()
            ->assertSee('images/logo_winter.png', false)
            ->assertSee('logo-img is-winter', false)
            ->assertSee('data-logo="'.asset('images/logo_winter.png').'"', false);
    }

    public function test_homepage_shows_the_regular_logo_after_29_january(): void
    {
        Carbon::setTestNow(Carbon::parse('2027-01-30 12:00:00', 'Europe/Skopje'));

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('images/logo.png', false);
        $response->assertDontSee('logo_winter.png', false);
        $response->assertDontSee('is-winter', false);
    }
}
