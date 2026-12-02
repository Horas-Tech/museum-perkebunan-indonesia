<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::cardFields()->with([
            'tags',
            'images' => fn ($q) => $q->where('position', 1),
        ]);

        if ($request->filled('search')) {
            $query->whereContains('title', $request->search);
        }
        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        $news = $query->latest()->orderByDesc('id')->paginate(12);
        $newsTags = collect(Cache::remember(Tag::PUBLIC_FILTER_CACHE_KEY, now()->addHour(), fn () =>
            Tag::query()->whereHas('news')->orderBy('name')->get(['name', 'slug'])->toArray()
        ))->map(fn (array $tag) => (object) $tag);

        return response()->view($request->ajax() ? 'partials.user.news-list' : 'user.news', compact('news', 'newsTags'))
            ->setVary('X-Requested-With', false);
    }

    public function show($slug)
    {
        $news = News::with(['images', 'tags', 'subsections' => function ($q) {
            $q->orderBy('sort_order');
        }])->where('slug', $slug)->firstOrFail();

        // Increment view count
        $sessionKey = 'viewed_news_' . $news->id;
        if (!session()->has($sessionKey)) {
            News::withoutTimestamps(fn () => $news->increment('view_count'));
            session([$sessionKey => true]);
        }

        // Related news (same tags)
        $tagIds = $news->tags->pluck('id');
        $related = $tagIds->isNotEmpty()
            ? News::cardFields()->with([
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
