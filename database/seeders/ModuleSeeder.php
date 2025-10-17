<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Dashboard',
                'slug' => 'dashboard',
                'description' => 'Main dashboard module for overview and analytics',
                'icon' => 'ri-dashboard-line',
                'route' => 'dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'User Management',
                'slug' => 'user-management',
                'description' => 'Manage users, roles, and permissions',
                'icon' => 'ri-user-settings-line',
                'route' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Content Management',
                'slug' => 'content-management',
                'description' => 'Manage content, categories, and media',
                'icon' => 'ri-file-text-line',
                'route' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Reports & Analytics',
                'slug' => 'reports-analytics',
                'description' => 'Generate reports and view analytics',
                'icon' => 'ri-bar-chart-2-line',
                'route' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Settings',
                'slug' => 'settings',
                'description' => 'System settings and configuration',
                'icon' => 'ri-settings-3-line',
                'route' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Tools',
                'slug' => 'tools',
                'description' => 'Utility tools and features',
                'icon' => 'ri-tools-line',
                'route' => null,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($modules as $moduleData) {
            Module::create($moduleData);
        }

        $this->command->info('Modules created successfully!');
    }
}