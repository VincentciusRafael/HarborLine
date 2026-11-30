<?php

namespace Tests;

use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Cache;

abstract class TestCase extends BaseTestCase
{
    /**
     * The array cache driver persists across test methods within the same process (RefreshDatabase
     * resets the DB, not the cache), so a cached PlatformSetting::current() from one test would
     * otherwise leak into the next and read stale settings.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    protected function seedRolesAndMasterData(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(MasterDataSeeder::class);
    }
}
