<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleLauncherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing modules first
        Module::truncate();

        $modules = [
            [
                'name' => 'POS',
                'slug' => 'pos',
                'description' => 'Point of Sale system for sales transactions',
                'icon' => 'ri-shopping-cart-line',
                'route' => 'pos.dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Accounting',
                'slug' => 'accounting',
                'description' => 'Financial management and accounting system',
                'icon' => 'ri-calculator-line',
                'route' => 'accounting.dashboard',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Settings',
                'slug' => 'settings',
                'description' => 'System settings and configuration',
                'icon' => 'ri-settings-3-line',
                'route' => 'settings.dashboard',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($modules as $moduleData) {
            Module::create($moduleData);
        }

        $this->command->info('Launcher modules (POS, Accounting, Settings) created successfully!');
    }
}
