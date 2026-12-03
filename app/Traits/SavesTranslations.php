<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait SavesTranslations
{
    /**
     * Sync 5-language translations from $request->input('translations', []).
     */
    protected function syncTranslations($model, Request $request, array $fields, ?string $slugSourceField = null): void
    {
        $translations = $request->input('translations', []);
        $locales = array_keys(supported_locales());

        usort($locales, function ($a, $b) {
            if ($a === 'vi') return -1;
            if ($b === 'vi') return 1;
            return 0;
        });

        $viSlug = null;

        foreach ($locales as $locale) {
            $locData = $translations[$locale] ?? [];
            $hasAny = false;

            foreach ($fields as $field) {
                $val = $locData[$field] ?? null;
                if ($val !== null && $val !== '') {
                    $hasAny = true;
                    break;
                }
            }

            if (!$hasAny && $locale !== 'vi') {
                continue;
            }

            $trans = $model->translateOrNew($locale);

            foreach ($fields as $field) {
                if (array_key_exists($field, $locData)) {
                    $trans->{$field} = $locData[$field];
                }
            }

            if ($slugSourceField) {
                if (empty($trans->slug) && !empty($trans->{$slugSourceField})) {
                    $generated = Str::slug($trans->{$slugSourceField}, '-');
                    $trans->slug = $generated !== '' ? $generated : ($viSlug ?: Str::random(8));
                }
                if ($locale === 'vi') {
                    $viSlug = $trans->slug;
                }
            }
        }
    }

    /**
     * Store an uploaded image into public/data/images (or custom folder) safely.
     */
    protected function uploadImage(UploadedFile $file, string $folder = 'data/images'): string
    {
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') ?: 'image';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = $base . '.' . $ext;
        $dest = public_path($folder);

        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        while (file_exists($dest . DIRECTORY_SEPARATOR . $filename)) {
            $filename = $base . '_' . rand(100, 999) . '.' . $ext;
        }

        $file->move($dest, $filename);
        return $filename;
    }
}
