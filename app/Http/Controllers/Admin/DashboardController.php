<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Province;
use App\Models\Slider;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'   => Post::where('sort_by', 'Product')->count(),
            'news'       => Post::where('sort_by', 'News')->count(),
            'categories' => Category::count(),
            'menus'      => Menu::count(),
            'sliders'    => Slider::count(),
            'provinces'  => Province::where('home', 'true')->count(),
            'customers'  => Customer::count(),
        ];

        $recentPosts = Post::with(['translations', 'Category.translations'])
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        $recentCustomers = Customer::orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentCustomers'));
    }
}
