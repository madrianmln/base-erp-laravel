<?php

namespace App\Http\Controllers\Setting;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class MasterUserController extends BaseMasterController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moduleData = $this->getMasterModuleData();
        $users = User::with('roles')->paginate(10);
        return view('setting.master-user.index', array_merge($moduleData, compact('users')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $moduleData = $this->getMasterModuleData();
        $roles = Role::all();
        return view('setting.master-user.create', array_merge($moduleData, compact('roles')));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users', 'regex:/^[a-zA-Z0-9_]+$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => ['array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return redirect()->route('settings.master-user.index')
            ->with('success', 'User berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $masterUser)
    {
        $moduleData = $this->getMasterModuleData();
        $masterUser->load('roles', 'permissions');
        return view('setting.master-user.show', array_merge($moduleData, compact('masterUser')));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $masterUser)
    {
        $moduleData = $this->getMasterModuleData();
        $roles = Role::all();
        $masterUser->load('roles');
        return view('setting.master-user.edit', array_merge($moduleData, compact('masterUser', 'roles')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $masterUser)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9_]+$/', 'unique:users,username,' . $masterUser->id],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $masterUser->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'roles' => ['array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        $updateData = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $masterUser->update($updateData);

        if ($request->has('roles')) {
            $masterUser->syncRoles($request->roles);
        }

        return redirect()->route('settings.master-user.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $masterUser)
    {
        // Prevent deleting current user
        if ($masterUser->id === auth()->id()) {
            return redirect()->route('settings.master-user.index')
                ->with('error', 'Tidak dapat menghapus user yang sedang login.');
        }

        $masterUser->delete();

        return redirect()->route('settings.master-user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}