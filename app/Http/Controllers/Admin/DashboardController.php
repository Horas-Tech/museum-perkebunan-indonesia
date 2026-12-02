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

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $monthlyVisits = Visitor::where('visited_date', '>=', $today->copy()->startOfMonth()->toDateString())
            ->where('visited_date', '<', $today->copy()->addDay()->toDateString())
            ->selectRaw('visited_hour, COUNT(*) as monthly_count, SUM(CASE WHEN visited_date >= ? THEN 1 ELSE 0 END) as today_count', [$today->toDateString()])
            ->groupBy('visited_hour')
            ->toBase()
            ->get();
        $newsTotals = News::selectRaw('COUNT(*) as total, COALESCE(SUM(share_count), 0) as shares')->toBase()->first();
        $totalEmployees = OrgMember::query()
            ->selectRaw('COALESCE(SUM(CASE WHEN is_staff THEN staff_count ELSE 1 END), 0) as total')
            ->toBase()
            ->first()
            ->total;

        $data = [
            'monthlyVisitors' => $monthlyVisits->sum('monthly_count'),
            'todayVisitors' => $this->hourlySeries($monthlyVisits->pluck('today_count', 'visited_hour')->all()),
            'totalAccounts' => User::count(),
            'totalActivities' => Activity::where('status', 'active')->count(),
            'totalCollections' => Collection::count(),
            'totalNews' => (int) $newsTotals->total,
            'totalEmployees' => (int) $totalEmployees,
            'totalShares' => (int) $newsTotals->shares,
            'totalCarousels' => Carousel::where('is_active', true)->count(),
        ];

        return view('admin.dashboard', $data);
    }

    public function visitorsToday()
    {
        $today = today();
        $hourlyData = Visitor::where('visited_date', '>=', $today->toDateString())
            ->where('visited_date', '<', $today->copy()->addDay()->toDateString())
            ->selectRaw('visited_hour, COUNT(*) as count')
            ->groupBy('visited_hour')
            ->pluck('count', 'visited_hour')
            ->all();

        return response()->json($this->hourlySeries($hourlyData));
    }

    private function hourlySeries(array $hourlyData): array
    {
        $labels = [];
        $values = [];
        for ($h = 0; $h < 24; $h++) {
            $labels[] = sprintf('%02d:00', $h);
            $values[] = (int) ($hourlyData[$h] ?? 0);
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
