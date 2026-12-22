<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SharedDbConfigController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SsoAppController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\SsoController;
use Illuminate\Support\Facades\Route;

// ================== CENTRALIZED SSO PORTAL ==================
$ssoRoutes = function () {
    Route::prefix('sso')->name('sso.')->group(function () {
        Route::get('login', [SsoController::class, 'showLogin'])->name('login');
        Route::post('login', [SsoController::class, 'login'])->name('login.submit');
        Route::get('google', [SsoController::class, 'redirectToGoogle'])->name('google');
        Route::get('profile', [SsoController::class, 'showProfile'])->name('profile');
        Route::post('profile', [SsoController::class, 'updateProfile'])->name('profile.update');
        Route::get('apps', [SsoController::class, 'apps'])->name('apps');
        Route::get('launch/{app}', [SsoController::class, 'launch'])->name('launch');
        Route::get('local-login', [SsoController::class, 'localLogin'])->name('local-login');
        Route::get('logout', [SsoController::class, 'logout'])->name('logout');
    });
};
$ssoRoutes();
Route::get('auth/google/callback', [SsoController::class, 'handleGoogleCallback'])->name('sso.google.callback');

// ================== ADMIN CMS ==================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('translations/pending', [TranslationController::class, 'pending'])->name('translations.pending');
        Route::post('translations/item', [TranslationController::class, 'translateItem'])->name('translations.item');
        Route::post('translations/fields', [TranslationController::class, 'translateFields'])->name('translations.fields');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('menus', MenuController::class)->except(['show']);
        Route::resource('sliders', SliderController::class)->except(['show']);
        Route::get('posts/search-projects', [PostController::class, 'searchProjects'])->name('posts.search-projects');
        Route::post('posts/quick-create', [PostController::class, 'quickCreate'])->name('posts.quick-create');
        Route::post('upload-image', [PostController::class, 'uploadEditorImage'])->name('upload-image');
        Route::delete('posts/sections/{section}', [PostController::class, 'destroySection'])->name('posts.sections.destroy');
        Route::delete('posts/images/{image}', [PostController::class, 'destroyImage'])->name('posts.images.destroy');
        Route::resource('posts', PostController::class)->except(['show']);
        Route::resource('provinces', ProvinceController::class)->only(['index', 'edit', 'update']);
        Route::get('provinces/{province}/wards', [PostController::class, 'getWards'])->name('provinces.wards');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
        Route::post('shared-db-configs/test-connection', [SharedDbConfigController::class, 'testConnection'])->name('shared-db-configs.test-connection');
        Route::patch('shared-db-configs/{sharedDbConfig}/toggle-status', [SharedDbConfigController::class, 'toggleStatus'])->name('shared-db-configs.toggle-status');
        Route::resource('shared-db-configs', SharedDbConfigController::class)->except(['show']);
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::post('users/sync-hcc', [UserController::class, 'syncHcc'])->name('users.sync-hcc');
        Route::delete('users/bulk-destroy', [UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('sso-apps', [SsoAppController::class, 'index'])->name('sso-apps.index');
        Route::post('sso-apps/update-all', [SsoAppController::class, 'updateAll'])->name('sso-apps.update-all');
        Route::post('sso-apps', [SsoAppController::class, 'store'])->name('sso-apps.store');
        Route::delete('sso-apps/{id}', [SsoAppController::class, 'destroy'])->name('sso-apps.destroy');
    });
});

// ================== FRONTEND (5 LANGUAGES) ==================
$frontendRoutes = function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
    Route::post('question', [HomeController::class, 'submitQuestion'])->name('question');
    Route::get('location/{slug}', [HomeController::class, 'province'])->name('location');
    Route::get('{slug}', [HomeController::class, 'category'])->name('category');
    Route::get('{catslug}/{slug}', [HomeController::class, 'post'])->name('post');
};

Route::prefix('{locale}')
    ->where(['locale' => 'en|zh|ko|ja'])
    ->name('locale.')
    ->group(function () use ($frontendRoutes, $ssoRoutes) {
        $ssoRoutes();
        $frontendRoutes();
    });

$frontendRoutes();
