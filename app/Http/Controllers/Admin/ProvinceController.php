<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        $items = Province::with('translations')->orderByRaw("CASE WHEN home = 'true' THEN 0 ELSE 1 END")->orderBy('id', 'asc')->get();
        return view('admin.provinces.index', compact('items'));
    }

    public function edit(Province $province)
    {
        $province->load('translations');
        return view('admin.provinces.form', ['item' => $province]);
    }

    public function update(Request $request, Province $province)
    {
        $province->home = $request->has('home') ? 'true' : null;
        if ($request->hasFile('img')) {
            $province->img = $this->uploadImage($request->file('img'), 'data/images');
        }
        $this->syncTranslations($province, $request, ['name', 'slug'], 'name');
        $province->save();

        return redirect()->route('admin.provinces.index')->with('success', 'Cập nhật tỉnh thành thành công!');
    }
}
