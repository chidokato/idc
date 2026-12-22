<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Province;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Slider;
use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AutoTranslationService
{
    protected Client $http;
    protected array $cache = [];

    protected array $googleLocaleMap = [
        'en' => 'en',
        'zh' => 'zh-CN',
        'ko' => 'ko',
        'ja' => 'ja',
    ];

    public const MODEL_CONFIG = [
        'setting' => [
            'class' => Setting::class,
            'fields' => ['name', 'address', 'title', 'description'],
            'slug_map' => [],
        ],
        'menu' => [
            'class' => Menu::class,
            'fields' => ['name'],
            'slug_map' => ['slug' => 'name'],
        ],
        'category' => [
            'class' => Category::class,
            'fields' => ['name', 'content', 'title', 'description'],
            'slug_map' => ['slug' => 'name'],
        ],
        'slider' => [
            'class' => Slider::class,
            'fields' => ['name', 'note', 'content'],
            'slug_map' => [],
        ],
        'province' => [
            'class' => Province::class,
            'fields' => ['name'],
            'slug_map' => ['slug' => 'name'],
        ],
        'post' => [
            'class' => Post::class,
            'fields' => ['name', 'detail', 'content', 'address', 'unit', 'title', 'description'],
            'slug_map' => ['slug' => 'name'],
        ],
        'section' => [
            'class' => Section::class,
            'fields' => ['tab', 'heading', 'content'],
            'slug_map' => [],
        ],
    ];

    public function __construct()
    {
        $this->http = new Client([
            'timeout' => 15,
            'verify' => false,
        ]);
    }

    public function targetLocales(?array $locales = null): array
    {
        if ($locales !== null && count($locales) > 0) {
            return array_values(array_filter(
                array_map('trim', $locales),
                fn ($loc) => $loc !== '' && $loc !== 'vi'
            ));
        }

        return array_values(array_filter(
            array_keys(supported_locales()),
            fn ($loc) => $loc !== 'vi'
        ));
    }

    public function getConfig(string $modelKey): ?array
    {
        return self::MODEL_CONFIG[strtolower($modelKey)] ?? null;
    }

    /**
     * Find IDs of items that have Vietnamese content but are missing at least one target locale translation
     * (including missing Section translations for Posts).
     */
    public function getPendingIds(string $modelKey, ?string $postType = null, ?array $locales = null): array
    {
        $modelKey = strtolower($modelKey);
        $config = $this->getConfig($modelKey);
        if (!$config) {
            return [];
        }

        $targetLocales = $this->targetLocales($locales);
        $modelClass = $config['class'];
        $primaryField = $config['fields'][0] ?? null;

        $query = $modelClass::with('translations');
        if ($modelKey === 'post') {
            $query->with('Section.translations');
            if ($postType) {
                $query->where('sort_by', $postType);
            }
            $query->orderBy('updated_at', 'desc')->orderBy('id', 'desc');
        } else {
            $query->orderBy('id', 'desc');
        }

        $items = $query->get();
        $pendingIds = [];

        foreach ($items as $item) {
            if ($this->itemNeedsTranslation($item, $config['fields'], $primaryField, $targetLocales)) {
                $pendingIds[] = $item->id;
                continue;
            }

            if ($modelKey === 'post' && $item->relationLoaded('Section')) {
                $secConfig = self::MODEL_CONFIG['section'];
                foreach ($item->Section as $sec) {
                    if ($this->itemNeedsTranslation($sec, $secConfig['fields'], null, $targetLocales)) {
                        $pendingIds[] = $item->id;
                        break;
                    }
                }
            }
        }

        return $pendingIds;
    }

    protected function itemNeedsTranslation(Model $item, array $fields, ?string $primaryField, array $targetLocales): bool
    {
        $viTrans = $item->translate('vi');
        if (!$viTrans) {
            return false;
        }

        $hasViContent = false;
        foreach ($fields as $field) {
            if (!$this->isEmptyContent($viTrans->{$field} ?? null)) {
                $hasViContent = true;
                break;
            }
        }

        if (!$hasViContent) {
            return false;
        }

        foreach ($targetLocales as $locale) {
            $trans = $item->translate($locale);
            if (!$trans) {
                return true;
            }

            if ($primaryField && !$this->isEmptyContent($viTrans->{$primaryField} ?? null) && $this->isEmptyContent($trans->{$primaryField} ?? null)) {
                return true;
            }

            $hasAnyTranslated = false;
            foreach ($fields as $field) {
                if (!$this->isEmptyContent($trans->{$field} ?? null)) {
                    $hasAnyTranslated = true;
                    break;
                }
            }
            if (!$hasAnyTranslated) {
                return true;
            }
        }

        return false;
    }

    /**
     * Translate a single Eloquent model instance (and its Sections if it is a Post).
     */
    public function translateModelItem(Model $item, string $modelKey, ?array $locales = null, bool $force = false): bool
    {
        $modelKey = strtolower($modelKey);
        $config = $this->getConfig($modelKey);
        if (!$config) {
            return false;
        }

        $targetLocales = $this->targetLocales($locales);
        $changed = $this->applyItemTranslation($item, $config['fields'], $config['slug_map'], $targetLocales, $force);

        if ($modelKey === 'post') {
            $item->loadMissing('Section.translations');
            $secConfig = self::MODEL_CONFIG['section'];
            foreach ($item->Section as $section) {
                if ($this->applyItemTranslation($section, $secConfig['fields'], $secConfig['slug_map'], $targetLocales, $force)) {
                    $changed = true;
                }
            }
        }

        return $changed;
    }

    protected function applyItemTranslation(Model $item, array $fields, array $slugMap, array $locales, bool $force): bool
    {
        $viTrans = $item->translate('vi');
        if (!$viTrans) {
            return false;
        }

        $hasViContent = false;
        foreach ($fields as $field) {
            if (!$this->isEmptyContent($viTrans->{$field} ?? null)) {
                $hasViContent = true;
                break;
            }
        }
        if (!$hasViContent) {
            return false;
        }

        // Ensure 'en' runs before CJK locales so clean EN slugs can be reused
        $orderedLocales = $locales;
        if (in_array('en', $orderedLocales, true)) {
            $orderedLocales = array_values(array_unique(array_merge(['en'], $orderedLocales)));
        }

        $anySaved = false;

        foreach ($orderedLocales as $locale) {
            $existing = $item->translate($locale);
            $trans = $item->translateOrNew($locale);
            $localeChanged = !$existing;

            foreach ($fields as $field) {
                $src = $viTrans->{$field} ?? null;
                if ($this->isEmptyContent($src)) {
                    if (!$existing) {
                        $trans->{$field} = $src;
                    }
                    continue;
                }

                if (!$force && $existing && !$this->isEmptyContent($existing->{$field} ?? null)) {
                    continue;
                }

                $trans->{$field} = $this->translateHtmlOrText((string) $src, $locale);
                $localeChanged = true;
            }

            foreach ($slugMap as $slugCol => $sourceCol) {
                if (!$force && $existing && !empty($existing->{$slugCol})) {
                    continue;
                }

                $viSlug = $viTrans->{$slugCol} ?? Str::slug((string) ($viTrans->{$sourceCol} ?? ''), '-');
                if ($locale === 'en') {
                    $candidate = Str::slug((string) ($trans->{$sourceCol} ?? ''), '-');
                    $trans->{$slugCol} = $candidate !== '' ? $candidate : $viSlug;
                } else {
                    $enSlug = optional($item->translate('en'))->{$slugCol};
                    if (empty($enSlug) && !$this->isEmptyContent($viTrans->{$sourceCol} ?? null)) {
                        $enText = $this->translateHtmlOrText((string) $viTrans->{$sourceCol}, 'en');
                        $enSlug = Str::slug($enText, '-');
                    }
                    $trans->{$slugCol} = !empty($enSlug) ? $enSlug : $viSlug;
                }
                $localeChanged = true;
            }

            if ($localeChanged) {
                $item->save();
                $anySaved = true;
            }
        }

        return $anySaved;
    }

    /**
     * Translate an ad-hoc associative array of Vietnamese form fields into target locales.
     *
     * @param  array<string, string|null>  $viFields
     * @return array<string, array<string, string>>
     */
    public function translateFieldsPayload(array $viFields, ?array $locales = null, ?string $slugSourceField = null): array
    {
        $targetLocales = $this->targetLocales($locales);
        $orderedLocales = $targetLocales;
        if (in_array('en', $orderedLocales, true)) {
            $orderedLocales = array_values(array_unique(array_merge(['en'], $orderedLocales)));
        }

        $skipFields = ['slug', 'header', 'footer'];
        $translations = [];
        $enSlugCache = null;

        foreach ($orderedLocales as $locale) {
            $translations[$locale] = [];

            foreach ($viFields as $field => $value) {
                if (in_array($field, $skipFields, true)) {
                    continue;
                }

                $str = (string) ($value ?? '');
                if ($this->isEmptyContent($str)) {
                    $translations[$locale][$field] = '';
                    continue;
                }

                $translations[$locale][$field] = $this->translateHtmlOrText($str, $locale);
            }

            if ($slugSourceField && array_key_exists($slugSourceField, $viFields)) {
                $viSource = (string) ($viFields[$slugSourceField] ?? '');
                $viSlug = Str::slug($viSource, '-');

                if ($locale === 'en') {
                    $enCandidate = Str::slug((string) ($translations['en'][$slugSourceField] ?? ''), '-');
                    $enSlugCache = $enCandidate !== '' ? $enCandidate : $viSlug;
                    $translations[$locale]['slug'] = $enSlugCache;
                } else {
                    if ($enSlugCache === null && !$this->isEmptyContent($viSource)) {
                        $enSource = $this->translateHtmlOrText($viSource, 'en');
                        $enCandidate = Str::slug($enSource, '-');
                        $enSlugCache = $enCandidate !== '' ? $enCandidate : $viSlug;
                    }
                    $translations[$locale]['slug'] = $enSlugCache ?: $viSlug;
                }
            }
        }

        // Return in original targetLocales order
        $orderedResult = [];
        foreach ($targetLocales as $locale) {
            if (isset($translations[$locale])) {
                $orderedResult[$locale] = $translations[$locale];
            }
        }

        return $orderedResult;
    }

    public function isEmptyContent(mixed $value): bool
    {
        if ($value === null) {
            return true;
        }
        $str = (string) $value;
        // Preserve HTML blocks that contain media tags even without text
        if (preg_match('/<(img|iframe|video|table|embed)\b/i', $str)) {
            return false;
        }
        $decoded = html_entity_decode(strip_tags($str), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $cleaned = preg_replace('/[\s\x{00A0}]+/u', '', $decoded);

        return $cleaned === '';
    }

    public function translateHtmlOrText(string $input, string $locale): string
    {
        if (strpos($input, '<') === false) {
            return $this->translateChunkedText($input, $locale);
        }

        $parts = preg_split('/(<[^>]+>)/u', $input, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $input;
        }

        $inSkipTag = false;
        $out = '';

        foreach ($parts as $part) {
            if ($part === '') {
                continue;
            }

            if ($part[0] === '<' && substr($part, -1) === '>') {
                if (preg_match('/^<(script|style)\b/i', $part)) {
                    $inSkipTag = true;
                } elseif (preg_match('/^<\/(script|style)>/i', $part)) {
                    $inSkipTag = false;
                }
                $out .= $part;
                continue;
            }

            if ($inSkipTag) {
                $out .= $part;
                continue;
            }

            $decoded = html_entity_decode($part, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (trim($decoded) === '') {
                $out .= $part;
                continue;
            }

            $leading = preg_match('/^\s+/u', $decoded, $mL) ? $mL[0] : '';
            $trailing = preg_match('/\s+$/u', $decoded, $mR) ? $mR[0] : '';
            $translated = $this->translateChunkedText(trim($decoded), $locale);
            $out .= $leading . $translated . $trailing;
        }

        return $out;
    }

    public function translateChunkedText(string $text, string $locale): string
    {
        $text = trim($text);
        if ($text === '' || is_numeric($text)) {
            return $text;
        }

        $cacheKey = $locale . '|' . md5($text);
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        $chunks = $this->splitText($text, 500);
        $result = [];

        foreach ($chunks as $chunk) {
            $result[] = $this->callGoogleTranslate($chunk, $locale);
        }

        $final = implode(' ', $result);
        $this->cache[$cacheKey] = $final;

        return $final;
    }

    protected function splitText(string $text, int $maxLen): array
    {
        if (mb_strlen($text, 'UTF-8') <= $maxLen) {
            return [$text];
        }

        $sentences = preg_split('/(?<=[\.\!\?\n])\s+/u', $text) ?: [$text];
        $chunks = [];
        $current = '';

        foreach ($sentences as $s) {
            if (mb_strlen($current . ' ' . $s, 'UTF-8') > $maxLen && $current !== '') {
                $chunks[] = trim($current);
                $current = $s;
            } else {
                $current = $current === '' ? $s : ($current . ' ' . $s);
            }
        }
        if ($current !== '') {
            $chunks[] = trim($current);
        }

        return $chunks;
    }

    protected function callGoogleTranslate(string $text, string $locale): string
    {
        $tl = $this->googleLocaleMap[$locale] ?? $locale;

        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                usleep(90000); // 90ms gentle throttle
                $res = $this->http->get('https://clients5.google.com/translate_a/t', [
                    'query' => [
                        'client' => 'dict-chrome-ex',
                        'sl' => 'vi',
                        'tl' => $tl,
                        'q' => $text,
                    ],
                ]);

                $json = json_decode((string) $res->getBody(), true);
                if (is_array($json)) {
                    if (isset($json[0]) && is_string($json[0]) && $json[0] !== '') {
                        return $json[0];
                    }
                    if (isset($json[0][0]) && is_string($json[0][0]) && $json[0][0] !== '') {
                        return $json[0][0];
                    }
                }
            } catch (\Throwable $e) {
                if ($attempt === 3) {
                    return $text;
                }
                usleep(400000 * $attempt);
            }
        }

        return $text;
    }
}
