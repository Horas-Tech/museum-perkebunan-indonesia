<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Map target_type (full class name) → display label for the UI.
     */
    private const OBJECT_MAP = [
        'App\Models\Collection'           => 'Koleksi',
        'App\Models\News'                 => 'Berita',
        'App\Models\Activity'             => 'Kegiatan',
        'App\Models\Carousel'             => 'Carousel',
        'App\Models\User'                 => 'Akun',
        'App\Models\OrgMember'            => 'Profile',
        'App\Models\ProfileHistory'       => 'Profile',
        'App\Models\ProfileHistoryImage'  => 'Profile',
        'App\Models\ProfileVisionMission' => 'Profile',
        'App\Models\ProfileLocation'      => 'Profile',
        'App\Models\ProfileAchievement'   => 'Profile',
        'App\Models\ProfilePartner'       => 'Profile',
    ];

    public function index(Request $request)
    {
        $query = AuditLog::with('user')->latest();

        // Filter by search text (searches description field)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('full_name', 'like', "%{$search}%")
                          ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by action (created, updated, deleted)
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by object type (Koleksi, Berita, Profile, etc.) → maps to target_type(s)
        if ($request->filled('object')) {
            $targetClasses = array_keys(self::OBJECT_MAP, $request->object, true);
            if (!empty($targetClasses)) {
                $query->whereIn('target_type', $targetClasses);
            }
        }

        // Filter by user role
        if ($request->filled('role')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('role', strtolower($request->role));
            });
        }

        // Filter by date
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $logs = $query->paginate(20)->withQueryString();

        // Attach display-friendly "object" label to each log for the template
        $logs->getCollection()->transform(function ($log) {
            $log->object = self::OBJECT_MAP[$log->target_type] ?? class_basename($log->target_type);
            return $log;
        });

        // Get distinct users for the User filter dropdown
        $users = User::select('id', 'full_name', 'role')->orderBy('full_name')->get();

        return view('admin.audit-log', compact('logs', 'users'));
    }
}
