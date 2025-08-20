<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $memberRole = Role::firstOrCreate(['name' => 'member']);

        // Create permissions
        $permissions = [
            // Space management
            'create-spaces',
            'edit-spaces',
            'delete-spaces',
            'view-spaces',

            // User management
            'delete-users',
            'view-users',

            // Booking management
            'create-bookings',
            'view-bookings',
            'cancel-bookings',

            // Statistics
            'view-statistics',

            // Profile management
            'edit-profile',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assign permissions to admin
        $adminRole->givePermissionTo([
            'create-spaces',
            'edit-spaces',
            'delete-spaces',
            'view-spaces',
            'delete-users',
            'view-users',
            'view-bookings',
            'view-statistics',
            'edit-profile',
        ]);

        // Assign permissions to member
        $memberRole->givePermissionTo([
            'view-spaces',
            'create-bookings',
            'view-bookings',
            'cancel-bookings',
            'edit-profile',
        ]);
    }
}
