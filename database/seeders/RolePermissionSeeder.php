<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage-posts',
            'manage-activities',
            'manage-gallery',
            'manage-members',
            'manage-settings',
            'manage-users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        
        // Super Admin: All permissions
        $roleSuperAdmin = Role::create(['name' => 'super-admin']);
        $roleSuperAdmin->givePermissionTo(Permission::all());

        // Admin: All except manage-users and manage-settings
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleAdmin->givePermissionTo([
            'manage-posts',
            'manage-activities',
            'manage-gallery',
            'manage-members',
        ]);

        // Editor: manage-posts, manage-activities, manage-gallery
        $roleEditor = Role::create(['name' => 'editor']);
        $roleEditor->givePermissionTo([
            'manage-posts',
            'manage-activities',
            'manage-gallery',
        ]);
    }
}
