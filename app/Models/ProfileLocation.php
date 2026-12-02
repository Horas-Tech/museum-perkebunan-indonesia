<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProfileLocation extends Model
{
    public const BUILDING_PHOTOS = [
        'musperin-1' => 'images/profile/bangunan.jpg',
        'musperin-2' => 'images/profile/musperin 2.jpg',
    ];

    protected $fillable = [
        'name',
        'address',
        'operating_hours',
        'phone',
        'facilities',
        'map_embed',
        'building_photo',
    ];

    protected $casts = [
        'facilities' => 'array',
    ];

    /**
     * Resolve the building photo asset path from an explicit building_photo key,
     * falling back to the location's slugged name for pre-existing records.
     */
    public static function resolveBuildingPhoto(?string $photoKey, ?string $name = null): ?string
    {
        $key = $photoKey ?: Str::slug((string) $name);

        return self::BUILDING_PHOTOS[$key] ?? null;
    }

    public function buildingPhotoPath(): ?string
    {
        return self::resolveBuildingPhoto($this->building_photo, $this->name);
    }

    /**
     * Extract and validate a safe Google Maps embed URL from either a raw URL
     * or an <iframe> HTML snippet, preventing Stored XSS via map_embed.
     */
    public static function extractMapEmbedUrl(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $value = trim($raw);
        if ($value === '') {
            return null;
        }

        if (preg_match('/<iframe\b[^>]*\bsrc=["\']([^"\']+)["\']/i', $value, $matches)) {
            $value = html_entity_decode(trim($matches[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            return null;
        }

        $url = parse_url($value);
        $path = $url['path'] ?? '';
        if (strtolower($url['scheme'] ?? '') !== 'https'
            || !in_array(strtolower($url['host'] ?? ''), ['www.google.com', 'maps.google.com'], true)
            || isset($url['user']) || isset($url['pass'])
            || (isset($url['port']) && $url['port'] !== 443)
            || ($path !== '/maps/embed' && !str_starts_with($path, '/maps/embed/'))) {
            return null;
        }

        return $value;
    }
}
