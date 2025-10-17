<?php

namespace App\Http\Controllers\Setting;

use App\Models\Menu;
use App\Models\Module;
use Illuminate\Http\Request;

class MasterMenuController extends BaseMasterController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moduleData = $this->getMasterModuleData();
        
        $menuList = Menu::with(['module', 'parent', 'children'])->paginate(10);
        return view('setting.master-menu.index', array_merge($moduleData, compact('menuList')));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $moduleData = $this->getMasterModuleData();
        $modules = Module::active()->get();
        $parentMenus = Menu::parents()->get();
        return view('setting.master-menu.create', array_merge($moduleData, compact('modules', 'parentMenus')));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug',
            'description' => 'nullable|string',
            'group' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'url' => 'nullable|url',
            'parent_id' => 'nullable|exists:menus,id',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
            'is_external' => 'boolean',
        ]);

        Menu::create($request->all());

        return redirect()->route('settings.master-menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $masterMenu)
    {
        $moduleData = $this->getMasterModuleData();
        $masterMenu->load(['module', 'parent', 'children']);
        return view('setting.master-menu.show', array_merge($moduleData, compact('masterMenu')));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $masterMenu)
    {
        $moduleData = $this->getMasterModuleData();
        $modules = Module::active()->get();
        $parentMenus = Menu::parents()->get();
        return view('setting.master-menu.edit', array_merge($moduleData, compact('masterMenu', 'modules', 'parentMenus')));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $masterMenu)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:menus,slug,' . $masterMenu->id,
            'description' => 'nullable|string',
            'group' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'url' => 'nullable|url',
            'parent_id' => 'nullable|exists:menus,id',
            'sort_order' => 'integer|min:0',
            'is_active' => 'boolean',
            'is_external' => 'boolean',
        ]);

        $masterMenu->update($request->all());

        return redirect()->route('settings.master-menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $masterMenu)
    {
        $masterMenu->delete();

        return redirect()->route('settings.master-menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}