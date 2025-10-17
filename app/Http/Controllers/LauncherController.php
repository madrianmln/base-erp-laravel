<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LauncherController extends Controller
{
    /**
     * Display the launcher view with available modules.
     */
    public function index()
    {
        $allModules = Module::active()->ordered()->get();
        
        // Filter modules based on user permissions
        $modules = $allModules->filter(function ($module) {
            return $this->userHasAccessToModule($module);
        });
        
        return view('modules.launcher', compact('modules'));
    }
    
    /**
     * Check if user has access to any menu in the module
     */
    private function userHasAccessToModule($module)
    {
        $user = Auth::user();
        
        // Get all menus for this module
        $menus = Menu::where('module_id', $module->id)
                    ->where('is_active', true)
                    ->get();
        
        // If no menus exist for this module, check if user can access the module dashboard directly
        if ($menus->isEmpty()) {
            return $user->can($module->route);
        }
        
        // Check if user has permission to access any menu in this module
        foreach ($menus as $menu) {
            if ($menu->route && $user->can($menu->route)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Set active module in session and redirect to module dashboard.
     */
    public function setActiveModule(Request $request, $moduleSlug)
    {
        $module = Module::where('slug', $moduleSlug)->where('is_active', true)->first();
        
        if (!$module) {
            return redirect()->route('launcher')->with('error', 'Module not found or inactive.');
        }
        
        // Set active module in session
        session(['active_module' => $module->toArray()]);
        
        // Redirect to module dashboard
        if ($module->route) {
            return redirect()->route($module->route);
        }
        
        return redirect()->route('launcher')->with('error', 'Module route not configured.');
    }
}
