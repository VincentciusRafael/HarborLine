<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Single source of truth for UTC -> display-zone conversion (standard §14.9).
 * No Carbon::now('Asia/Jakarta'), manual hour math, or manual date formatting
 * is allowed outside this class.
 */
class DisplayTime
{
    private const ABBREVIATIONS = [
        'Asia/Jakarta' => 'WIB',
        'Asia/Makassar' => 'WITA',
        'Asia/Jayapura' => 'WIT',
    ];

    public static function abbreviation(string $zone): string
    {
        return self::ABBREVIATIONS[$zone] ?? $zone;
    }

    public static function toZone(CarbonInterface $utc, ?string $zone = null): Carbon
    {
        return Carbon::instance($utc)->copy()->setTimezone($zone ?? config('platform.display_timezone'));
    }

    public static function format(CarbonInterface $utc, string $format = 'd M Y H:i', ?string $zone = null): string
    {
        $zone ??= config('platform.display_timezone');

        return self::toZone($utc, $zone)->translatedFormat($format).' '.self::abbreviation($zone);
    }

    /**
     * "Today" is always computed in the given display zone, not the server's local time
     * (spec 8.3 E2: a deadline later today shows "Today").
     */
    public static function isTodayInZone(CarbonInterface $utc, ?string $zone = null): bool
    {
        $zone ??= config('platform.display_timezone');

        return self::toZone($utc, $zone)->isSameDay(Carbon::now($zone));
    }

    public static function hasPassed(CarbonInterface $utc): bool
    {
        return $utc->isPast();
    }
}
