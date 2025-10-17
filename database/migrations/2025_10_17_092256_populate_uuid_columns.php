<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Populate UUID for users table
        $this->populateUuidForTable('users', 'uuid');
        
        // Populate UUID for categories table
        $this->populateUuidForTable('categories', 'uuid');
        
        // Populate UUID for Spatie tables if they exist
        if (Schema::hasTable('roles')) {
            $this->populateUuidForTable('roles', 'uuid');
        }
        
        if (Schema::hasTable('permissions')) {
            $this->populateUuidForTable('permissions', 'uuid');
        }
        
        if (Schema::hasTable('model_has_roles')) {
            $this->populateUuidForTable('model_has_roles', 'role_uuid');
            $this->populateUuidForTable('model_has_roles', 'model_uuid');
        }
        
        if (Schema::hasTable('model_has_permissions')) {
            $this->populateUuidForTable('model_has_permissions', 'permission_uuid');
            $this->populateUuidForTable('model_has_permissions', 'model_uuid');
        }
        
        if (Schema::hasTable('role_has_permissions')) {
            $this->populateUuidForTable('role_has_permissions', 'role_uuid');
            $this->populateUuidForTable('role_has_permissions', 'permission_uuid');
        }
        
        if (Schema::hasTable('media')) {
            $this->populateUuidForTable('media', 'uuid');
            $this->populateUuidForTable('media', 'model_uuid');
        }
        
        // Update foreign key relationships
        $this->updateForeignKeyRelationships();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Clear UUID columns
        $this->clearUuidColumn('users', 'uuid');
        $this->clearUuidColumn('categories', 'uuid');
        
        if (Schema::hasTable('roles')) {
            $this->clearUuidColumn('roles', 'uuid');
        }
        
        if (Schema::hasTable('permissions')) {
            $this->clearUuidColumn('permissions', 'uuid');
        }
        
        if (Schema::hasTable('model_has_roles')) {
            $this->clearUuidColumn('model_has_roles', 'role_uuid');
            $this->clearUuidColumn('model_has_roles', 'model_uuid');
        }
        
        if (Schema::hasTable('model_has_permissions')) {
            $this->clearUuidColumn('model_has_permissions', 'permission_uuid');
            $this->clearUuidColumn('model_has_permissions', 'model_uuid');
        }
        
        if (Schema::hasTable('role_has_permissions')) {
            $this->clearUuidColumn('role_has_permissions', 'role_uuid');
            $this->clearUuidColumn('role_has_permissions', 'permission_uuid');
        }
        
        if (Schema::hasTable('media')) {
            $this->clearUuidColumn('media', 'uuid');
            $this->clearUuidColumn('media', 'model_uuid');
        }
    }
    
    /**
     * Populate UUID for a table
     */
    private function populateUuidForTable(string $tableName, string $columnName): void
    {
        $records = DB::table($tableName)->whereNull($columnName)->get();
        
        foreach ($records as $record) {
            // For pivot tables, we need to use composite key
            if (in_array($tableName, ['model_has_roles', 'model_has_permissions', 'role_has_permissions'])) {
                $whereConditions = [];
                if (isset($record->role_id)) $whereConditions['role_id'] = $record->role_id;
                if (isset($record->permission_id)) $whereConditions['permission_id'] = $record->permission_id;
                if (isset($record->model_id)) $whereConditions['model_id'] = $record->model_id;
                if (isset($record->model_type)) $whereConditions['model_type'] = $record->model_type;
                
                DB::table($tableName)->where($whereConditions)->update([$columnName => Str::uuid()]);
            } else {
                // For regular tables with id column
                DB::table($tableName)
                    ->where('id', $record->id)
                    ->update([$columnName => Str::uuid()]);
            }
        }
    }
    
    /**
     * Update foreign key relationships
     */
    private function updateForeignKeyRelationships(): void
    {
        // Update model_has_roles table
        if (Schema::hasTable('model_has_roles')) {
            $this->updateModelHasRolesUuids();
        }
        
        // Update model_has_permissions table
        if (Schema::hasTable('model_has_permissions')) {
            $this->updateModelHasPermissionsUuids();
        }
        
        // Update role_has_permissions table
        if (Schema::hasTable('role_has_permissions')) {
            $this->updateRoleHasPermissionsUuids();
        }
        
        // Update media table
        if (Schema::hasTable('media')) {
            $this->updateMediaUuids();
        }
    }
    
    /**
     * Update model_has_roles UUIDs
     */
    private function updateModelHasRolesUuids(): void
    {
        $records = DB::table('model_has_roles')->get();
        
        foreach ($records as $record) {
            // Get role UUID
            $roleUuid = DB::table('roles')->where('id', $record->role_id)->value('uuid');
            
            // Get model UUID based on model_type
            $modelUuid = null;
            if ($record->model_type === 'App\\Models\\User') {
                $modelUuid = DB::table('users')->where('id', $record->model_id)->value('uuid');
            }
            
            if ($roleUuid && $modelUuid) {
                DB::table('model_has_roles')
                    ->where('role_id', $record->role_id)
                    ->where('model_id', $record->model_id)
                    ->where('model_type', $record->model_type)
                    ->update([
                        'role_uuid' => $roleUuid,
                        'model_uuid' => $modelUuid
                    ]);
            }
        }
    }
    
    /**
     * Update model_has_permissions UUIDs
     */
    private function updateModelHasPermissionsUuids(): void
    {
        $records = DB::table('model_has_permissions')->get();
        
        foreach ($records as $record) {
            // Get permission UUID
            $permissionUuid = DB::table('permissions')->where('id', $record->permission_id)->value('uuid');
            
            // Get model UUID based on model_type
            $modelUuid = null;
            if ($record->model_type === 'App\\Models\\User') {
                $modelUuid = DB::table('users')->where('id', $record->model_id)->value('uuid');
            }
            
            if ($permissionUuid && $modelUuid) {
                DB::table('model_has_permissions')
                    ->where('permission_id', $record->permission_id)
                    ->where('model_id', $record->model_id)
                    ->where('model_type', $record->model_type)
                    ->update([
                        'permission_uuid' => $permissionUuid,
                        'model_uuid' => $modelUuid
                    ]);
            }
        }
    }
    
    /**
     * Update role_has_permissions UUIDs
     */
    private function updateRoleHasPermissionsUuids(): void
    {
        $records = DB::table('role_has_permissions')->get();
        
        foreach ($records as $record) {
            // Get role UUID
            $roleUuid = DB::table('roles')->where('id', $record->role_id)->value('uuid');
            
            // Get permission UUID
            $permissionUuid = DB::table('permissions')->where('id', $record->permission_id)->value('uuid');
            
            if ($roleUuid && $permissionUuid) {
                DB::table('role_has_permissions')
                    ->where('role_id', $record->role_id)
                    ->where('permission_id', $record->permission_id)
                    ->update([
                        'role_uuid' => $roleUuid,
                        'permission_uuid' => $permissionUuid
                    ]);
            }
        }
    }
    
    /**
     * Update media UUIDs
     */
    private function updateMediaUuids(): void
    {
        $records = DB::table('media')->get();
        
        foreach ($records as $record) {
            // Get model UUID based on model_type
            $modelUuid = null;
            if ($record->model_type === 'App\\Models\\User') {
                $modelUuid = DB::table('users')->where('id', $record->model_id)->value('uuid');
            }
            
            if ($modelUuid) {
                DB::table('media')
                    ->where('id', $record->id)
                    ->update([
                        'model_uuid' => $modelUuid
                    ]);
            }
        }
    }
    
    /**
     * Clear UUID column
     */
    private function clearUuidColumn(string $tableName, string $columnName): void
    {
        DB::table($tableName)->update([$columnName => null]);
    }
};