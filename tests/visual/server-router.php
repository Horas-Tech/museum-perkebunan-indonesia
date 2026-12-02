<?php

declare(strict_types=1);

/**
 * Built-in PHP server router used strictly by Playwright visual regression.
 * - Serves existing static assets in public/ (including storage symlink files).
 * - Exposes /__visual_error/{code} strictly in testing harness so 403/404/419/500/502/503
 *   error Blade views can be visually verified without touching routes/web.php.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$publicDir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public';

// Serve static files directly (also resolve storage/* from storage/app/public if symlink missing)
if ($uri !== '/') {
    $filePath = $publicDir . str_replace('/', DIRECTORY_SEPARATOR, $uri);
    if (is_file($filePath)) {
        return false;
    }
    if (str_starts_with($uri, '/storage/')) {
        $storagePath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'public' . str_replace('/', DIRECTORY_SEPARATOR, substr($uri, 8));
        if (is_file($storagePath)) {
            $ext = strtolower(pathinfo($storagePath, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
                'gif' => 'image/gif',
                default => 'application/octet-stream',
            };
            header('Content-Type: ' . $mime);
            readfile($storagePath);
            exit;
        }
    }
}

// Freeze Carbon "today" to the baseline lock date on dashboard routes so date header & today visitors stay 100% deterministic across days,
// and use session-only cookies so browsers never reject cookies due to test-clock offset.
$root = dirname(__DIR__, 2);
$_ENV['SESSION_EXPIRE_ON_CLOSE'] = 'true';
putenv('SESSION_EXPIRE_ON_CLOSE=true');
if (in_array($uri, ['/admin', '/admin/api/visitors-today'], true)) {
    require_once $root . '/vendor/autoload.php';
    \Carbon\Carbon::setTestNow(\Carbon\Carbon::parse('2026-11-27 12:00:00'));
    \Illuminate\Support\Carbon::setTestNow(\Illuminate\Support\Carbon::parse('2026-11-27 12:00:00'));
}

// Render error Blade templates directly when requested by the visual harness
if (preg_match('#^/__visual_error/(403|404|419|500|502|503)$#', $uri, $m)) {
    require_once $root . '/vendor/autoload.php';
    $app = require $root . '/bootstrap/app.php';
    $kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);
    $request = \Illuminate\Http\Request::capture();
    $app->instance('request', $request);
    $kernel->bootstrap();
    http_response_code((int) $m[1]);
    echo view('errors.' . $m[1])->render();
    exit;
}

require $publicDir . DIRECTORY_SEPARATOR . 'index.php';
