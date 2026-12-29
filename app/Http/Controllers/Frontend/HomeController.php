<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Post;
use App\Models\Province;
use App\Models\Section;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $slider = Slider::with('translations')->orderBy('id', 'desc')->get();
        $product = Post::with(['translations', 'Category.translations', 'Province.translations'])
            ->where('hot', 'true')
            ->where('status', 'true')
            ->where('sort_by', 'Product')
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();
        $allProjects = Post::with(['translations', 'Category.translations', 'Province.translations'])
            ->where('status', 'true')
            ->where('sort_by', 'Product')
            ->orderByRaw("CASE WHEN hot = 'true' THEN 0 ELSE 1 END")
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();
        $news = Post::with(['translations', 'Category.translations'])
            ->where('sort_by', 'News')
            ->where('status', 'true')
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();
        $provinces = Province::with(['translations', 'Post' => function ($q) {
                $q->where('status', 'true')->where('sort_by', 'Product');
            }])
            ->where('home', 'true')
            ->get()
            ->sortByDesc(fn($p) => $p->Post->count())
            ->values();
        $categories = Category::with('translations')
            ->where('sort_by', 'Product')
            ->where('parent', '>', 0)
            ->orderBy('id', 'asc')
            ->get();
        $totalProjects = $allProjects->count();

        return view('pages.home', compact('slider', 'product', 'allProjects', 'news', 'provinces', 'categories', 'totalProjects'));
    }

    public function category(Request $request, $slug)
    {
        $data = Category::with('translations')->whereTranslation('slug', $slug)->first()
            ?? Category::with('translations')->where('slug', $slug)->firstOrFail();

        $viSlug = optional($data->translate('vi'))->slug ?? $data->getRawOriginal('slug');

        if ($viSlug === 'gioi-thieu') {
            return view('pages.about', compact('data'));
        }
        if ($viSlug === 'lien-he') {
            return view('pages.contact', compact('data'));
        }

        if ($data->sort_by === 'Product') {
            $cats = Category::with('translations')->where('sort_by', 'Product')->where('parent', '>', 0)->get();
            $provinces = Province::with('translations')->get();

            $defaultCatIds = array_merge(
                [$data->id],
                Category::where('parent', $data->id)->pluck('id')->toArray()
            );

            $selectedCatIds = $request->input('categories', []);
            $catIds = !empty($selectedCatIds) ? $selectedCatIds : $defaultCatIds;
            $provinceIds = $request->input('provinces', []);
            $key = trim((string) $request->get('key', ''));

            $query = Post::with(['translations', 'Category.translations', 'Province.translations', 'District', 'Street'])
                ->where('status', 'true');

            if ($key !== '') {
                $query->whereTranslationLike('name', "%{$key}%");
            }
            if (!empty($catIds)) {
                $query->whereIn('category_id', $catIds);
            }
            if ((int) $request->get('for_sale', 0) === 1) {
                $query->where('for_sale', 1);
            }
            if ((int) $request->get('monopoly', 0) === 1) {
                $query->where('monopoly', 1);
            }
            if (!empty($provinceIds)) {
                $query->whereIn('province_id', $provinceIds);
            }

            $perPage = (int) $request->get('per_page', 12);
            $posts = $query->orderBy('updated_at', 'DESC')->orderBy('id', 'DESC')->paginate($perPage)->appends($request->query());

            return view('pages.category', compact('data', 'cats', 'provinces', 'posts'));
        }

        if ($data->sort_by === 'News') {
            $catArray = array_merge(
                [$data->id],
                Category::where('parent', $data->id)->pluck('id')->toArray()
            );

            $posts = Post::with(['translations', 'Category.translations', 'User'])
                ->whereIn('category_id', $catArray)
                ->where('status', 'true')
                ->orderBy('updated_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate((int) $request->get('per_page', 12))
                ->appends($request->query());

            return view('pages.news', compact('data', 'posts'));
        }

        abort(404);
    }

    public function province($slug)
    {
        $cats = Category::with('translations')->where('sort_by', 'Product')->where('parent', '>', 0)->get();
        $provinces = Province::with('translations')->get();
        $data = Province::with('translations')->whereTranslation('slug', $slug)->first()
            ?? Province::with('translations')->where('slug', $slug)->firstOrFail();

        $posts = Post::with(['translations', 'Category.translations', 'Province.translations', 'District', 'Street'])
            ->where('province_id', $data->id)
            ->where('status', 'true')
            ->orderBy('updated_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(30);

        return view('pages.category', compact('cats', 'provinces', 'data', 'posts'));
    }

    public function post($catslug, $slug)
    {
        $post = Post::with(['translations', 'Category.translations', 'Images', 'Province.translations', 'District', 'Ward', 'Street'])
            ->where(function ($q) use ($slug) {
                $q->whereTranslation('slug', $slug)->orWhere('slug', $slug);
            })
            ->where('status', 'true')
            ->whereHas('Category', function ($q) use ($catslug) {
                $q->whereTranslation('slug', $catslug)->orWhere('slug', $catslug);
            })
            ->firstOrFail();

        $currentLocale = app()->getLocale();
        $sections = Section::with(['translations', 'Images'])
            ->where('post_id', $post->id)
            ->orderBy('stt', 'asc')
            ->get()
            ->each(function ($section) use ($currentLocale) {
                $filtered = $section->Images->filter(function ($img) use ($currentLocale) {
                    return empty($img->locale) || $img->locale === $currentLocale;
                })->values();
                $section->setRelation('Images', $filtered);
            });

        $related_post = Post::with(['translations', 'Category.translations'])
            ->where('category_id', $post->category_id)
            ->where('status', 'true')
            ->where('id', '<>', $post->id)
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get();

        if ($post->sort_by === 'Product') {
            return view('pages.project', compact('post', 'sections', 'related_post'));
        }

        return view('pages.post', compact('post', 'related_post'));
    }

    public function sitemap()
    {
        $category = Category::with('translations')->get();
        $Post = Post::with(['translations', 'Category.translations'])->where('status', 'true')->get();

        return response()
            ->view('pages.sitemap', compact('category', 'Post'))
            ->header('Content-Type', 'text/xml');
    }

    public function submitQuestion(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:120',
            'content' => 'nullable|string|max:1000',
            'url' => 'nullable|string|max:500',
        ]);

        $customer = new Customer();
        $customer->name = $validated['name'];
        $customer->phone = $validated['phone'];
        $customer->email = $validated['email'] ?? null;
        $customer->content = trim(($validated['content'] ?? '') . ($validated['url'] ? ' | URL: ' . $validated['url'] : ''));
        $customer->save();

        return redirect()->back()->with('success', 'Cảm ơn quý khách đã gửi thông tin!');
    }
}
