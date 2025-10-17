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
        // Add UUID columns to existing tables
        $this->addUuidColumn('users', 'uuid');
        $this->addUuidColumn('categories', 'uuid');
        
        // Add UUID columns to Spatie tables if they exist
        if (Schema::hasTable('roles')) {
            $this->addUuidColumn('roles', 'uuid');
        }
        
        if (Schema::hasTable('permissions')) {
            $this->addUuidColumn('permissions', 'uuid');
        }
        
        if (Schema::hasTable('model_has_roles')) {
            $this->addUuidColumn('model_has_roles', 'role_uuid');
            $this->addUuidColumn('model_has_roles', 'model_uuid');
        }
        
        if (Schema::hasTable('model_has_permissions')) {
            $this->addUuidColumn('model_has_permissions', 'permission_uuid');
            $this->addUuidColumn('model_has_permissions', 'model_uuid');
        }
        
        if (Schema::hasTable('role_has_permissions')) {
            $this->addUuidColumn('role_has_permissions', 'role_uuid');
            $this->addUuidColumn('role_has_permissions', 'permission_uuid');
        }
        
        if (Schema::hasTable('media')) {
            $this->addUuidColumn('media', 'uuid');
            $this->addUuidColumn('media', 'model_uuid');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove UUID columns
        $this->removeUuidColumn('users', 'uuid');
        $this->removeUuidColumn('categories', 'uuid');
        
        if (Schema::hasTable('roles')) {
            $this->removeUuidColumn('roles', 'uuid');
        }
        
        if (Schema::hasTable('permissions')) {
            $this->removeUuidColumn('permissions', 'uuid');
        }
        
        if (Schema::hasTable('model_has_roles')) {
            $this->removeUuidColumn('model_has_roles', 'role_uuid');
            $this->removeUuidColumn('model_has_roles', 'model_uuid');
        }
        
        if (Schema::hasTable('model_has_permissions')) {
            $this->removeUuidColumn('model_has_permissions', 'permission_uuid');
            $this->removeUuidColumn('model_has_permissions', 'model_uuid');
        }
        
        if (Schema::hasTable('role_has_permissions')) {
            $this->removeUuidColumn('role_has_permissions', 'role_uuid');
            $this->removeUuidColumn('role_has_permissions', 'permission_uuid');
        }
        
        if (Schema::hasTable('media')) {
            $this->removeUuidColumn('media', 'uuid');
            $this->removeUuidColumn('media', 'model_uuid');
        }
    }
    
    /**
     * Add UUID column to table
     */
    private function addUuidColumn(string $tableName, string $columnName): void
    {
        if (!Schema::hasColumn($tableName, $columnName)) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->uuid($columnName)->nullable()->after('id');
            });
        }
    }
    
    /**
     * Remove UUID column from table
     */
    private function removeUuidColumn(string $tableName, string $columnName): void
    {
        if (Schema::hasColumn($tableName, $columnName)) {
            Schema::table($tableName, function (Blueprint $table) use ($columnName) {
                $table->dropColumn($columnName);
            });
        }
    }
};