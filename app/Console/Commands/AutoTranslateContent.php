<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Post;
use App\Models\Province;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Slider;

class AutoTranslateContent extends Command
{
    protected $signature = 'translations:auto
                            {--locales=en,zh,ko,ja : Comma-separated target locales}
                            {--model=all : Specific model (setting,menu,category,slider,province,post,section,all)}
                            {--force : Overwrite existing translations}';

    protected $description = 'Auto-translate Vietnamese content in idcvn to en, zh, ko, ja while preserving HTML tags';

    protected Client $http;
    protected array $cache = [];

    protected array $googleLocaleMap = [
        'en' => 'en',
        'zh' => 'zh-CN',
        'ko' => 'ko',
        'ja' => 'ja',
    ];

    public function handle(): int
    {
        $this->http = new Client([
            'timeout' => 15,
            'verify' => false,
        ]);

        $locales = array_filter(array_map('trim', explode(',', $this->option('locales'))));
        $targetModel = strtolower($this->option('model'));
        $force = (bool) $this->option('force');

        $tasks = [
            'setting'  => fn () => $this->translateModel(Setting::class, ['name', 'address', 'title', 'description'], [], $locales, $force),
            'menu'     => fn () => $this->translateModel(Menu::class, ['name'], ['slug' => 'name'], $locales, $force),
            'category' => fn () => $this->translateModel(Category::class, ['name', 'content', 'title', 'description'], ['slug' => 'name'], $locales, $force),
            'slider'   => fn () => $this->translateModel(Slider::class, ['name', 'note', 'content'], [], $locales, $force),
            'province' => fn () => $this->translateModel(Province::class, ['name'], ['slug' => 'name'], $locales, $force),
            'post'     => fn () => $this->translateModel(Post::class, ['name', 'detail', 'content', 'address', 'unit', 'title', 'description'], ['slug' => 'name'], $locales, $force),
            'section'  => fn () => $this->translateModel(Section::class, ['tab', 'heading', 'content'], [], $locales, $force),
        ];

        foreach ($tasks as $key => $runner) {
            if ($targetModel === 'all' || $targetModel === $key) {
                $this->info("=== Translating: {$key} ===");
                $runner();
            }
        }

        $this->info('Auto-translation completed!');
        return 0;
    }

    protected function translateModel(string $modelClass, array $fields, array $slugMap, array $locales, bool $force): void
    {
        $items = $modelClass::with('translations')->get();
        $bar = $this->output->createProgressBar($items->count());
        $bar->start();

        foreach ($items as $item) {
            $viTrans = $item->translate('vi');
            if (!$viTrans) {
                $bar->advance();
                continue;
            }

            // Ensure en runs before zh/ko/ja if present so CJK slugs can reuse clean EN slug
            $orderedLocales = $locales;
            if (in_array('en', $orderedLocales, true)) {
                $orderedLocales = array_values(array_unique(array_merge(['en'], $orderedLocales)));
            }

            foreach ($orderedLocales as $locale) {
                $existing = $item->translate($locale);
                $primaryField = $fields[0] ?? null;

                if (!$force && $existing && $primaryField && !empty($existing->{$primaryField})) {
                    continue;
                }

                $trans = $item->translateOrNew($locale);

                foreach ($fields as $field) {
                    $src = $viTrans->{$field} ?? null;
                    if ($src === null || trim(strip_tags((string) $src)) === '') {
                        $trans->{$field} = $src;
                        continue;
                    }
                    $trans->{$field} = $this->translateHtmlOrText((string) $src, $locale);
                }

                foreach ($slugMap as $slugCol => $sourceCol) {
                    $viSlug = $viTrans->{$slugCol} ?? '';
                    if ($locale === 'en') {
                        $candidate = Str::slug((string) ($trans->{$sourceCol} ?? ''), '-');
                        $trans->{$slugCol} = $candidate !== '' ? $candidate : $viSlug;
                    } else {
                        $enSlug = optional($item->translate('en'))->{$slugCol};
                        $trans->{$slugCol} = !empty($enSlug) ? $enSlug : $viSlug;
                    }
                }

                $item->save();
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
    }

    protected function translateHtmlOrText(string $input, string $locale): string
    {
        // Fast path: plain text without HTML tags
        if (strpos($input, '<') === false) {
            return $this->translateChunkedText($input, $locale);
        }

        // Split by HTML tags so tags, attributes, image URLs are never altered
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

    protected function translateChunkedText(string $text, string $locale): string
    {
        $text = trim($text);
        if ($text === '' || is_numeric($text)) {
            return $text;
        }

        $cacheKey = $locale . '|' . md5($text);
        if (isset($this->cache[$cacheKey])) {
            return $this->cache[$cacheKey];
        }

        // Split into <= 500 char chunks to stay well within GET URL length limits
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
                usleep(120000); // 120ms gentle throttle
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
                    $this->warn("Translate failed [{$locale}]: " . substr($e->getMessage(), 0, 80));
                    return $text;
                }
                usleep(500000 * $attempt);
            }
        }

        return $text;
    }
}
