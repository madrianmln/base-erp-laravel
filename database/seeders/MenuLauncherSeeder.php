<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Menu;

class MenuLauncherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing menus first
        Menu::truncate();

        // Get modules
        $posModule = Module::where('slug', 'pos')->first();
        $accountingModule = Module::where('slug', 'accounting')->first();
        $settingsModule = Module::where('slug', 'settings')->first();

        $menus = [
            // POS Module Menus
            [
                'module_id' => $posModule->id,
                'name' => 'Dashboard',
                'slug' => 'pos-dashboard',
                'description' => 'POS Dashboard overview',
                'icon' => 'ri-dashboard-line',
                'route' => 'pos.dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $posModule->id,
                'name' => 'Sales',
                'slug' => 'pos-sales',
                'description' => 'Sales transactions',
                'icon' => 'ri-shopping-bag-line',
                'route' => 'pos.sales',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'module_id' => $posModule->id,
                'name' => 'Products',
                'slug' => 'pos-products',
                'description' => 'Product management',
                'icon' => 'ri-product-hunt-line',
                'route' => 'pos.products',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'module_id' => $posModule->id,
                'name' => 'Customers',
                'slug' => 'pos-customers',
                'description' => 'Customer management',
                'icon' => 'ri-user-line',
                'route' => 'pos.customers',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'module_id' => $posModule->id,
                'name' => 'Reports',
                'slug' => 'pos-reports',
                'description' => 'POS reports and analytics',
                'icon' => 'ri-bar-chart-2-line',
                'route' => 'pos.reports',
                'sort_order' => 5,
                'is_active' => true,
            ],

            // Accounting Module Menus
            [
                'module_id' => $accountingModule->id,
                'name' => 'Dashboard',
                'slug' => 'accounting-dashboard',
                'description' => 'Accounting Dashboard overview',
                'icon' => 'ri-dashboard-line',
                'route' => 'accounting.dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $accountingModule->id,
                'name' => 'Chart of Accounts',
                'slug' => 'accounting-chart-of-accounts',
                'description' => 'Manage chart of accounts',
                'icon' => 'ri-file-list-3-line',
                'route' => 'accounting.chart-of-accounts',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'module_id' => $accountingModule->id,
                'name' => 'Journal Entries',
                'slug' => 'accounting-journal-entries',
                'description' => 'Manage journal entries',
                'icon' => 'ri-file-edit-line',
                'route' => 'accounting.journal-entries',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'module_id' => $accountingModule->id,
                'name' => 'General Ledger',
                'slug' => 'accounting-general-ledger',
                'description' => 'View general ledger',
                'icon' => 'ri-book-open-line',
                'route' => 'accounting.general-ledger',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'module_id' => $accountingModule->id,
                'name' => 'Financial Reports',
                'slug' => 'accounting-financial-reports',
                'description' => 'Financial reports and statements',
                'icon' => 'ri-file-chart-line',
                'route' => 'accounting.financial-reports',
                'sort_order' => 5,
                'is_active' => true,
            ],

            // Settings Module Menus - General
            [
                'module_id' => $settingsModule->id,
                'name' => 'Dashboard',
                'slug' => 'settings-dashboard',
                'description' => 'Settings Dashboard overview',
                'group' => 'general',
                'icon' => 'ri-dashboard-line',
                'route' => 'settings.dashboard',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'Company Profile',
                'slug' => 'settings-company-profile',
                'description' => 'Manage company information',
                'group' => 'general',
                'icon' => 'ri-building-line',
                'route' => 'settings.company-profile',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'User Management',
                'slug' => 'settings-user-management',
                'description' => 'Manage users and permissions',
                'group' => 'general',
                'icon' => 'ri-user-settings-line',
                'route' => 'settings.user-management',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'System Settings',
                'slug' => 'settings-system-settings',
                'description' => 'System configuration',
                'group' => 'general',
                'icon' => 'ri-settings-3-line',
                'route' => 'settings.system-settings',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'Backup & Restore',
                'slug' => 'settings-backup-restore',
                'description' => 'Database backup and restore',
                'group' => 'general',
                'icon' => 'ri-database-2-line',
                'route' => 'settings.backup-restore',
                'sort_order' => 5,
                'is_active' => true,
            ],

            // Settings Module Menus - Masters
            [
                'module_id' => $settingsModule->id,
                'name' => 'Master User',
                'slug' => 'settings-master-user',
                'description' => 'Manage system users',
                'group' => 'masters',
                'icon' => 'ri-user-line',
                'route' => 'settings.master-user.index',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'Master Role',
                'slug' => 'settings-master-role',
                'description' => 'Manage system roles',
                'group' => 'masters',
                'icon' => 'ri-shield-user-line',
                'route' => 'settings.master-role.index',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'Master Menu',
                'slug' => 'settings-master-menu',
                'description' => 'Manage system menus',
                'group' => 'masters',
                'icon' => 'ri-menu-line',
                'route' => 'settings.master-menu.index',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'module_id' => $settingsModule->id,
                'name' => 'Master Permission',
                'slug' => 'settings-master-permission',
                'description' => 'Manage system permissions',
                'group' => 'masters',
                'icon' => 'ri-key-line',
                'route' => 'settings.master-permission.index',
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($menus as $menuData) {
            Menu::create($menuData);
        }

        $this->command->info('Launcher menus created successfully!');
    }
}
