<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Collection;
use App\Models\News;
use App\Models\User;
use App\Models\Visitor;
use App\Models\Carousel;
use App\Models\OrgMember;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        $data = [
            'monthlyVisitors' => Visitor::whereBetween('visited_date', [$startOfMonth->toDateString(), $today->endOfDay()])->count(),
            'totalAccounts' => User::count(),
            'totalActivities' => Activity::where('status', 'active')->count(),
            'totalCollections' => Collection::count(),
            'totalNews' => News::count(),
            'totalEmployees' => OrgMember::where('is_staff', false)->count() + (int) OrgMember::where('is_staff', true)->sum('staff_count'),
            'totalShares' => News::sum('share_count'),
            'totalCarousels' => Carousel::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', $data);
    }

    public function visitorsToday()
    {
        $today = Carbon::today();

        $hourlyData = Visitor::whereBetween('visited_date', [$today->toDateString(), $today->endOfDay()])
            ->selectRaw('visited_hour, COUNT(*) as count')
            ->groupBy('visited_hour')
            ->orderBy('visited_hour')
            ->pluck('count', 'visited_hour')
            ->toArray();

        $labels = [];
        $values = [];
        for ($h = 0; $h < 24; $h++) {
            $labels[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
            $values[] = $hourlyData[$h] ?? 0;
        }

        return response()->json([
            'labels' => $labels,
            'values' => $values,
        ]);
    }
}
