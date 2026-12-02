<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Every GET filter in this application (search, category, tag, type, sort,
 * page, action, object, role, date) is a plain string. Scanners routinely send
 * `?search[]=x`, which would otherwise reach string operations in controllers
 * and Blade views and surface as HTTP 500. Array-valued query parameters are
 * dropped so the request behaves as if the filter was not supplied.
 */
class RejectArrayQueryInput
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            foreach ($request->query->all() as $key => $value) {
                if (is_array($value)) {
                    $request->query->remove($key);
                }
            }
        }

        return $next($request);
    }
}
