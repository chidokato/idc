<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        $items = Category::with('translations')->orderBy('view', 'asc')->orderBy('id', 'desc')->get();
        return view('admin.categories.index', compact('items'));
    }

    public function create()
    {
        $parents = Category::with('translations')->orderBy('view', 'asc')->get();
        $item = new Category();
        return view('admin.categories.form', compact('item', 'parents'));
    }

    public function store(Request $request)
    {
        $category = new Category();
        $category->user_id = Auth::id();
        $category->status = $request->has('status') ? 'true' : 'false';
        $category->sort_by = $request->input('sort_by', 'Product');
        $category->parent = (int) $request->input('parent', 0);
        $category->view = (int) $request->input('view', 0);
        $category->icon = $request->input('icon');

        if ($request->hasFile('img')) {
            $category->img = $this->uploadImage($request->file('img'), 'data/category/800');
        }

        $this->syncTranslations($category, $request, ['name', 'slug', 'content', 'title', 'description'], 'name');
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Tạo danh mục thành công!');
    }

    public function edit(Category $category)
    {
        $category->load('translations');
        $parents = Category::with('translations')->where('id', '!=', $category->id)->orderBy('view', 'asc')->get();
        return view('admin.categories.form', ['item' => $category, 'parents' => $parents]);
    }

    public function update(Request $request, Category $category)
    {
        $category->status = $request->has('status') ? 'true' : 'false';
        $category->sort_by = $request->input('sort_by', $category->sort_by);
        $category->parent = (int) $request->input('parent', 0);
        $category->view = (int) $request->input('view', 0);
        $category->icon = $request->input('icon');

        if ($request->hasFile('img')) {
            $category->img = $this->uploadImage($request->file('img'), 'data/category/800');
        }

        $this->syncTranslations($category, $request, ['name', 'slug', 'content', 'title', 'description'], 'name');
        $category->save();

        return redirect()->route('admin.categories.index')->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Đã xóa danh mục!');
    }
}
