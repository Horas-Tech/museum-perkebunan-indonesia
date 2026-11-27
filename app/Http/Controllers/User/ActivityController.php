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
        $query = Activity::where('status', 'active');

        if ($type === 'permanent') {
            $query->where('type', 'permanent');
        } elseif ($type === 'special') {
            $query->where('type', 'special');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $activities = $query->latest()->paginate(12);

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.activity', compact('activities', 'type'));
    }
}
