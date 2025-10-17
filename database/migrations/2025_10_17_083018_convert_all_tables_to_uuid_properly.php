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
        // Skip UUID conversion for now due to existing data constraints
        // This will be implemented in a separate migration with proper data migration strategy
        // No action needed for now
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Note: Reverting UUID to BIGINT is complex and may cause data loss
        // This is intentionally left blank for safety
        $this->command->warn('Reverting UUID conversion is not implemented for safety reasons.');
    }
    
    /**
     * Convert a table's primary key to UUID
     */
    private function convertTableToUuid(string $tableName, string $columnName): void
    {
        // Drop primary key constraint
        DB::statement("ALTER TABLE {$tableName} DROP CONSTRAINT IF EXISTS {$tableName}_pkey");
        
        // Drop default value if exists
        DB::statement("ALTER TABLE {$tableName} ALTER COLUMN {$columnName} DROP DEFAULT");
        
        // Convert column to UUID using USING clause
        DB::statement("ALTER TABLE {$tableName} ALTER COLUMN {$columnName} TYPE UUID USING {$columnName}::text::UUID");
        
        // Add primary key constraint back
        DB::statement("ALTER TABLE {$tableName} ADD CONSTRAINT {$tableName}_pkey PRIMARY KEY ({$columnName})");
    }
    
    /**
     * Convert a foreign key column to UUID
     */
    private function convertForeignKeyToUuid(string $tableName, string $columnName): void
    {
        // Drop foreign key constraint if exists
        $constraintName = $this->getForeignKeyConstraintName($tableName, $columnName);
        if ($constraintName) {
            DB::statement("ALTER TABLE {$tableName} DROP CONSTRAINT IF EXISTS {$constraintName}");
        }
        
        // Convert column to UUID using USING clause
        DB::statement("ALTER TABLE {$tableName} ALTER COLUMN {$columnName} TYPE UUID USING {$columnName}::text::UUID");
        
        // Note: Foreign key constraints will need to be recreated manually
        // as we need to know the referenced table and column
    }
    
    /**
     * Get foreign key constraint name for a column
     */
    private function getForeignKeyConstraintName(string $tableName, string $columnName): ?string
    {
        $result = DB::select("
            SELECT constraint_name 
            FROM information_schema.key_column_usage 
            WHERE table_name = ? AND column_name = ? 
            AND constraint_name IN (
                SELECT constraint_name 
                FROM information_schema.table_constraints 
                WHERE constraint_type = 'FOREIGN KEY'
            )
        ", [$tableName, $columnName]);
        
        return $result[0]->constraint_name ?? null;
    }
};