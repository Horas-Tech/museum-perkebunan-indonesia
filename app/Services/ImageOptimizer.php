<?php

namespace App\Services;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

final class ImageOptimizer
{
    /** @var array<string, bool> */
    private static array $webpExistsCache = [];

    private array $uploads = [];

    private array $retired = [];

    public static function transaction(Closure $write): void
    {
        $images = new self;

        try {
            DB::transaction(fn () => $write($images));
        } catch (Throwable $exception) {
            foreach ($images->uploads as $path) {
                self::delete($path);
            }

            throw $exception;
        }

        if ($images->retired !== []) {
            DB::afterCommit(function () use ($images) {
                foreach ($images->retired as [$model, $column, $path]) {
                    if (!$model->getConnection()->table($model->getTable())->where($column, $path)->exists()) {
                        self::delete($path);
                    }
                }
            });
        }
    }

    public static function update(Model $model, array $attributes, string $column, ?UploadedFile $file, string $directory, int $width, int $height): void
    {
        self::transaction(function (self $images) use ($model, $attributes, $column, $file, $directory, $width, $height) {
            $record = $model->newQuery()->lockForUpdate()->findOrFail($model->getKey());
            if ($file !== null) {
                $attributes[$column] = $images->upload($file, $directory, $width, $height);
                $images->retire($record, $column);
            }

            if (!$record->update($attributes)) {
                throw new RuntimeException('Perubahan gambar gagal disimpan.');
            }
        });
    }

    public function upload(UploadedFile $file, string $directory, int $width, int $height): string
    {
        $path = self::store($file, $directory, $width, $height);
        $this->uploads[] = $path;

        return $path;
    }

    public function retire(Model $model, string $column): void
    {
        if ($path = $model->getAttribute($column)) {
            $this->retired[] = [$model, $column, $path];
        }
    }

    /**
     * Store the original upload for universal fallback and create a smaller
     * WebP sibling for browsers that support it.
     */
    public static function store(UploadedFile $file, string $directory, int $maxWidth = 1920, int $maxHeight = 1440): string
    {
        $path = $file->store($directory, 'public');
        if ($path === false) {
            throw new RuntimeException('Gambar gagal ditulis ke penyimpanan.');
        }

        try {
            self::createWebpVariant($path, $maxWidth, $maxHeight);
        } catch (Throwable $exception) {
            self::delete($path);
            throw $exception;
        }

        return $path;
    }

    /**
     * Delete both the original image and its generated WebP sibling.
     */
    public static function delete(?string $path): void
    {
        if (!$path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $disk = Storage::disk('public');
        $disk->delete($path);

        $webp = self::webpPath($path);
        if ($webp !== $path) {
            $disk->delete($webp);
        }
        unset(self::$webpExistsCache[$webp]);
    }

    /**
     * Check whether a WebP variant exists for the given image path, memoized
     * in memory per request to avoid redundant filesystem stat calls.
     */
    public static function hasWebpVariant(?string $path): bool
    {
        if (!$path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return false;
        }

        $webp = self::webpPath($path);
        if (!array_key_exists($webp, self::$webpExistsCache)) {
            self::$webpExistsCache[$webp] = Storage::disk('public')->exists($webp);
        }

        return self::$webpExistsCache[$webp];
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

        if (!function_exists('imagecreatefromstring') || !function_exists('imagewebp')) {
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

        // Phone cameras store portrait photos sideways plus an EXIF Orientation
        // tag. Browsers honour the tag for the original JPEG, but GD ignores it,
        // so the WebP sibling must be rotated explicitly to match.
        $source = self::applyExifOrientation($source, $sourcePath, (int) $metadata[2]);
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);

        $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight, 1);
        $width = max(1, (int) round($sourceWidth * $ratio));
        $height = max(1, (int) round($sourceHeight * $ratio));
        $target = imagecreatetruecolor($width, $height);

        imagealphablending($target, false);
        imagesavealpha($target, true);
        $transparent = imagecolorallocatealpha($target, 0, 0, 0, 127);
        imagefill($target, 0, 0, $transparent);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        $variantPath = Storage::disk('public')->path(self::webpPath($path));
        imagewebp($target, $variantPath, 82);
    }

    /**
     * @param  \GdImage  $image
     * @return \GdImage
     */
    private static function applyExifOrientation($image, string $path, int $imageType)
    {
        if ($imageType !== IMAGETYPE_JPEG || !function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $angle = match ((int) ($exif['Orientation'] ?? 1)) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        return $rotated ?: $image;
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
