<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $sessionId = $request->cookie('musperin_visitor_id');
        $isNew = false;

        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
            $isNew = true;
        }

        $today = Carbon::today();
        $currentHour = Carbon::now()->hour;

        $exists = Visitor::where('session_id', $sessionId)
            ->where('visited_date', $today->toDateString())
            ->exists();

        if (!$exists) {
            Visitor::create([
                'session_id' => $sessionId,
                'ip_address' => $request->ip(),
                'visited_date' => $today->toDateString(),
                'visited_hour' => $currentHour,
            ]);
        }

        if ($isNew) {
            $expiry = Carbon::now()->endOfMonth()->diffInMinutes(Carbon::now());
            $response->cookie('musperin_visitor_id', $sessionId, $expiry);
        }

        return $response;
    }
}
