<?php

namespace App\Http\Controllers\Setting;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class MasterRoleController extends BaseMasterController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moduleData = $this->getMasterModuleData();
        $roles = Role::with('permissions')->paginate(10);
        return view('setting.master-role.index', array_merge($moduleData, compact('roles')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $moduleData = $this->getMasterModuleData();
        $permissions = Permission::all();
        return view('setting.master-role.create', array_merge($moduleData, compact('permissions')));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles'],
            'guard_name' => ['required', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name ?? 'web',
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('settings.master-role.index')
            ->with('success', 'Role berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $masterRole)
    {
        $moduleData = $this->getMasterModuleData();
        $masterRole->load('permissions');
        return view('setting.master-role.show', array_merge($moduleData, compact('masterRole')));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $masterRole)
    {
        $moduleData = $this->getMasterModuleData();
        $permissions = Permission::all();
        $masterRole->load('permissions');
        return view('setting.master-role.edit', array_merge($moduleData, compact('masterRole', 'permissions')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $masterRole)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $masterRole->id],
            'guard_name' => ['required', 'string', 'max:255'],
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        $masterRole->update([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
        ]);

        if ($request->has('permissions')) {
            $masterRole->syncPermissions($request->permissions);
        }

        return redirect()->route('settings.master-role.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $masterRole)
    {
        // Check if role is being used by users
        if ($masterRole->users()->count() > 0) {
            return redirect()->route('settings.master-role.index')
                ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh user.');
        }

        $masterRole->delete();

        return redirect()->route('settings.master-role.index')
            ->with('success', 'Role berhasil dihapus.');
    }
}