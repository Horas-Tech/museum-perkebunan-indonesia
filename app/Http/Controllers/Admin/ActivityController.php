<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreActivityRequest;
use App\Http\Requests\Admin\UpdateActivityRequest;
use App\Models\Activity;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $activities = $query->paginate(10)->withQueryString();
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

        if ($request->hasFile('image')) {
            ImageOptimizer::delete($activity->image);
            $validated['image'] = ImageOptimizer::store($request->file('image'), 'activities', 1920, 1080);
        } else {
            unset($validated['image']);
        }

        $activity->update($validated);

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

        $price = preg_replace('/[^0-9]/', '', (string) ($validated['price'] ?? ''));
        $validated['price'] = $price === '' ? null : (int) $price;

        return $validated;
    }
}
