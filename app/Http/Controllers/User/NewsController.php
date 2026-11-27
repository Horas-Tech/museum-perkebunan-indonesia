<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with([
            'tags',
            'images' => fn ($q) => $q->where('position', 1),
        ]);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        $news = $query->latest()->paginate(12);

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.news', compact('news'));
    }

    public function show($slug)
    {
        $news = News::with(['images', 'tags', 'subsections' => function ($q) {
            $q->orderBy('sort_order');
        }])->where('slug', $slug)->firstOrFail();

        // Increment view count
        $sessionKey = 'viewed_news_' . $news->id;
        if (!session()->has($sessionKey)) {
            $news->increment('view_count');
            session([$sessionKey => true]);
        }

        // Related news (same tags)
        $tagIds = $news->tags->pluck('id');
        $related = $tagIds->isNotEmpty()
            ? News::with([
                'tags',
                'images' => fn ($q) => $q->where('position', 1),
            ])
                ->where('id', '!=', $news->id)
                ->whereHas('tags', function ($q) use ($tagIds) {
                    $q->whereIn('tags.id', $tagIds);
                })
                ->limit(3)
                ->get()
            : collect();

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.news-detail', compact('news', 'related'));
    }
}
