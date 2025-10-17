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
            // User Management
            'view users',
            'create users',
            'edit users',
            'delete users',
            
            // Role Management
            'view roles',
            'create roles',
            'edit roles',
            'delete roles',
            
            // Permission Management
            'view permissions',
            'create permissions',
            'edit permissions',
            'delete permissions',
            
            // Content Management
            'view content',
            'create content',
            'edit content',
            'delete content',
            
            // Category Management
            'view categories',
            'create categories',
            'edit categories',
            'delete categories',
            
            // Media Management
            'view media',
            'upload media',
            'edit media',
            'delete media',
            
            // Report Management
            'view reports',
            'create reports',
            'export reports',
            
            // Settings
            'view settings',
            'edit settings',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdminRole = Role::create(['name' => 'super-admin']);
        $superAdminRole->givePermissionTo(Permission::all());

        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo([
            'view users', 'create users', 'edit users',
            'view roles', 'view permissions',
            'view content', 'create content', 'edit content', 'delete content',
            'view categories', 'create categories', 'edit categories', 'delete categories',
            'view media', 'upload media', 'edit media', 'delete media',
            'view reports', 'create reports', 'export reports',
            'view settings', 'edit settings',
        ]);

        $editorRole = Role::create(['name' => 'editor']);
        $editorRole->givePermissionTo([
            'view content', 'create content', 'edit content',
            'view categories', 'create categories', 'edit categories',
            'view media', 'upload media', 'edit media',
            'view reports', 'create reports', 'export reports',
        ]);

        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            'view content',
            'view categories',
            'view media',
            'view reports',
        ]);

        $this->command->info('Roles and permissions created successfully!');
    }
}