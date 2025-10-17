<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Seed roles and permissions first
            RolePermissionSeeder::class,
            
            // Then seed users with roles
            UserSeeder::class,
            
            // Seed categories
            CategorySeeder::class,
            
            // Seed launcher modules (POS, Accounting, Setting)
            ModuleLauncherSeeder::class,
            
            // Finally seed launcher menus
            MenuLauncherSeeder::class,
        ]);
    }
}
