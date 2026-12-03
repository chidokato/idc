<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use SavesTranslations;

    public function index()
    {
        $item = Setting::with('translations')->findOrFail(1);
        return view('admin.settings.index', compact('item'));
    }

    public function update(Request $request)
    {
        $setting = Setting::findOrFail(1);
        $this->syncTranslations($setting, $request, ['name', 'address', 'title', 'description', 'footer', 'header']);

        $setting->hotline = $request->input('hotline');
        $setting->zalo = $request->input('zalo');
        $setting->email = $request->input('email');
        $setting->facebook = $request->input('facebook');
        $setting->youtube = $request->input('youtube');
        $setting->maps = $request->input('maps');

        if ($request->hasFile('img')) {
            $setting->img = $this->uploadImage($request->file('img'), 'data/images');
        }
        if ($request->hasFile('favicon')) {
            $setting->favicon = $this->uploadImage($request->file('favicon'), 'data/images');
        }

        $setting->save();

        return redirect()->route('admin.settings.index')->with('success', 'Đã lưu cấu hình website!');
    }
}
