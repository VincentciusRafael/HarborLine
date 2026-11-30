<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Idempotent: re-running db:seed must not duplicate the superadmin or reset
     * a password that was already changed (standard §6).
     */
    public function run(): void
    {
        $email = config('platform.superadmin.email');
        $password = config('platform.superadmin.password');

        if (! $email || ! $password) {
            $this->command?->warn('SUPERADMIN_EMAIL / SUPERADMIN_PASSWORD not set — skipping superadmin seed.');

            return;
        }

        $user = User::withTrashed()->firstOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'name' => 'Superadmin',
                'password' => Hash::make($password),
                'locale' => config('app.locale'),
                'timezone' => config('platform.display_timezone'),
                'terms_accepted_at' => now(),
                'terms_version' => config('platform.terms_version', '1'),
                'must_change_password' => true,
                'email_verified_at' => now(),
            ]
        );

        if (! $user->hasRole('superadmin')) {
            $user->assignRole('superadmin');
        }
    }
}
