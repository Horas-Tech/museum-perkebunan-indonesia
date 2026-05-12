<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Collection;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch latest 3 items from each type using PHP instead of MySQL-specific UNION
        // Note: $carousels is shared via View Composer in AppServiceProvider
        $collections = Collection::select('id', 'name as title', 'description', 'image', 'created_at')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn ($item) => (object) [
                'title' => $item->title,
                'description' => \Illuminate\Support\Str::limit($item->description, 200),
                'image' => $item->image,
                'created_at' => $item->created_at,
                'type' => 'koleksi',
                'id' => $item->id,
            ]);

        $activities = Activity::select('id', 'name as title', 'description', 'image', 'created_at')
            ->where('status', 'active')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn ($item) => (object) [
                'title' => $item->title,
                'description' => \Illuminate\Support\Str::limit($item->description, 200),
                'image' => $item->image,
                'created_at' => $item->created_at,
                'type' => 'kegiatan',
                'id' => $item->id,
            ]);

        $newsItems = News::with(['images' => fn ($q) => $q->where('position', 1)])
            ->select('id', 'title', 'content', 'created_at')
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn ($item) => (object) [
                'title' => $item->title,
                'description' => \Illuminate\Support\Str::limit($item->content, 200),
                'image' => $item->images->first()?->image,
                'created_at' => $item->created_at,
                'type' => 'berita',
                'id' => $item->id,
            ]);

        // Merge, sort by date, take latest 3
        $latestItems = $collections->concat($activities)->concat($newsItems)
            ->sortByDesc('created_at')
            ->take(3)
            ->values();

        return view('user.home', compact('latestItems'));
    }
}
