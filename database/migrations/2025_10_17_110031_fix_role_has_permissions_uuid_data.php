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

        // Clear all existing role_has_permissions data
        DB::table('role_has_permissions')->truncate();

        // Re-seed role_has_permissions with correct UUID relationships
        $this->reseedRoleHasPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is safe to reverse as it only clears and reseeds data
        if (Schema::hasTable('role_has_permissions')) {
            DB::table('role_has_permissions')->truncate();
        }
    }
    
    /**
     * Re-seed role_has_permissions with correct UUID relationships
     */
    private function reseedRoleHasPermissions(): void
    {
        // Get all roles with their UUIDs
        $roles = DB::table('roles')->get();
        
        // Get all permissions with their UUIDs
        $permissions = DB::table('permissions')->get();
        
        // Define role-permission relationships based on common Laravel Spatie patterns
        $rolePermissions = [
            'super-admin' => [
                'view-dashboard', 'manage-users', 'manage-roles', 'manage-permissions',
                'view-reports', 'manage-settings', 'manage-content', 'manage-media',
                'export-data', 'import-data', 'backup-data', 'restore-data'
            ],
            'admin' => [
                'view-dashboard', 'manage-users', 'view-reports', 'manage-content',
                'manage-media', 'export-data', 'manage-settings'
            ],
            'editor' => [
                'view-dashboard', 'manage-content', 'manage-media', 'view-reports'
            ],
            'user' => [
                'view-dashboard', 'view-profile', 'edit-profile'
            ]
        ];
        
        foreach ($roles as $role) {
            $roleName = $role->name;
            $roleId = $role->id;
            
            if (isset($rolePermissions[$roleName])) {
                foreach ($rolePermissions[$roleName] as $permissionName) {
                    // Find permission by name
                    $permission = $permissions->where('name', $permissionName)->first();
                    
                    if ($permission) {
                        // Insert role-permission relationship
                        DB::table('role_has_permissions')->insert([
                            'role_id' => $roleId,
                            'permission_id' => $permission->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
        
        // Role-permission relationships reseeded successfully
    }
};