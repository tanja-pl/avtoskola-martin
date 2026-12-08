<?php

namespace Tests\Unit;

use App\Support\SiteLogo;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class SiteLogoTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_winter_logo_runs_from_8_december_through_29_january(): void
    {
        foreach ([
            '2026-12-08 00:05:00',
            '2026-12-25 18:00:00',
            '2026-12-31 23:30:00',
            '2027-01-01 00:10:00',
            '2027-01-29 23:50:00',
        ] as $moment) {
            $this->assertSame(
                SiteLogo::WINTER,
                SiteLogo::path(Carbon::parse($moment, 'Europe/Skopje')),
                $moment
            );
        }
    }

    public function test_regular_logo_is_used_outside_the_winter_window(): void
    {
        foreach ([
            '2026-12-07 23:50:00',
            '2027-01-30 00:05:00',
            '2027-06-15 12:00:00',
            '2027-11-30 12:00:00',
        ] as $moment) {
            $this->assertSame(
                SiteLogo::DEFAULT,
                SiteLogo::path(Carbon::parse($moment, 'Europe/Skopje')),
                $moment
            );
        }
    }

    public function test_current_date_uses_the_skopje_timezone(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 23:30:00', 'UTC'));

        $this->assertTrue(SiteLogo::isWinter());
        $this->assertSame(SiteLogo::WINTER, SiteLogo::path());
    }
}
