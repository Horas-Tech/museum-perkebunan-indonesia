<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    public function increment($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();
        $news->increment('share_count');

        return response()->json([
            'success' => true,
            'new_count' => $news->fresh()->share_count,
        ]);
    }
}
