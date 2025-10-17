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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('email');
        });
        
        // Populate username for existing users
        $this->populateUsernames();
        
        // Make username NOT NULL after populating
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('username');
        });
    }
    
    /**
     * Populate usernames for existing users
     */
    private function populateUsernames(): void
    {
        $users = DB::table('users')->get();
        
        foreach ($users as $user) {
            // Generate username from email (before @) or name
            $username = $this->generateUsername($user->email, $user->name);
            
            // Ensure username is unique
            $originalUsername = $username;
            $counter = 1;
            while (DB::table('users')->where('username', $username)->exists()) {
                $username = $originalUsername . $counter;
                $counter++;
            }
            
            DB::table('users')
                ->where('id', $user->id)
                ->update(['username' => $username]);
        }
    }
    
    /**
     * Generate username from email or name
     */
    private function generateUsername(string $email, string $name): string
    {
        // Try to use email prefix first
        if (strpos($email, '@') !== false) {
            $emailPrefix = strtolower(explode('@', $email)[0]);
            // Remove special characters and keep only alphanumeric
            $emailPrefix = preg_replace('/[^a-z0-9]/', '', $emailPrefix);
            if (strlen($emailPrefix) >= 3) {
                return $emailPrefix;
            }
        }
        
        // Fallback to name
        $nameUsername = strtolower($name);
        $nameUsername = preg_replace('/[^a-z0-9]/', '', $nameUsername);
        
        // If name is too short, add some random characters
        if (strlen($nameUsername) < 3) {
            $nameUsername .= Str::random(3);
        }
        
        return $nameUsername;
    }
};