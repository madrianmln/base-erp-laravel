<?php

namespace App\Http\Controllers\POS;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;

class POSController extends BaseController
{
    /**
     * Display the POS dashboard.
     */
    public function dashboard()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'POS Dashboard'
        ]));
    }
    
    /**
     * Display sales page.
     */
    public function sales()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'POS Sales'
        ]));
    }
    
    /**
     * Display products page.
     */
    public function products()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'POS Products'
        ]));
    }
    
    /**
     * Display customers page.
     */
    public function customers()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'POS Customers'
        ]));
    }
    
    /**
     * Display reports page.
     */
    public function reports()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'POS Reports'
        ]));
    }
}