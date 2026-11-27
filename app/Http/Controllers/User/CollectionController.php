<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Models\CollectionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'newest');
        $query = Collection::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($sort === 'popular') {
            $query->orderBy('view_count', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $collections = $query->paginate(12);
        $categoryData = Cache::remember('public:collection-categories', now()->addHour(), fn () =>
            CollectionCategory::query()->select('id', 'name')->get()->map(fn (CollectionCategory $category) => $category->toArray())->all()
        );
        $categories = collect($categoryData)->map(fn (array $category) => (object) $category);

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.collection', compact('collections', 'categories', 'sort'));
    }

    public function show($id)
    {
        $collection = Collection::with('category')->findOrFail($id);

        // Increment view count (once per session)
        $sessionKey = 'viewed_collection_' . $collection->id;
        if (!session()->has($sessionKey)) {
            $collection->increment('view_count');
            session([$sessionKey => true]);
        }

        // Related collections (same category, exclude current)
        $related = $collection->category_id !== null
            ? Collection::with('category')
                ->where('category_id', $collection->category_id)
                ->where('id', '!=', $collection->id)
                ->limit(4)
                ->get()
            : collect();

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.collection-detail', compact('collection', 'related'));
    }
}
