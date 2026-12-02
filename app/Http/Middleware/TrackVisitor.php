<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Crawlers, uptime monitors, and scripted clients never keep cookies, so
     * every one of their requests would otherwise count as a new visitor.
     */
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|monitor|uptime|pingdom|lighthouse|headless|preview|scan|curl|wget|python|java\/|go-http|okhttp|axios|node-fetch|php\/|guzzle|httpclient|facebookexternalhit|whatsapp|telegram|discord|slack/i';

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response->getStatusCode() >= 400 || !$request->isMethod('GET') || $this->isBot($request)) {
            return $response;
        }

        $sessionId = $request->cookie('musperin_visitor_id');
        $isNew = false;

        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            $isNew = true;
        }

        $today = Carbon::today();
        $currentHour = Carbon::now()->hour;

        $visitKey = 'visitor_logged_' . $today->toDateString();
        if (!$request->session()->has($visitKey)) {
            // The session is already opened by Laravel. Remembering the daily
            // visit there avoids an extra database existence query on each
            // page navigation while retaining one unique visit per day.
            try {
                Visitor::whereDate('visited_date', $today)
                    ->firstOrCreate(
                        ['session_id' => $sessionId],
                        ['visited_date' => $today, 'visited_hour' => $currentHour],
                    );
            } catch (UniqueConstraintViolationException) {
                // Concurrent first request from the same visitor already inserted today's row.
            }
            $request->session()->put($visitKey, true);
        }

        if ($isNew) {
            $expiry = max(1, (int) Carbon::now()->diffInMinutes(Carbon::now()->endOfMonth()));
            $response->cookie('musperin_visitor_id', $sessionId, $expiry);
        }

        return $response;
    }

    private function isBot(Request $request): bool
    {
        $userAgent = trim((string) $request->userAgent());

        return $userAgent === '' || preg_match(self::BOT_PATTERN, $userAgent) === 1;
    }
}
