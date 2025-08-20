<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class InitializeRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roles:init';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Initialize roles and permissions for the application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Initializing roles and permissions...');

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $memberRole = Role::firstOrCreate(['name' => 'member']);

        $this->info('✓ Roles created: admin, member');

        // Create permissions
        $permissions = [
            'manage spaces',
            'manage users',
            'manage bookings',
            'view admin dashboard',
            'create bookings',
            'view member dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $this->info('✓ Permissions created');

        // Assign permissions to roles
        $adminRole->syncPermissions($permissions);
        $memberRole->syncPermissions(['create bookings', 'view member dashboard']);

        $this->info('✓ Permissions assigned to roles');

        // Clear permission cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->info('✓ Permission cache cleared');
        $this->info('Roles and permissions initialized successfully!');
    }
}
