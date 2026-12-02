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
        $homeActivities = Activity::onCalendar(now()->toDateString())->limit(3)->get();
        $homeCollections = Collection::with('category')
            ->orderByDesc('view_count')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();
        $homeNews = News::cardFields()->with([
            'tags',
            'images' => fn ($query) => $query->where('position', 1),
        ])->latest()->orderByDesc('id')->limit(3)->get();
        $totalCollections = Collection::count();

        return view('user.home', compact('homeActivities', 'homeCollections', 'homeNews', 'totalCollections'));
    }
}
