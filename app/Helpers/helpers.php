<?php

if (!function_exists('current_locale')) {
    function current_locale(): string
    {
        return app()->getLocale() ?: 'vi';
    }
}

if (!function_exists('supported_locales')) {
    function supported_locales(): array
    {
        return config('app.supported_locales', [
            'vi' => ['name' => 'Tiếng Việt', 'native' => 'Tiếng Việt', 'short' => 'VI', 'hreflang' => 'vi'],
            'en' => ['name' => 'English', 'native' => 'English', 'short' => 'EN', 'hreflang' => 'en'],
            'zh' => ['name' => 'Chinese', 'native' => '中文', 'short' => 'ZH', 'hreflang' => 'zh'],
            'ko' => ['name' => 'Korean', 'native' => '한국어', 'short' => 'KO', 'hreflang' => 'ko'],
            'ja' => ['name' => 'Japanese', 'native' => '日本語', 'short' => 'JA', 'hreflang' => 'ja'],
        ]);
    }
}

if (!function_exists('locale_url')) {
    function locale_url(string $path = '', ?string $locale = null): string
    {
        $locale = $locale ?: current_locale();
        $trimmed = ltrim($path, '/');

        if ($locale === 'vi') {
            return url($trimmed === '' ? '/' : '/' . $trimmed);
        }

        return url($trimmed === '' ? '/' . $locale : '/' . $locale . '/' . $trimmed);
    }
}

if (!function_exists('switch_locale_url')) {
    function switch_locale_url(string $targetLocale, $post = null, $data = null): string
    {
        $query = request()->getQueryString();
        $suffix = $query ? ('?' . $query) : '';

        if ($post && method_exists($post, 'translate')) {
            $postSlug = $post->translate($targetLocale, true)->slug ?? $post->slug;
            $cat = $post->Category ?? null;
            $catSlug = ($cat && method_exists($cat, 'translate'))
                ? ($cat->translate($targetLocale, true)->slug ?? $cat->slug)
                : ($cat->slug ?? '');
            if ($catSlug && $postSlug) {
                return locale_url($catSlug . '/' . $postSlug, $targetLocale) . $suffix;
            }
        }

        if ($data && method_exists($data, 'translate')) {
            $slug = $data->translate($targetLocale, true)->slug ?? $data->slug;
            if ($data instanceof \App\Models\Province) {
                return locale_url('location/' . $slug, $targetLocale) . $suffix;
            }
            if ($slug) {
                return locale_url($slug, $targetLocale) . $suffix;
            }
        }

        $segments = request()->segments();
        $supported = array_keys(supported_locales());
        if (!empty($segments) && in_array($segments[0], $supported, true)) {
            array_shift($segments);
        }

        return locale_url(implode('/', $segments), $targetLocale) . $suffix;
    }
}
