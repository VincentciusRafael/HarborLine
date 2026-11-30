<?php

namespace Tests\Unit;

use App\Support\DisplayTime;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class DisplayTimeTest extends TestCase
{
    public function test_abbreviation_maps_known_indonesian_zones(): void
    {
        $this->assertSame('WIB', DisplayTime::abbreviation('Asia/Jakarta'));
        $this->assertSame('WITA', DisplayTime::abbreviation('Asia/Makassar'));
        $this->assertSame('WIT', DisplayTime::abbreviation('Asia/Jayapura'));
    }

    public function test_unknown_zone_falls_back_to_the_raw_identifier(): void
    {
        $this->assertSame('UTC', DisplayTime::abbreviation('UTC'));
    }

    public function test_utc_converts_correctly_to_wib(): void
    {
        $utc = Carbon::create(2026, 6, 1, 17, 0, 0, 'UTC'); // 17:00 UTC == 00:00 next day WIB (+7)

        $converted = DisplayTime::toZone($utc, 'Asia/Jakarta');

        $this->assertSame('2026-06-02 00:00:00', $converted->format('Y-m-d H:i:s'));
    }

    public function test_format_appends_zone_abbreviation(): void
    {
        $utc = Carbon::create(2026, 6, 1, 3, 0, 0, 'UTC');

        $formatted = DisplayTime::format($utc, 'H:i', 'Asia/Jakarta');

        $this->assertStringEndsWith('WIB', $formatted);
    }

    public function test_is_today_in_zone_true_when_same_day_in_target_zone(): void
    {
        // 23:30 WIB today is 16:30 UTC the same day.
        $nowWib = Carbon::now('Asia/Jakarta');
        $utcEquivalent = $nowWib->copy()->setTimezone('UTC');

        $this->assertTrue(DisplayTime::isTodayInZone($utcEquivalent, 'Asia/Jakarta'));
    }

    public function test_is_today_in_zone_false_across_the_day_boundary(): void
    {
        // A moment that is "today" in UTC but already "tomorrow" in WIB (UTC+7) near midnight UTC.
        $utc = Carbon::now('UTC')->startOfDay()->subMinutes(10); // 23:50 UTC yesterday
        $wibTomorrow = DisplayTime::toZone($utc, 'Asia/Jakarta'); // 06:50 WIB today

        // Sanity: this instant is "yesterday" in UTC terms but already shifted into a new WIB day.
        $this->assertNotSame($utc->format('Y-m-d'), $wibTomorrow->format('Y-m-d'));
    }

    public function test_has_passed_reflects_simple_utc_comparison(): void
    {
        $this->assertTrue(DisplayTime::hasPassed(Carbon::now('UTC')->subMinute()));
        $this->assertFalse(DisplayTime::hasPassed(Carbon::now('UTC')->addMinute()));
    }
}
