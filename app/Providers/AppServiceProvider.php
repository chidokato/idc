<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::useBootstrapFive();

        try {
            DB::statement("SET time_zone = '+07:00'");
        } catch (\Throwable $e) {
            // Skip if DB not ready during artisan package discovery
        }

        View::composer(['layout.*', 'pages.*'], function ($view) {
            $setting = Setting::with('translations')->find(1);
            $menu = Menu::with('translations')->orderBy('view', 'asc')->get();

            $view->with([
                'setting' => $setting,
                'menu' => $menu,
            ]);
        });
    }
}
