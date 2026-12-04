<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Images;
use App\Models\Post;
use App\Models\Province;
use App\Models\Section;
use App\Models\Ward;
use App\Traits\SavesTranslations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    use SavesTranslations;

    public function index(Request $request)
    {
        $type = $request->get('type', 'Product');
        $q = trim((string) $request->get('q', ''));
        $categoryId = $request->get('category_id', '');
        $defaultStatus = $type === 'Product' ? 'true' : '';
        $status = $request->has('status') ? (string) $request->get('status', '') : $defaultStatus;
        $hot = $request->get('hot', '');

        $query = Post::with(['translations', 'Category.translations', 'Province.translations'])
            ->where('sort_by', $type)
            ->orderBy('updated_at', 'desc')
            ->orderBy('id', 'desc');

        $allCategories = Category::with('translations')->where('sort_by', $type)->orderBy('id')->get();

        if ($q !== '') {
            $query->whereTranslationLike('name', "%{$q}%");
        }
        if ($categoryId !== '' && $categoryId !== null) {
            $categoryIds = $this->collectDescendantCategoryIds($allCategories, (int) $categoryId);
            $query->whereIn('category_id', $categoryIds);
        }
        if ($status === 'true' || $status === 'false') {
            $query->where('status', $status);
        }
        if ($hot === 'true') {
            $query->where('hot', 'true');
        }

        $categories = $this->buildCategoryTree($allCategories);
        $items = $query->paginate(20)->appends($request->query());

        if ($request->ajax()) {
            return response()->json([
                'html' => view('admin.posts._table', compact('items', 'type'))->render(),
            ]);
        }

        return view('admin.posts.index', compact('items', 'type', 'q', 'categories', 'categoryId', 'status', 'hot'));
    }

    public function searchProjects(Request $request)
    {
        $keyword = trim((string) $request->get('q', ''));

        $query = Post::with('translations')
            ->where('sort_by', 'Product')
            ->orderBy('id', 'desc');

        if ($keyword !== '') {
            $query->whereTranslationLike('name', "%{$keyword}%");
        }

        $results = $query->limit(20)->get()->map(function ($project) {
            return [
                'id' => (string) $project->id,
                'text' => $project->translate('vi')?->name ?? ('Dự án #' . $project->id),
                'slug' => $project->translate('vi')?->slug ?? '',
            ];
        })->values();

        return response()->json([
            'results' => $results,
        ]);
    }

    public function quickCreate(Request $request)
    {
        $request->validate([
            'project_id' => 'nullable|integer|exists:posts,id',
            'project_name' => 'nullable|string|max:255',
        ]);

        $projectId = $request->input('project_id');
        $projectName = trim((string) $request->input('project_name', ''));

        if ($projectId) {
            return redirect()->route('admin.posts.edit', $projectId);
        }

        if ($projectName === '') {
            return redirect()->back()->withErrors(['project_name' => 'Vui lòng chọn hoặc nhập tên dự án.']);
        }

        $slug = Str::slug($projectName, '-');
        $existingPost = Post::where('sort_by', 'Product')
            ->whereTranslation('slug', $slug)
            ->first();

        if ($existingPost) {
            return redirect()->route('admin.posts.edit', $existingPost)
                ->with('success', 'Dự án đã tồn tại trong hệ thống, đã chuyển đến trang chỉnh sửa.');
        }

        $post = new Post();
        $post->user_id = Auth::id();
        $post->status = 'true';
        $post->sort_by = 'Product';
        $rawSlug = $slug ?: Str::random(8);
        $post->setRawAttributes(array_merge($post->getAttributes(), ['slug' => $rawSlug]));
        $post->save();

        $vi = $post->translateOrNew('vi');
        $vi->name = $projectName;
        $vi->slug = $slug;
        $post->save();

        return redirect()->route('admin.posts.edit', $post)
            ->with('success', 'Đã tạo dự án mới! Vui lòng cập nhật thêm thông tin chi tiết.');
    }

    private function buildCategoryTree($categories, int $parentId = 0, int $level = 0): array
    {
        $tree = [];
        foreach ($categories as $cat) {
            if ((int) ($cat->parent ?? 0) === $parentId) {
                $cat->tree_prefix = str_repeat('— ', $level);
                $tree[] = $cat;
                $tree = array_merge($tree, $this->buildCategoryTree($categories, (int) $cat->id, $level + 1));
            }
        }
        return $tree;
    }

    private function collectDescendantCategoryIds($categories, int $parentId): array
    {
        $ids = [$parentId];
        foreach ($categories as $cat) {
            if ((int) ($cat->parent ?? 0) === $parentId) {
                $ids = array_merge($ids, $this->collectDescendantCategoryIds($categories, (int) $cat->id));
            }
        }
        return array_values(array_unique($ids));
    }

    public function create(Request $request)
    {
        $type = $request->get('type', 'Product');
        $item = new Post(['sort_by' => $type, 'status' => 'true']);
        $categories = Category::with('translations')->where('sort_by', $type)->get();
        $provinces = Province::with('translations')->orderBy('name')->get();
        $wards = collect();

        return view('admin.posts.form', compact('item', 'type', 'categories', 'provinces', 'wards'));
    }

    public function store(Request $request)
    {
        $type = $request->input('sort_by', 'Product');
        $post = new Post();
        $post->user_id = Auth::id();
        $post->sort_by = $type;
        $viSlug = trim((string) $request->input('translations.vi.slug', ''));
        if ($viSlug === '') {
            $viSlug = Str::slug((string) $request->input('translations.vi.name', ''), '-');
        }
        $rawSlug = $viSlug !== '' ? $viSlug : Str::random(8);
        $post->setRawAttributes(array_merge($post->getAttributes(), ['slug' => $rawSlug]));
        $post->status = $request->has('status') ? 'true' : 'false';
        $post->category_id = $request->input('category_id');
        $post->province_id = $request->input('province_id') ?: null;
        $post->ward_id = $request->input('ward_id') ?: null;
        if ($post->ward_id) {
            $post->district_id = null;
        }
        $post->price = str_replace('.', '', (string) $request->input('price'));
        $post->price_max = str_replace('.', '', (string) $request->input('price_max'));
        $post->acreage = $request->input('acreage');
        $post->acreage_max = $request->input('acreage_max');
        $post->bedroom = $request->input('bedroom');
        $post->bedroom_max = $request->input('bedroom_max');
        $post->wc = $request->input('wc');
        $post->wc_max = $request->input('wc_max');
        $post->total_product = $request->input('total_product');
        $post->maps = $request->input('maps');
        $post->monopoly = $request->has('monopoly') ? '1' : '0';
        $post->for_sale = $request->has('for_sale') ? '1' : '0';
        $post->new_product = $request->has('new_product') ? '1' : '0';
        $post->hot = $request->has('hot') ? 'true' : null;

        if ($request->hasFile('img')) {
            $post->img = $this->uploadImage($request->file('img'), 'data/images');
        }

        $this->syncTranslations($post, $request, ['name', 'slug', 'detail', 'content', 'address', 'unit', 'title', 'description'], 'name');
        $post->save();

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $filename = $this->uploadImage($file, 'data/images');
                $img = new Images();
                $img->post_id = $post->id;
                $img->img = $filename;
                $img->name = $filename;
                $img->save();
            }
        }

        $this->syncSections($post, $request);

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Tạo bài viết thành công!');
    }

    public function edit(Post $post)
    {
        $post->load(['translations', 'Images', 'Section.translations', 'Section.Images']);
        $type = $post->sort_by ?: 'Product';
        $categories = Category::with('translations')->where('sort_by', $type)->get();
        $provinces = Province::with('translations')->orderBy('name')->get();
        $wards = $post->province_id
            ? Ward::where('province_id', $post->province_id)->orderBy('name')->get()
            : collect();

        return view('admin.posts.form', [
            'item' => $post,
            'type' => $type,
            'categories' => $categories,
            'provinces' => $provinces,
            'wards' => $wards,
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $post->status = $request->has('status') ? 'true' : 'false';
        $post->category_id = $request->input('category_id');
        $post->province_id = $request->input('province_id') ?: null;
        $post->ward_id = $request->input('ward_id') ?: null;
        if ($post->ward_id) {
            $post->district_id = null;
        }
        $post->price = str_replace('.', '', (string) $request->input('price'));
        $post->price_max = str_replace('.', '', (string) $request->input('price_max'));
        $post->acreage = $request->input('acreage');
        $post->acreage_max = $request->input('acreage_max');
        $post->bedroom = $request->input('bedroom');
        $post->bedroom_max = $request->input('bedroom_max');
        $post->wc = $request->input('wc');
        $post->wc_max = $request->input('wc_max');
        $post->total_product = $request->input('total_product');
        $post->maps = $request->input('maps');
        $post->monopoly = $request->has('monopoly') ? '1' : '0';
        $post->for_sale = $request->has('for_sale') ? '1' : '0';
        $post->new_product = $request->has('new_product') ? '1' : '0';
        $post->hot = $request->has('hot') ? 'true' : null;

        if ($request->hasFile('img')) {
            $post->img = $this->uploadImage($request->file('img'), 'data/images');
        }

        $this->syncTranslations($post, $request, ['name', 'slug', 'detail', 'content', 'address', 'unit', 'title', 'description'], 'name');
        $post->save();

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $filename = $this->uploadImage($file, 'data/images');
                $img = new Images();
                $img->post_id = $post->id;
                $img->img = $filename;
                $img->name = $filename;
                $img->save();
            }
        }

        $this->syncSections($post, $request);
        $post->touch();

        return redirect()->route('admin.posts.edit', $post)->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroySection(Section $section)
    {
        foreach ($section->Images as $image) {
            $this->deleteImageFile($image->img);
            $image->delete();
        }

        if (method_exists($section, 'deleteTranslations')) {
            $section->deleteTranslations();
        }
        $section->delete();

        return response()->json(['success' => true]);
    }

    public function destroyImage(Images $image)
    {
        $this->deleteImageFile($image->img);
        $image->delete();

        return response()->json(['success' => true]);
    }

    private function deleteImageFile(?string $filename): void
    {
        if (!$filename) {
            return;
        }
        $path = public_path('data/images/' . $filename);
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    private function syncSections(Post $post, Request $request): void
    {
        $locales = array_keys(supported_locales());

        // Update existing sections
        foreach ($request->input('sections', []) as $secId => $secData) {
            $section = Section::find($secId);
            if (!$section || (int) $section->post_id !== (int) $post->id) {
                continue;
            }

            $section->stt = (int) ($secData['stt'] ?? $section->stt);
            $section->status = (int) ($secData['status'] ?? $section->status);

            foreach ($locales as $loc) {
                $locData = $secData['translations'][$loc] ?? null;
                if (!$locData) {
                    continue;
                }
                $hasValue = ($locData['tab'] ?? '') !== '' || ($locData['heading'] ?? '') !== '' || ($locData['content'] ?? '') !== '';
                if (!$hasValue && $loc !== 'vi' && !$section->hasTranslation($loc)) {
                    continue;
                }
                $t = $section->translateOrNew($loc);
                $t->tab = $locData['tab'] ?? $t->tab;
                $t->heading = $locData['heading'] ?? $t->heading;
                $t->content = $locData['content'] ?? $t->content;
            }
            $section->save();

            // Update existing image names and locales
            $allowedLocales = array_keys(supported_locales());
            foreach ($secData['image_names'] ?? [] as $imgId => $imgName) {
                $img = Images::where('id', $imgId)->where('section_id', $section->id)->first();
                if ($img) {
                    $img->name = (string) $imgName;
                    if (array_key_exists($imgId, $secData['image_locales'] ?? [])) {
                        $loc = trim((string) $secData['image_locales'][$imgId]);
                        $img->locale = in_array($loc, $allowedLocales, true) ? $loc : null;
                    }
                    $img->save();
                }
            }

            // Upload new images for this section
            if ($request->hasFile("sections.{$secId}.images")) {
                $this->storeSectionImages(
                    $section,
                    $request->file("sections.{$secId}.images"),
                    $request->input("sections.{$secId}.new_image_locales", [])
                );
            }
        }

        // Create new sections
        foreach ($request->input('new_sections', []) as $newKey => $secData) {
            $translations = $secData['translations'] ?? [];
            $hasContent = $request->hasFile("new_sections.{$newKey}.images");
            if (!$hasContent) {
                foreach ($locales as $loc) {
                    $locData = $translations[$loc] ?? [];
                    if (($locData['tab'] ?? '') !== '' || ($locData['heading'] ?? '') !== '' || ($locData['content'] ?? '') !== '') {
                        $hasContent = true;
                        break;
                    }
                }
            }
            if (!$hasContent) {
                continue;
            }

            $section = new Section();
            $section->post_id = $post->id;
            $section->stt = (int) ($secData['stt'] ?? 0);
            $section->status = (int) ($secData['status'] ?? 1);
            $section->save();

            foreach ($locales as $loc) {
                $locData = $translations[$loc] ?? null;
                if (!$locData) {
                    continue;
                }
                $hasValue = ($locData['tab'] ?? '') !== '' || ($locData['heading'] ?? '') !== '' || ($locData['content'] ?? '') !== '';
                if (!$hasValue && $loc !== 'vi') {
                    continue;
                }
                $t = $section->translateOrNew($loc);
                $t->tab = $locData['tab'] ?? '';
                $t->heading = $locData['heading'] ?? '';
                $t->content = $locData['content'] ?? '';
            }
            $section->save();

            if ($request->hasFile("new_sections.{$newKey}.images")) {
                $this->storeSectionImages(
                    $section,
                    $request->file("new_sections.{$newKey}.images"),
                    $request->input("new_sections.{$newKey}.new_image_locales", [])
                );
            }
        }
    }

    private function storeSectionImages(Section $section, array $files, array $newLocales = []): void
    {
        $allowedLocales = array_keys(supported_locales());
        foreach ($files as $idx => $file) {
            if (!$file) {
                continue;
            }
            $loc = trim((string) ($newLocales[$idx] ?? ''));
            $filename = $this->uploadImage($file, 'data/images');
            $img = new Images();
            $img->section_id = $section->id;
            $img->locale = in_array($loc, $allowedLocales, true) ? $loc : null;
            $img->img = $filename;
            $img->name = $filename;
            $img->save();
        }
    }

    public function destroy(Post $post)
    {
        $type = $post->sort_by ?: 'Product';
        $post->delete();
        return redirect()->route('admin.posts.index', ['type' => $type])->with('success', 'Đã xóa bài viết!');
    }

    public function getWards(Province $province)
    {
        $wards = Ward::where('province_id', $province->id)
            ->orderBy('name')
            ->get(['id', 'name', 'prefix']);

        return response()->json($wards);
    }

    /**
     * Handle image uploads from CKEditor 5 rich text editors.
     */
    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'upload' => ['required', 'image', 'max:20480'],
        ]);

        $filename = $this->uploadImage($request->file('upload'), 'data/images');

        return response()->json([
            'url' => asset('data/images/' . $filename),
        ]);
    }
}
