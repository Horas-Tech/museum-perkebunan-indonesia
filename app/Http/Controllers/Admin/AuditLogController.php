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
        'App\Models\Collection' => 'Koleksi',
        'App\Models\News'       => 'Berita',
        'App\Models\Activity'   => 'Kegiatan',
        'App\Models\Profile'    => 'Profile',
        'App\Models\Carousel'   => 'Carousel',
        'App\Models\User'       => 'Akun',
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

        // Filter by object type (Koleksi, Berita, etc.) → maps to target_type
        if ($request->filled('object')) {
            $targetClass = array_search($request->object, self::OBJECT_MAP);
            if ($targetClass !== false) {
                $query->where('target_type', $targetClass);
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
