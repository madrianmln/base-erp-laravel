<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class UpdatePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Updating permissions for RBAC system...');

        // Define all permissions needed for the system
        $permissions = [
            // POS Module
            'pos.dashboard',
            'pos.sales',
            'pos.products',
            'pos.customers',
            'pos.reports',
            
            // Accounting Module
            'accounting.dashboard',
            'accounting.chart-of-accounts',
            'accounting.journal-entries',
            'accounting.general-ledger',
            'accounting.financial-reports',
            
            // Settings Module
            'settings.dashboard',
            'settings.company-profile',
            'settings.user-management',
            'settings.system-settings',
            'settings.backup-restore',
            
            // Master Management
            'settings.master-user.index',
            'settings.master-user.create',
            'settings.master-user.show',
            'settings.master-user.edit',
            'settings.master-user.destroy',
            
            'settings.master-role.index',
            'settings.master-role.create',
            'settings.master-role.show',
            'settings.master-role.edit',
            'settings.master-role.destroy',
            
            'settings.master-menu.index',
            'settings.master-menu.create',
            'settings.master-menu.show',
            'settings.master-menu.edit',
            'settings.master-menu.destroy',
            
            'settings.master-permission.index',
            'settings.master-permission.create',
            'settings.master-permission.show',
            'settings.master-permission.edit',
            'settings.master-permission.destroy',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
            $this->command->info("Created/Updated permission: {$permission}");
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();

        $this->command->info('Permission update completed successfully!');
    }

    private function assignPermissionsToRoles()
    {
        // Super Admin - All permissions
        $superAdminRole = Role::where('name', 'super-admin')->first();
        if ($superAdminRole) {
            $allPermissions = Permission::all();
            $superAdminRole->syncPermissions($allPermissions);
            $this->command->info("Assigned all permissions to super-admin role");
        }

        // Admin - Most permissions except some master management
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $adminPermissions = Permission::whereIn('name', [
                'pos.dashboard', 'pos.sales', 'pos.products', 'pos.customers', 'pos.reports',
                'accounting.dashboard', 'accounting.chart-of-accounts', 'accounting.journal-entries', 'accounting.general-ledger', 'accounting.financial-reports',
                'settings.dashboard', 'settings.company-profile', 'settings.user-management', 'settings.system-settings', 'settings.backup-restore',
                'settings.master-user.index', 'settings.master-user.show',
                'settings.master-role.index', 'settings.master-role.show',
                'settings.master-menu.index', 'settings.master-menu.show',
                'settings.master-permission.index', 'settings.master-permission.show',
            ])->get();
            $adminRole->syncPermissions($adminPermissions);
            $this->command->info("Assigned admin permissions to admin role");
        }

        // Editor - Limited permissions
        $editorRole = Role::where('name', 'editor')->first();
        if ($editorRole) {
            $editorPermissions = Permission::whereIn('name', [
                'pos.dashboard', 'pos.sales', 'pos.products',
                'accounting.dashboard', 'accounting.chart-of-accounts',
                'settings.dashboard', 'settings.company-profile',
            ])->get();
            $editorRole->syncPermissions($editorPermissions);
            $this->command->info("Assigned editor permissions to editor role");
        }

        // User - Very limited permissions
        $userRole = Role::where('name', 'user')->first();
        if ($userRole) {
            $userPermissions = Permission::whereIn('name', [
                'pos.dashboard',
                'accounting.dashboard',
                'settings.dashboard',
            ])->get();
            $userRole->syncPermissions($userPermissions);
            $this->command->info("Assigned user permissions to user role");
        }
    }
}
