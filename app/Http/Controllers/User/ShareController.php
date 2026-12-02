<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function increment(Request $request, string $slug)
    {
        $news = News::where('slug', $slug)->toBase();
        $sessionKey = 'shared_news.' . $slug;

        if (!$request->session()->has($sessionKey)) {
            abort_unless($news->increment('share_count'), 404);
            $request->session()->put($sessionKey, true);
        }

        if ($request->header('Prefer') === 'return=minimal') {
            return response()->noContent()->header('Preference-Applied', 'return=minimal');
        }

        $count = $news->value('share_count');
        abort_if($count === null, 404);

        return response()->json([
            'success' => true,
            'new_count' => (int) $count,
        ]);
    }
}
