<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions first
        $this->call([
            RoleSeeder::class,
            FeatureSeeder::class,
            SpaceSeeder::class,
        ]);

        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@coworkspace.com',
        ]);
        $admin->assignRole('admin');

        // Create member user
        $member = User::factory()->create([
            'name' => 'Member User',
            'email' => 'member@coworkspace.com',
        ]);
        $member->assignRole('member');
    }
}
