<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;

class AccountingController extends BaseController
{
    /**
     * Display the Accounting dashboard.
     */
    public function dashboard()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Accounting Dashboard'
        ]));
    }
    
    /**
     * Display chart of accounts page.
     */
    public function chartOfAccounts()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Chart of Accounts'
        ]));
    }
    
    /**
     * Display journal entries page.
     */
    public function journalEntries()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Journal Entries'
        ]));
    }
    
    /**
     * Display general ledger page.
     */
    public function generalLedger()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'General Ledger'
        ]));
    }
    
    /**
     * Display financial reports page.
     */
    public function financialReports()
    {
        $moduleData = $this->getModuleData();
        
        return view('layouts.app', array_merge($moduleData, [
            'pageTitle' => 'Financial Reports'
        ]));
    }
}