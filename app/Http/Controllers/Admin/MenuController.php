<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        $items = Menu::with('translations')->orderBy('view', 'asc')->orderBy('id', 'asc')->get();
        return view('admin.menus.index', compact('items'));
    }

    public function create()
    {
        $parents = Menu::with('translations')->orderBy('view', 'asc')->get();
        $item = new Menu();
        return view('admin.menus.form', compact('item', 'parents'));
    }

    public function store(Request $request)
    {
        $menu = new Menu();
        $menu->user_id = Auth::id();
        $menu->parent = (int) $request->input('parent', 0);
        $menu->view = (int) $request->input('view', 0);

        $this->syncTranslations($menu, $request, ['name', 'slug'], 'name');
        $menu->save();

        return redirect()->route('admin.menus.index')->with('success', 'Tạo menu thành công!');
    }

    public function edit(Menu $menu)
    {
        $menu->load('translations');
        $parents = Menu::with('translations')->where('id', '!=', $menu->id)->orderBy('view', 'asc')->get();
        return view('admin.menus.form', ['item' => $menu, 'parents' => $parents]);
    }

    public function update(Request $request, Menu $menu)
    {
        $parent = (int) $request->input('parent', 0);
        if ($parent !== $menu->id) {
            $menu->parent = $parent;
        }
        $menu->view = (int) $request->input('view', 0);

        $this->syncTranslations($menu, $request, ['name', 'slug'], 'name');
        $menu->save();

        return redirect()->route('admin.menus.index')->with('success', 'Cập nhật menu thành công!');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Đã xóa menu!');
    }
}
