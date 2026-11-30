<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * single-guard app: every role/permission uses the default `web` guard (standard §1).
     */
    public function run(): void
    {
        $permissions = [
            'opportunities.view',
            'opportunities.manage',   // own opportunities only — enforced by Policy, not this permission
            'opportunities.moderate',
            'resources.suggest',
            'resources.moderate',
            'peers.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roles = [
            'superadmin' => $permissions, // superadmin gets everything via Gate::before, but keep explicit for clarity
            'moderator' => ['opportunities.view', 'opportunities.moderate', 'resources.moderate', 'peers.view'],
            'organizer' => ['opportunities.view', 'opportunities.manage', 'resources.suggest', 'peers.view'],
            'member' => ['opportunities.view', 'resources.suggest', 'peers.view'],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}
