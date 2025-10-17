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
        // Intentionally left blank.
        // Catatan: Konversi kolom BIGINT -> UUID di PostgreSQL membutuhkan USING clause
        // dan penyesuaian FK. Untuk menghindari downtime, kita akan lakukan
        // migrasi ini secara bertahap di ticket terpisah.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropPrimary(['id']);
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->bigIncrements('id')->change();
            $table->primary('id');
        });

        // Revert categories table
        Schema::table('categories', function (Blueprint $table) {
            $table->dropPrimary(['id']);
        });
        
        Schema::table('categories', function (Blueprint $table) {
            $table->bigIncrements('id')->change();
            $table->primary('id');
        });

        // Revert other tables if needed
        // Note: This is a complex operation and may require manual intervention
    }
};
