<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        if (!in_array($type, ['all', 'permanent', 'special'], true)) {
            $type = 'all';
        }
        $query = Activity::onCalendar(now()->toDateString());

        if ($type === 'permanent') {
            $query->where('type', 'permanent');
        } elseif ($type === 'special') {
            $query->where('type', 'special');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereContains('name', $search)
                  ->orWhereContains('description', $search);
            });
        }

        $activities = $query->paginate(12);

        return response()->view($request->ajax() ? 'partials.user.activity-list' : 'user.activity', compact('activities', 'type'))
            ->setVary('X-Requested-With', false);
    }
}
