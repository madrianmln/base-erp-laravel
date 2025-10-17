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
        // Switch primary keys to UUID
        $this->switchPrimaryKeyToUuid('users', 'uuid');
        $this->switchPrimaryKeyToUuid('categories', 'uuid');
        
        if (Schema::hasTable('roles')) {
            $this->switchPrimaryKeyToUuid('roles', 'uuid');
        }
        
        if (Schema::hasTable('permissions')) {
            $this->switchPrimaryKeyToUuid('permissions', 'uuid');
        }
        
        if (Schema::hasTable('media')) {
            $this->switchPrimaryKeyToUuid('media', 'uuid');
        }
        
        // Update foreign key constraints to use UUID
        $this->updateForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This is complex to reverse, so we'll leave it as is
        // In production, you would need to create a separate migration to revert
        // Reversing UUID primary keys is not implemented for safety reasons
    }
    
    /**
     * Switch primary key from id to uuid
     */
    private function switchPrimaryKeyToUuid(string $tableName, string $uuidColumn): void
    {
        // Drop existing primary key constraint with CASCADE to handle dependencies
        DB::statement("ALTER TABLE {$tableName} DROP CONSTRAINT IF EXISTS {$tableName}_pkey CASCADE");
        
        // Make uuid column not null
        DB::statement("ALTER TABLE {$tableName} ALTER COLUMN {$uuidColumn} SET NOT NULL");
        
        // Add primary key constraint on uuid column
        DB::statement("ALTER TABLE {$tableName} ADD CONSTRAINT {$tableName}_pkey PRIMARY KEY ({$uuidColumn})");
        
        // Drop the old id column
        Schema::table($tableName, function (Blueprint $table) {
            $table->dropColumn('id');
        });
        
        // Rename uuid column to id
        DB::statement("ALTER TABLE {$tableName} RENAME COLUMN {$uuidColumn} TO id");
    }
    
    /**
     * Update foreign key constraints to use UUID
     */
    private function updateForeignKeyConstraints(): void
    {
        // Update model_has_roles foreign keys
        if (Schema::hasTable('model_has_roles')) {
            $this->updateModelHasRolesForeignKeys();
        }
        
        // Update model_has_permissions foreign keys
        if (Schema::hasTable('model_has_permissions')) {
            $this->updateModelHasPermissionsForeignKeys();
        }
        
        // Update role_has_permissions foreign keys
        if (Schema::hasTable('role_has_permissions')) {
            $this->updateRoleHasPermissionsForeignKeys();
        }
        
        // Update media foreign keys
        if (Schema::hasTable('media')) {
            $this->updateMediaForeignKeys();
        }
    }
    
    /**
     * Update model_has_roles foreign keys
     */
    private function updateModelHasRolesForeignKeys(): void
    {
        // Drop old foreign key constraints
        $this->dropForeignKeyIfExists('model_has_roles', 'model_has_roles_role_id_foreign');
        $this->dropForeignKeyIfExists('model_has_roles', 'model_has_roles_model_id_foreign');
        
        // Drop old columns
        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->dropColumn(['role_id', 'model_id']);
        });
        
        // Rename uuid columns
        DB::statement("ALTER TABLE model_has_roles RENAME COLUMN role_uuid TO role_id");
        DB::statement("ALTER TABLE model_has_roles RENAME COLUMN model_uuid TO model_id");
        
        // Add new foreign key constraints
        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('model_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    
    /**
     * Update model_has_permissions foreign keys
     */
    private function updateModelHasPermissionsForeignKeys(): void
    {
        // Drop old foreign key constraints
        $this->dropForeignKeyIfExists('model_has_permissions', 'model_has_permissions_permission_id_foreign');
        $this->dropForeignKeyIfExists('model_has_permissions', 'model_has_permissions_model_id_foreign');
        
        // Drop old columns
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->dropColumn(['permission_id', 'model_id']);
        });
        
        // Rename uuid columns
        DB::statement("ALTER TABLE model_has_permissions RENAME COLUMN permission_uuid TO permission_id");
        DB::statement("ALTER TABLE model_has_permissions RENAME COLUMN model_uuid TO model_id");
        
        // Add new foreign key constraints
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
            $table->foreign('model_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    
    /**
     * Update role_has_permissions foreign keys
     */
    private function updateRoleHasPermissionsForeignKeys(): void
    {
        // Drop old foreign key constraints
        $this->dropForeignKeyIfExists('role_has_permissions', 'role_has_permissions_role_id_foreign');
        $this->dropForeignKeyIfExists('role_has_permissions', 'role_has_permissions_permission_id_foreign');
        
        // Drop old columns
        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->dropColumn(['role_id', 'permission_id']);
        });
        
        // Rename uuid columns
        DB::statement("ALTER TABLE role_has_permissions RENAME COLUMN role_uuid TO role_id");
        DB::statement("ALTER TABLE role_has_permissions RENAME COLUMN permission_uuid TO permission_id");
        
        // Add new foreign key constraints
        Schema::table('role_has_permissions', function (Blueprint $table) {
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
        });
    }
    
    /**
     * Update media foreign keys
     */
    private function updateMediaForeignKeys(): void
    {
        // Drop old foreign key constraints
        $this->dropForeignKeyIfExists('media', 'media_model_id_foreign');
        
        // Drop old column
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn('model_id');
        });
        
        // Rename uuid column
        DB::statement("ALTER TABLE media RENAME COLUMN model_uuid TO model_id");
        
        // Add new foreign key constraint
        Schema::table('media', function (Blueprint $table) {
            $table->foreign('model_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    
    /**
     * Drop foreign key constraint if it exists
     */
    private function dropForeignKeyIfExists(string $tableName, string $constraintName): void
    {
        $exists = DB::select("
            SELECT 1 FROM information_schema.table_constraints 
            WHERE table_name = ? AND constraint_name = ? AND constraint_type = 'FOREIGN KEY'
        ", [$tableName, $constraintName]);
        
        if (!empty($exists)) {
            DB::statement("ALTER TABLE {$tableName} DROP CONSTRAINT {$constraintName}");
        }
    }
    
};