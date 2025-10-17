<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get modules
        $dashboardModule = Module::where('slug', 'dashboard')->first();
        $userModule = Module::where('slug', 'user-management')->first();
        $contentModule = Module::where('slug', 'content-management')->first();
        $reportsModule = Module::where('slug', 'reports-analytics')->first();
        $settingsModule = Module::where('slug', 'settings')->first();
        $toolsModule = Module::where('slug', 'tools')->first();

        $menus = [
            // Dashboard Module
            [
                'module_id' => $dashboardModule->id,
                'name' => 'Dashboard Overview',
                'slug' => 'dashboard-overview',
                'description' => 'Main dashboard with analytics and overview',
                'icon' => 'ri-dashboard-line',
                'route' => 'dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],

            // User Management Module
            [
                'module_id' => $userModule->id,
                'name' => 'Users',
                'slug' => 'users',
                'description' => 'Manage system users',
                'icon' => 'ri-user-line',
                'route' => 'users.index',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $userModule->id,
                'name' => 'Roles & Permissions',
                'slug' => 'roles-permissions',
                'description' => 'Manage roles and permissions',
                'icon' => 'ri-shield-user-line',
                'route' => 'roles.index',
                'sort_order' => 2,
                'is_active' => true,
            ],

            // Content Management Module
            [
                'module_id' => $contentModule->id,
                'name' => 'Categories',
                'slug' => 'categories',
                'description' => 'Manage content categories',
                'icon' => 'ri-folder-2-line',
                'route' => 'categories.index',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $contentModule->id,
                'name' => 'Content',
                'slug' => 'content',
                'description' => 'Manage content and articles',
                'icon' => 'ri-file-text-line',
                'route' => 'content.index',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'module_id' => $contentModule->id,
                'name' => 'Media Library',
                'slug' => 'media-library',
                'description' => 'Manage media files and uploads',
                'icon' => 'ri-image-line',
                'route' => 'media.index',
                'sort_order' => 3,
                'is_active' => true,
            ],

            // Reports & Analytics Module
            [
                'module_id' => $reportsModule->id,
                'name' => 'Sales Reports',
                'slug' => 'sales-reports',
                'description' => 'View sales analytics and reports',
                'icon' => 'ri-pie-chart-2-line',
                'route' => 'reports.sales',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $reportsModule->id,
                'name' => 'User Analytics',
                'slug' => 'user-analytics',
                'description' => 'View user activity and analytics',
                'icon' => 'ri-user-heart-line',
                'route' => 'reports.users',
                'sort_order' => 2,
                'is_active' => true,
            ],

            // Settings Module
            [
                'module_id' => $settingsModule->id,
                'name' => 'System Settings',
                'slug' => 'system-settings',
                'description' => 'Configure system settings',
                'icon' => 'ri-settings-3-line',
                'route' => 'settings.system',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'Profile Settings',
                'slug' => 'profile-settings',
                'description' => 'Manage your profile settings',
                'icon' => 'ri-user-settings-line',
                'route' => 'profile.edit',
                'sort_order' => 2,
                'is_active' => true,
            ],

            // Tools Module
            [
                'module_id' => $toolsModule->id,
                'name' => 'Export Excel',
                'slug' => 'export-excel',
                'description' => 'Export data to Excel format',
                'icon' => 'ri-file-excel-line',
                'route' => 'example.exportExcel',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $toolsModule->id,
                'name' => 'Generate PDF',
                'slug' => 'generate-pdf',
                'description' => 'Generate PDF reports',
                'icon' => 'ri-file-pdf-line',
                'route' => 'example.generatePdf',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'module_id' => $toolsModule->id,
                'name' => 'Media Upload',
                'slug' => 'media-upload',
                'description' => 'Upload and manage media files',
                'icon' => 'ri-upload-line',
                'route' => 'example.uploadAvatar',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($menus as $menuData) {
            Menu::create($menuData);
        }

        // Create some sub-menus (children)
        $userMenu = Menu::where('slug', 'users')->first();
        $rolesMenu = Menu::where('slug', 'roles-permissions')->first();
        
        if ($userMenu) {
            Menu::create([
                'module_id' => $userModule->id,
                'name' => 'Add New User',
                'slug' => 'add-new-user',
                'description' => 'Create a new user account',
                'icon' => 'ri-user-add-line',
                'route' => 'users.create',
                'parent_id' => $userMenu->id,
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }

        if ($rolesMenu) {
            Menu::create([
                'module_id' => $userModule->id,
                'name' => 'Create Role',
                'slug' => 'create-role',
                'description' => 'Create a new role',
                'icon' => 'ri-add-circle-line',
                'route' => 'roles.create',
                'parent_id' => $rolesMenu->id,
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }

        $this->command->info('Menus created successfully!');
    }
}