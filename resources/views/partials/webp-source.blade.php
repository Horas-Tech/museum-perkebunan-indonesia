{{--
    WebP <source> for an uploaded image stored on the public disk. Place it
    inside <picture> before the fallback <img>. Renders nothing when the
    optimised variant does not exist (e.g. GD without WebP, legacy media).
    Spaces are encoded because srcset treats whitespace as a separator.
--}}
@if(\App\Services\ImageOptimizer::hasWebpVariant($path ?? null))
    <source srcset="{{ str_replace(' ', '%20', asset('storage/' . \App\Services\ImageOptimizer::webpPath($path))) }}" type="image/webp">
@endif
