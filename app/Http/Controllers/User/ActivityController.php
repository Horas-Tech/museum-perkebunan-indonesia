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
        $query = Activity::where('status', 'active');

        if ($type === 'permanent') {
            $query->where('type', 'permanent');
        } elseif ($type === 'special') {
            $query->where('type', 'special');
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $activities = $query->latest()->paginate(12);

        // $carousels shared via View Composer in AppServiceProvider
        return view('user.activity', compact('activities', 'type'));
    }
}
