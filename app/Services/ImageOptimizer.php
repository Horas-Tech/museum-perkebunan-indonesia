<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

final class ImageOptimizer
{
    /**
     * Store the original upload for universal fallback and create a smaller
     * WebP sibling for browsers that support it.
     */
    public static function store(UploadedFile $file, string $directory, int $maxWidth = 1920, int $maxHeight = 1440): string
    {
        $path = $file->store($directory, 'public');
        self::createWebpVariant($path, $maxWidth, $maxHeight);

        return $path;
    }

    public static function webpPath(string $path): string
    {
        if (str_ends_with(strtolower($path), '.webp')) {
            return $path;
        }

        $directory = pathinfo($path, PATHINFO_DIRNAME);
        $filename = pathinfo($path, PATHINFO_FILENAME) . '.webp';

        return $directory === '.' ? $filename : $directory . '/' . $filename;
    }

    public static function createWebpVariant(string $path, int $maxWidth = 1920, int $maxHeight = 1440): void
    {
        if (str_ends_with(strtolower($path), '.webp')) {
            return;
        }

        $sourcePath = Storage::disk('public')->path($path);
        $metadata = @getimagesize($sourcePath);
        if (!$metadata || $metadata[0] < 1 || $metadata[1] < 1) {
            return;
        }

        // GD needs several uncompressed image buffers. Avoid exhausting the
        // web worker for an unexpectedly large upload; the original remains a
        // valid fallback and deployment tooling can process legacy media with
        // a larger one-off memory limit.
        $estimatedBytes = ($metadata[0] * $metadata[1] * 6) + ($maxWidth * $maxHeight * 6);
        if (self::wouldExceedMemoryLimit($estimatedBytes)) {
            return;
        }

        $source = @imagecreatefromstring((string) file_get_contents($sourcePath));
        if (!$source) {
            return;
        }

        $ratio = min($maxWidth / $metadata[0], $maxHeight / $metadata[1], 1);
        $width = max(1, (int) round($metadata[0] * $ratio));
        $height = max(1, (int) round($metadata[1] * $ratio));
        $target = imagecreatetruecolor($width, $height);

        imagealphablending($target, false);
        imagesavealpha($target, true);
        $transparent = imagecolorallocatealpha($target, 0, 0, 0, 127);
        imagefill($target, 0, 0, $transparent);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, $metadata[0], $metadata[1]);

        $variantPath = Storage::disk('public')->path(self::webpPath($path));
        imagewebp($target, $variantPath, 82);
    }

    private static function wouldExceedMemoryLimit(int $additionalBytes): bool
    {
        $limit = ini_get('memory_limit');
        if ($limit === false || $limit === '-1') {
            return false;
        }

        $unit = strtolower(substr($limit, -1));
        $value = (int) $limit;
        $multiplier = match ($unit) {
            'g' => 1024 ** 3,
            'm' => 1024 ** 2,
            'k' => 1024,
            default => 1,
        };

        return memory_get_usage(true) + $additionalBytes > $value * $multiplier;
    }
}
