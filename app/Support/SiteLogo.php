<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class SiteLogo
{
    public const DEFAULT = 'images/logo.png';

    public const WINTER = 'images/logo_winter.png';

    /**
     * Winter mark runs 8 December through 29 January (Skopje time).
     * Outside that window the regular logo is used.
     */
    public static function path(?CarbonInterface $at = null): string
    {
        return self::isWinter($at) ? self::WINTER : self::DEFAULT;
    }

    public static function isWinter(?CarbonInterface $at = null): bool
    {
        $local = ($at ?? Carbon::now('Europe/Skopje'))->timezone('Europe/Skopje');
        $month = (int) $local->month;
        $day = (int) $local->day;

        return ($month === 12 && $day >= 8) || ($month === 1 && $day <= 29);
    }
}
