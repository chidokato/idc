<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AutoTranslationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    /**
     * Return IDs of records missing translations in at least one target language.
     */
    public function pending(Request $request, AutoTranslationService $translator): JsonResponse
    {
        $data = $request->validate([
            'model' => 'required|string|in:post,category,menu,slider,province,setting',
            'type' => 'nullable|string|max:50',
        ]);

        $ids = $translator->getPendingIds($data['model'], $data['type'] ?? null);

        return response()->json([
            'success' => true,
            'ids' => $ids,
            'total' => count($ids),
        ]);
    }

    /**
     * Auto-translate a single persisted record (and its Sections if model=post) from Vietnamese.
     */
    public function translateItem(Request $request, AutoTranslationService $translator): JsonResponse
    {
        @set_time_limit(180);

        $data = $request->validate([
            'model' => 'required|string|in:post,section,category,menu,slider,province,setting',
            'id' => 'required|integer|min:1',
            'force' => 'nullable|boolean',
            'locales' => 'nullable|array',
            'locales.*' => 'string|in:en,zh,ko,ja',
        ]);

        $modelKey = strtolower($data['model']);
        $config = $translator->getConfig($modelKey);
        if (!$config) {
            return response()->json(['success' => false, 'message' => 'Loại dữ liệu không hợp lệ.'], 422);
        }

        $modelClass = $config['class'];
        $item = $modelClass::with('translations')->find($data['id']);

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy bản ghi.'], 404);
        }

        if (!$item->translate('vi')) {
            return response()->json([
                'success' => false,
                'message' => 'Bản ghi này chưa có nội dung Tiếng Việt (VI) để làm nguồn dịch.',
            ], 422);
        }

        $force = (bool) ($data['force'] ?? false);
        $locales = $data['locales'] ?? null;

        $changed = $translator->translateModelItem($item, $modelKey, $locales, $force);

        $item->unsetRelation('translations');
        $item->load('translations');

        $hasTranslations = [];
        $slugs = [];
        foreach (array_keys(supported_locales()) as $loc) {
            $hasTranslations[$loc] = $item->hasTranslation($loc);
            $slugs[$loc] = $item->translate($loc)?->slug ?? null;
        }

        return response()->json([
            'success' => true,
            'changed' => $changed,
            'id' => $item->id,
            'model' => $modelKey,
            'has_translations' => $hasTranslations,
            'slugs' => $slugs,
        ]);
    }

    /**
     * Auto-translate live form field values from Vietnamese without requiring a DB save first.
     */
    public function translateFields(Request $request, AutoTranslationService $translator): JsonResponse
    {
        @set_time_limit(180);

        $data = $request->validate([
            'fields' => 'required|array',
            'locales' => 'nullable|array',
            'locales.*' => 'string|in:en,zh,ko,ja',
            'slug_source' => 'nullable|string|max:64',
        ]);

        $fields = [];
        foreach ($data['fields'] as $key => $val) {
            if (is_string($key)) {
                $fields[$key] = is_scalar($val) ? (string) $val : '';
            }
        }

        $translations = $translator->translateFieldsPayload(
            $fields,
            $data['locales'] ?? null,
            $data['slug_source'] ?? null
        );

        return response()->json([
            'success' => true,
            'translations' => $translations,
        ]);
    }
}
