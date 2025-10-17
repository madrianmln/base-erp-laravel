<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\Module;

class UpdateMenuGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Updating menu groups for POS and Accounting modules...');

        // Update POS module menus
        $posModule = Module::where('slug', 'pos')->first();
        if ($posModule) {
            $posMenus = Menu::where('module_id', $posModule->id)->get();
            foreach ($posMenus as $menu) {
                $menu->update(['group' => 'pos']);
                $this->command->info("Updated menu '{$menu->name}' group to 'pos'");
            }
            $this->command->info("Updated {$posMenus->count()} POS module menus");
        }

        // Update Accounting module menus
        $accountingModule = Module::where('slug', 'accounting')->first();
        if ($accountingModule) {
            $accountingMenus = Menu::where('module_id', $accountingModule->id)->get();
            foreach ($accountingMenus as $menu) {
                $menu->update(['group' => 'accounting']);
                $this->command->info("Updated menu '{$menu->name}' group to 'accounting'");
            }
            $this->command->info("Updated {$accountingMenus->count()} Accounting module menus");
        }

        $this->command->info('Menu group update completed successfully!');
    }
}