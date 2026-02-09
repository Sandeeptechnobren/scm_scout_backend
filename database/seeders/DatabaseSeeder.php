<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1️⃣ Roles & Permissions (Spatie)
        $this->call(RolePermissionSeeder::class);

        // 2️⃣ Create admin test user (only if not exists)
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'status' => 'approved',
            ]
        );

        // 3️⃣ Assign SCM Admin role (safe)
        if (!$user->hasRole('scm_admin')) {
            $user->assignRole('scm_admin');
        }
    }
}
