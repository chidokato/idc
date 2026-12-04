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
     * Store an uploaded image into public/data/images (or custom folder) safely,
     * resizing and compressing raster images so the saved file is at most 1MB.
     */
    protected function uploadImage(UploadedFile $file, string $folder = 'data/images'): string
    {
        $maxBytes = 1024 * 1024; // 1MB
        $maxDimension = 1920;

        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') ?: 'image';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $dest = public_path($folder);

        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $sourcePath = $file->getRealPath();
        $imageInfo = ($sourcePath && extension_loaded('gd') && !in_array($ext, ['svg', 'ico'], true))
            ? @getimagesize($sourcePath)
            : false;

        if (!$imageInfo) {
            $filename = $this->uniqueImageFilename($dest, $base, $ext);
            $file->move($dest, $filename);
            return $filename;
        }

        [$width, $height, $imageType] = $imageInfo;
        $fileSize = @filesize($sourcePath) ?: 0;

        if ($fileSize > 0 && $fileSize <= $maxBytes && $width <= $maxDimension && $height <= $maxDimension) {
            $filename = $this->uniqueImageFilename($dest, $base, $ext);
            $file->move($dest, $filename);
            return $filename;
        }

        $image = $this->loadGdImage($sourcePath, $imageType);
        if (!$image) {
            $filename = $this->uniqueImageFilename($dest, $base, $ext);
            $file->move($dest, $filename);
            return $filename;
        }

        $image = $this->fixExifOrientation($image, $sourcePath, $imageType);

        try {
            return $this->saveOptimizedImage($image, $dest, $base, $ext, $maxDimension, $maxBytes);
        } finally {
            imagedestroy($image);
        }
    }

    private function uniqueImageFilename(string $dest, string $base, string $ext): string
    {
        $filename = $base . '.' . $ext;
        while (file_exists($dest . DIRECTORY_SEPARATOR . $filename)) {
            $filename = $base . '_' . rand(100, 999) . '.' . $ext;
        }
        return $filename;
    }

    private function loadGdImage(string $path, int $imageType)
    {
        return match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            IMAGETYPE_GIF => @imagecreatefromgif($path),
            IMAGETYPE_BMP => function_exists('imagecreatefrombmp') ? @imagecreatefrombmp($path) : false,
            default => false,
        };
    }

    private function fixExifOrientation($image, string $path, int $imageType)
    {
        if ($imageType !== IMAGETYPE_JPEG || !function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = $exif['Orientation'] ?? null;

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated) {
            imagedestroy($image);
            return $rotated;
        }

        return $image;
    }

    private function resizeGdImage($source, int $maxDimension)
    {
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width <= $maxDimension && $height <= $maxDimension) {
            return $source;
        }

        $ratio = min($maxDimension / $width, $maxDimension / $height);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $newWidth, $newHeight, $transparent);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $canvas;
    }

    private function encodeGdImage($image, string $format, int $quality): ?string
    {
        ob_start();
        $ok = false;

        if ($format === 'png') {
            imagesavealpha($image, true);
            $ok = imagepng($image, null, 9);
        } elseif ($format === 'webp' && function_exists('imagewebp')) {
            imagesavealpha($image, true);
            $ok = imagewebp($image, null, $quality);
        } else {
            // Flatten alpha onto white background for JPEG
            $w = imagesx($image);
            $h = imagesy($image);
            $bg = imagecreatetruecolor($w, $h);
            $white = imagecolorallocate($bg, 255, 255, 255);
            imagefilledrectangle($bg, 0, 0, $w, $h, $white);
            imagecopy($bg, $image, 0, 0, 0, 0, $w, $h);
            $ok = imagejpeg($bg, null, $quality);
            imagedestroy($bg);
        }

        $data = ob_get_clean();
        return ($ok && $data !== false) ? $data : null;
    }

    private function saveOptimizedImage($source, string $dest, string $base, string $ext, int $maxDimension, int $maxBytes): string
    {
        $working = $this->resizeGdImage($source, $maxDimension);
        $createdWorking = ($working !== $source);

        try {
            // Keep PNG if compressing at max level already fits within 1MB
            if ($ext === 'png') {
                $pngData = $this->encodeGdImage($working, 'png', 9);
                if ($pngData !== null && strlen($pngData) <= $maxBytes) {
                    $filename = $this->uniqueImageFilename($dest, $base, 'png');
                    file_put_contents($dest . DIRECTORY_SEPARATOR . $filename, $pngData);
                    return $filename;
                }
            }

            $targetFormat = match ($ext) {
                'jpg', 'jpeg' => 'jpg',
                'webp' => function_exists('imagewebp') ? 'webp' : 'jpg',
                default => function_exists('imagewebp') ? 'webp' : 'jpg',
            };

            $currentMax = $maxDimension;
            $bestData = null;

            for ($step = 0; $step < 4; $step++) {
                foreach ([85, 75, 65, 55, 45, 35] as $quality) {
                    $data = $this->encodeGdImage($working, $targetFormat, $quality);
                    if ($data === null) {
                        continue;
                    }
                    $bestData = $data;
                    if (strlen($data) <= $maxBytes) {
                        $filename = $this->uniqueImageFilename($dest, $base, $targetFormat);
                        file_put_contents($dest . DIRECTORY_SEPARATOR . $filename, $data);
                        return $filename;
                    }
                }

                $currentMax = max(480, (int) round($currentMax * 0.75));
                $resized = $this->resizeGdImage($working, $currentMax);
                if ($resized !== $working) {
                    if ($createdWorking) {
                        imagedestroy($working);
                    }
                    $working = $resized;
                    $createdWorking = true;
                }
            }

            $filename = $this->uniqueImageFilename($dest, $base, $targetFormat);
            file_put_contents($dest . DIRECTORY_SEPARATOR . $filename, $bestData ?? '');
            return $filename;
        } finally {
            if ($createdWorking) {
                imagedestroy($working);
            }
        }
    }
}
