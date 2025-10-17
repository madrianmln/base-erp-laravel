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
        // Check if sessions table exists
        if (!Schema::hasTable('sessions')) {
            return;
        }

        // Clear all existing sessions since they have invalid user_id format
        DB::table('sessions')->truncate();

        // Update user_id column to UUID using raw SQL
        DB::statement('ALTER TABLE sessions ALTER COLUMN user_id TYPE UUID USING user_id::text::UUID');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('sessions')) {
            return;
        }

        // Clear sessions again
        DB::table('sessions')->truncate();

        // Revert user_id column to bigint
        Schema::table('sessions', function (Blueprint $table) {
            $table->bigInteger('user_id')->nullable()->change();
        });
    }
};