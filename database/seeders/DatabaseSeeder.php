<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleAndPermissionSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin@replyflow.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['admin', 'user']);

        $creator = User::firstOrCreate(
            ['email' => 'creator@replyflow.com'],
            [
                'name' => 'Aanya Sharma',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'timezone' => 'Asia/Kolkata',
            ]
        );
        $creator->syncRoles(['user']);

        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $testUser->syncRoles(['user']);
    }
}
