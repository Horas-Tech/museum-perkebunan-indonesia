<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Collection;
use App\Models\News;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        // The home feed is shared by many visitors and only changes when an
        // administrator updates content. Model events clear this cache.
        $latestItemData = Cache::remember('public:home:latest', now()->addMinutes(15), function () {
            $collections = Collection::select('id', 'name as title', 'description', 'image', 'created_at')
                ->latest()->limit(3)->get()->map(fn ($item) => [
                    'title' => $item->title, 'description' => \Illuminate\Support\Str::limit($item->description, 200),
                    'image' => $item->image, 'created_at' => $item->created_at->toIso8601String(), 'type' => 'koleksi', 'id' => $item->id,
                ]);
            $activities = Activity::select('id', 'name as title', 'description', 'image', 'created_at')
                ->where('status', 'active')->latest()->limit(3)->get()->map(fn ($item) => [
                    'title' => $item->title, 'description' => \Illuminate\Support\Str::limit($item->description, 200),
                    'image' => $item->image, 'created_at' => $item->created_at->toIso8601String(), 'type' => 'kegiatan', 'id' => $item->id,
                ]);
            $newsItems = News::with(['images' => fn ($query) => $query->where('position', 1)])
                ->select('id', 'title', 'slug', 'content', 'created_at')->latest()->limit(3)->get()->map(fn ($item) => [
                    'title' => $item->title, 'description' => \Illuminate\Support\Str::limit($item->content, 200),
                    'image' => $item->images->first()?->image, 'created_at' => $item->created_at->toIso8601String(),
                    'type' => 'berita', 'id' => $item->id, 'slug' => $item->slug,
                ]);

            return $collections->concat($activities)->concat($newsItems)->sortByDesc('created_at')->take(3)->values()->all();
        });
        $latestItems = collect($latestItemData)->map(function (array $item) {
            $item['created_at'] = Carbon::parse($item['created_at']);

            return (object) $item;
        });

        return view('user.home', compact('latestItems'));
    }
}
