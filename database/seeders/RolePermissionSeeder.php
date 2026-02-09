<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'invite_users',
            'approve_users',
            'reject_users',
            'remove_scout',
            'add_player',
            'view_player',
            'scout_access',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate([
                'name' => $perm,
                'guard_name' => 'web',
            ]);
        }

        $scmAdmin   = Role::firstOrCreate(['name' => 'scm_admin', 'guard_name' => 'web']);
        $localCoach = Role::firstOrCreate(['name' => 'local_coach', 'guard_name' => 'web']);
        $scout      = Role::firstOrCreate(['name' => 'scout', 'guard_name' => 'web']);
        $player     = Role::firstOrCreate(['name' => 'player', 'guard_name' => 'web']);

        $scmAdmin->syncPermissions(Permission::all());
        $localCoach->syncPermissions(['add_player', 'view_player']);
        $scout->syncPermissions(['scout_access', 'view_player']);
        $player->syncPermissions(['view_player']);
    }
}
