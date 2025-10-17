<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use App\Models\Menu;
use App\Models\Module;

abstract class BaseMasterController extends BaseController
{
    /**
     * Get active module and menus data for master management
     * Always uses Settings module regardless of current route
     */
    protected function getMasterModuleData()
    {
        // Always use Settings module for master management
        $settingsModule = Module::where('slug', 'settings')->first();
        $activeModule = $settingsModule ? $settingsModule->toArray() : session('active_module');
        
        $menus = Menu::where('module_id', $activeModule['id'])
                    ->active()
                    ->ordered()
                    ->get();
        
        return compact('activeModule', 'menus');
    }
}
