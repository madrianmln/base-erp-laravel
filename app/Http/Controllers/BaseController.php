<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Module;
use Illuminate\Http\Request;

abstract class BaseController extends Controller
{
    /**
     * Get module data based on current route or session
     */
    protected function getModuleData()
    {
        $activeModule = $this->detectActiveModule();
        $menus = collect(); // Default empty collection

        if ($activeModule && isset($activeModule['id'])) {
            $menus = Menu::where('module_id', $activeModule['id'])
                        ->active()
                        ->ordered()
                        ->get();
        }
        
        return compact('activeModule', 'menus');
    }

    /**
     * Detect active module based on current route
     */
    protected function detectActiveModule()
    {
        $currentRoute = request()->route();
        $routeName = $currentRoute ? $currentRoute->getName() : '';
        
        // Detect module based on route prefix
        if (str_starts_with($routeName, 'pos.')) {
            return $this->getModuleBySlug('pos');
        } elseif (str_starts_with($routeName, 'accounting.')) {
            return $this->getModuleBySlug('accounting');
        } elseif (str_starts_with($routeName, 'settings.')) {
            return $this->getModuleBySlug('settings');
        }
        
        // Fallback to session if route detection fails
        return session('active_module');
    }

    /**
     * Get module by slug
     */
    protected function getModuleBySlug($slug)
    {
        $module = Module::where('slug', $slug)->where('is_active', true)->first();
        return $module ? $module->toArray() : null;
    }
}
