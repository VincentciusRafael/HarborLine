<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Order is fixed by the standard (§6): roles/permissions, then superadmin, then module seeders.
     * Every seeder here must be idempotent — re-running db:seed must not duplicate data.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
            SuperadminSeeder::class,
            MasterDataSeeder::class,
        ]);
    }
}
