<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if tables exist
        if (!Schema::hasTable('role_has_permissions') || !Schema::hasTable('roles') || !Schema::hasTable('permissions')) {
            return;
        }

        // Clear existing data
        DB::table('role_has_permissions')->truncate();

        // Populate role_has_permissions with existing roles and permissions
        $this->populateRoleHasPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('role_has_permissions')) {
            DB::table('role_has_permissions')->truncate();
        }
    }
    
    /**
     * Populate role_has_permissions with existing data
     */
    private function populateRoleHasPermissions(): void
    {
        // Get all roles and permissions
        $roles = DB::table('roles')->get();
        $permissions = DB::table('permissions')->get();
        
        // Define role-permission mappings
        $rolePermissions = [
            'super-admin' => [
                'view users', 'create users', 'edit users', 'delete users',
                'view roles', 'create roles', 'edit roles', 'delete roles',
                'view permissions', 'create permissions', 'edit permissions', 'delete permissions',
                'view content', 'create content', 'edit content', 'delete content',
                'view categories', 'create categories', 'edit categories', 'delete categories',
                'view media', 'upload media', 'edit media', 'delete media',
                'view reports', 'create reports', 'export reports',
                'view settings', 'edit settings',
            ],
            'admin' => [
                'view users', 'create users', 'edit users',
                'view roles', 'view permissions',
                'view content', 'create content', 'edit content', 'delete content',
                'view categories', 'create categories', 'edit categories', 'delete categories',
                'view media', 'upload media', 'edit media', 'delete media',
                'view reports', 'create reports', 'export reports',
                'view settings', 'edit settings',
            ],
            'editor' => [
                'view content', 'create content', 'edit content',
                'view categories', 'create categories', 'edit categories',
                'view media', 'upload media', 'edit media',
                'view reports', 'create reports', 'export reports',
            ],
            'user' => [
                'view content',
                'view categories',
                'view media',
                'view reports',
            ],
        ];
        
        foreach ($roles as $role) {
            $roleName = $role->name;
            $roleId = $role->id;
            
            if (isset($rolePermissions[$roleName])) {
                $permissionNames = $rolePermissions[$roleName];
                
                foreach ($permissionNames as $permissionName) {
                    // Find permission by name
                    $permission = $permissions->where('name', $permissionName)->first();
                    
                    if ($permission) {
                        // Insert role-permission relationship
                        DB::table('role_has_permissions')->insert([
                            'role_id' => $roleId,
                            'permission_id' => $permission->id,
                        ]);
                    }
                }
            }
        }
        
        // Role-permission relationships populated successfully
    }
};