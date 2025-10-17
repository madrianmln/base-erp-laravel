<?php

namespace App\Http\Controllers\Setting;

use App\Models\Permission;
use Illuminate\Http\Request;

class MasterPermissionController extends BaseMasterController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moduleData = $this->getMasterModuleData();
        $permissions = Permission::paginate(10);
        return view('setting.master-permission.index', array_merge($moduleData, compact('permissions')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $moduleData = $this->getMasterModuleData();
        return view('setting.master-permission.create', $moduleData);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions'],
            'guard_name' => ['required', 'string', 'max:255'],
        ]);

        Permission::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name ?? 'web',
        ]);

        return redirect()->route('settings.master-permission.index')
            ->with('success', 'Permission berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $masterPermission)
    {
        return view('setting.master-permission.show', compact('masterPermission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $masterPermission)
    {
        return view('setting.master-permission.edit', compact('masterPermission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $masterPermission)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name,' . $masterPermission->id],
            'guard_name' => ['required', 'string', 'max:255'],
        ]);

        $masterPermission->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        return redirect()->route('settings.master-permission.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $masterPermission)
    {
        // Check if permission is being used by roles
        if ($masterPermission->roles()->count() > 0) {
            return redirect()->route('settings.master-permission.index')
                ->with('error', 'Permission tidak dapat dihapus karena masih digunakan oleh role.');
        }

        $masterPermission->delete();

        return redirect()->route('settings.master-permission.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}