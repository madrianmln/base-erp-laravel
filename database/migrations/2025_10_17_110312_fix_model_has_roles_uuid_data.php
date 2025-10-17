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
        if (!Schema::hasTable('model_has_roles') || !Schema::hasTable('users') || !Schema::hasTable('roles')) {
            return;
        }

        // Clear all existing model_has_roles data
        DB::table('model_has_roles')->truncate();

        // Re-seed model_has_roles with correct UUID relationships
        $this->reseedModelHasRoles();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is safe to reverse as it only clears and reseeds data
        if (Schema::hasTable('model_has_roles')) {
            DB::table('model_has_roles')->truncate();
        }
    }
    
    /**
     * Re-seed model_has_roles with correct UUID relationships
     */
    private function reseedModelHasRoles(): void
    {
        // Get all users with their UUIDs
        $users = DB::table('users')->get();
        
        // Get all roles with their UUIDs
        $roles = DB::table('roles')->get();
        
        // Define user-role assignments based on our seeder
        $userRoles = [
            'superadmin' => 'super-admin',
            'admin' => 'admin',
            'editor' => 'editor',
            'johndoe' => 'user',
            'janesmith' => 'user',
            'bobjohnson' => 'user',
            'alicebrown' => 'user',
            'charliewilson' => 'user',
        ];
        
        foreach ($users as $user) {
            $username = $user->username;
            $userId = $user->id;
            
            if (isset($userRoles[$username])) {
                $roleName = $userRoles[$username];
                
                // Find role by name
                $role = $roles->where('name', $roleName)->first();
                
                if ($role) {
                    // Insert user-role relationship
                    DB::table('model_has_roles')->insert([
                        'role_id' => $role->id,
                        'model_type' => 'App\\Models\\User',
                        'model_id' => $userId,
                    ]);
                }
            }
        }
        
        // Model-role relationships reseeded successfully
    }
};