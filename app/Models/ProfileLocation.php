<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'operating_hours',
        'phone',
        'facilities',
        'map_embed',
    ];

    protected $casts = [
        'facilities' => 'array',
    ];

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

        if (!preg_match('#^https://(?:www\.)?google\.(?:com|[a-z.]+)/maps/embed\b#i', $value)
            && !preg_match('#^https://maps\.google\.(?:com|[a-z.]+)/maps\b#i', $value)) {
            return null;
        }

        return $value;
    }
}
