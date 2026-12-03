<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SliderController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        $items = Slider::with('translations')->orderBy('id', 'desc')->get();
        return view('admin.sliders.index', compact('items'));
    }

    public function create()
    {
        $item = new Slider();
        return view('admin.sliders.form', compact('item'));
    }

    public function store(Request $request)
    {
        $slider = new Slider();
        $slider->user_id = Auth::id();

        if ($request->hasFile('img')) {
            $slider->img = $this->uploadImage($request->file('img'), 'data/images');
        }

        $this->syncTranslations($slider, $request, ['name', 'note', 'content']);
        $slider->save();

        return redirect()->route('admin.sliders.index')->with('success', 'Thêm slider thành công!');
    }

    public function edit(Slider $slider)
    {
        $slider->load('translations');
        return view('admin.sliders.form', ['item' => $slider]);
    }

    public function update(Request $request, Slider $slider)
    {
        if ($request->hasFile('img')) {
            $slider->img = $this->uploadImage($request->file('img'), 'data/images');
        }

        $this->syncTranslations($slider, $request, ['name', 'note', 'content']);
        $slider->save();

        return redirect()->route('admin.sliders.index')->with('success', 'Cập nhật slider thành công!');
    }

    public function destroy(Slider $slider)
    {
        $slider->delete();
        return redirect()->route('admin.sliders.index')->with('success', 'Đã xóa slider!');
    }
}
