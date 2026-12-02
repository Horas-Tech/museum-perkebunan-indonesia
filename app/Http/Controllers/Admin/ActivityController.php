<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreActivityRequest;
use App\Http\Requests\Admin\UpdateActivityRequest;
use App\Models\Activity;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::latest();

        if ($request->filled('search')) {
            $query->whereContains('name', $request->search);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $activities = $query->paginate(10, [
            'id', 'name', 'type', 'start_date', 'end_date', 'time', 'price', 'image', 'status',
        ])->withQueryString();
        return view('admin.activities', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities-form');
    }

    public function store(StoreActivityRequest $request)
    {
        $validated = $this->prepareActivityData($request->validated());

        $validated['image'] = ImageOptimizer::store($request->file('image'), 'activities', 1920, 1080);

        Activity::create($validated);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities-form', compact('activity'));
    }

    public function update(UpdateActivityRequest $request, Activity $activity)
    {
        $validated = $this->prepareActivityData($request->validated());

        unset($validated['image']);
        ImageOptimizer::update($activity, $validated, 'image', $request->file('image'), 'activities', 1920, 1080);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        // Keep image files on disk on soft-delete so restored records retain media
        $activity->delete();

        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function prepareActivityData(array $validated): array
    {
        $features = json_decode($validated['features_json'] ?? '[]', true);
        $validated['features'] = is_array($features)
            ? array_values(array_filter($features, fn ($feature) => is_string($feature) && trim($feature) !== ''))
            : [];
        unset($validated['features_json']);

        $validated['price'] = $validated['price'] ?? null;

        return $validated;
    }
}
