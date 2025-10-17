<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ExampleController;
use App\Http\Controllers\LauncherController;
use App\Http\Controllers\POS\POSController;
use App\Http\Controllers\Accounting\AccountingController;
use App\Http\Controllers\Setting\SettingController;
use App\Http\Controllers\Setting\MasterUserController;
use App\Http\Controllers\Setting\MasterRoleController;
use App\Http\Controllers\Setting\MasterMenuController;
use App\Http\Controllers\Setting\MasterPermissionController;
use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return view('welcome');
});

// Redirect root to launcher for authenticated users
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('launcher');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Launcher routes
    Route::get('/launcher', [LauncherController::class, 'index'])->name('launcher');
    Route::get('/launcher/module/{moduleSlug}', [LauncherController::class, 'setActiveModule'])->name('launcher.module');
    
    // POS Module routes
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/dashboard', [POSController::class, 'dashboard'])->name('dashboard')->middleware('permission:pos.dashboard');
        Route::get('/sales', [POSController::class, 'sales'])->name('sales')->middleware('permission:pos.sales');
        Route::get('/products', [POSController::class, 'products'])->name('products')->middleware('permission:pos.products');
        Route::get('/customers', [POSController::class, 'customers'])->name('customers')->middleware('permission:pos.customers');
        Route::get('/reports', [POSController::class, 'reports'])->name('reports')->middleware('permission:pos.reports');
    });
    
    // Accounting Module routes
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/dashboard', [AccountingController::class, 'dashboard'])->name('dashboard')->middleware('permission:accounting.dashboard');
        Route::get('/chart-of-accounts', [AccountingController::class, 'chartOfAccounts'])->name('chart-of-accounts')->middleware('permission:accounting.chart-of-accounts');
        Route::get('/journal-entries', [AccountingController::class, 'journalEntries'])->name('journal-entries')->middleware('permission:accounting.journal-entries');
        Route::get('/general-ledger', [AccountingController::class, 'generalLedger'])->name('general-ledger')->middleware('permission:accounting.general-ledger');
        Route::get('/financial-reports', [AccountingController::class, 'financialReports'])->name('financial-reports')->middleware('permission:accounting.financial-reports');
    });
    
    // Settings Module routes
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/dashboard', [SettingController::class, 'dashboard'])->name('dashboard')->middleware('permission:settings.dashboard');
        Route::get('/company-profile', [SettingController::class, 'companyProfile'])->name('company-profile')->middleware('permission:settings.company-profile');
        Route::get('/user-management', [SettingController::class, 'userManagement'])->name('user-management')->middleware('permission:settings.user-management');
        Route::get('/system-settings', [SettingController::class, 'systemSettings'])->name('system-settings')->middleware('permission:settings.system-settings');
        Route::get('/backup-restore', [SettingController::class, 'backupRestore'])->name('backup-restore')->middleware('permission:settings.backup-restore');
        
        // Master Management routes
        Route::resource('master-user', MasterUserController::class)->middleware('permission:settings.master-user.index');
        Route::resource('master-role', MasterRoleController::class)->middleware('permission:settings.master-role.index');
        Route::resource('master-menu', MasterMenuController::class)->middleware('permission:settings.master-menu.index');
        Route::resource('master-permission', MasterPermissionController::class)->middleware('permission:settings.master-permission.index');
    });
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Example routes demonstrating camelCase usage
    Route::get('/example/user-data', [ExampleController::class, 'getUserData'])->name('example.userData');
    Route::get('/example/export-excel', [ExampleController::class, 'exportUserData'])->name('example.exportExcel');
    Route::get('/example/generate-pdf', [ExampleController::class, 'generateUserReport'])->name('example.generatePdf');
    Route::post('/example/upload-avatar', [ExampleController::class, 'uploadUserAvatar'])->name('example.uploadAvatar');
});

require __DIR__.'/auth.php';
