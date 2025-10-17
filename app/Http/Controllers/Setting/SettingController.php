<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;

class SettingController extends BaseController
{
    /**
     * Display the Setting dashboard.
     */
    public function dashboard()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Setting Dashboard'
        ]));
    }
    
    /**
     * Display company profile page.
     */
    public function companyProfile()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Company Profile'
        ]));
    }
    
    /**
     * Display user management page.
     */
    public function userManagement()
    {
        $moduleData = $this->getModuleData();
        
        return view('setting.user-management', array_merge($moduleData, [
            'pageTitle' => 'User Management'
        ]));
    }
    
    /**
     * Display system settings page.
     */
    public function systemSettings()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'System Settings'
        ]));
    }
    
    /**
     * Display backup & restore page.
     */
    public function backupRestore()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Backup & Restore'
        ]));
    }
}