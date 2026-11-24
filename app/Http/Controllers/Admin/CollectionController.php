<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCollectionRequest;
use App\Http\Requests\Admin\UpdateCollectionRequest;
use App\Models\Collection;
use App\Models\CollectionCategory;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $query = Collection::with('category')->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $collections = $query->paginate(10)->withQueryString();
        return view('admin.collections', compact('collections'));
    }

    public function create()
    {
        $categories = CollectionCategory::all();
        return view('admin.collections-form', compact('categories'));
    }

    public function store(StoreCollectionRequest $request)
    {
        $validated = $this->prepareCollectionData($request->validated());

        $validated['image'] = ImageOptimizer::store($request->file('image'), 'collections', 1600, 1600);

        Collection::create($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil ditambahkan.');
    }

    public function edit(Collection $collection)
    {
        $categories = CollectionCategory::all();
        return view('admin.collections-form', compact('collection', 'categories'));
    }

    public function update(UpdateCollectionRequest $request, Collection $collection)
    {
        $validated = $this->prepareCollectionData($request->validated());

        if ($request->hasFile('image')) {
            ImageOptimizer::delete($collection->image);
            $validated['image'] = ImageOptimizer::store($request->file('image'), 'collections', 1600, 1600);
        } else {
            unset($validated['image']);
        }

        $collection->update($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil diperbarui.');
    }

    public function destroy(Collection $collection)
    {
        // Keep image files on disk on soft-delete so restored records retain media
        $collection->delete();

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil dihapus.');
    }

    /**
     * The reference form stores a category name, allowing staff to select an
     * existing category or introduce a new one through the same UI.
     */
    private function prepareCollectionData(array $validated): array
    {
        $categoryName = trim($validated['category']);
        unset($validated['category']);

        $validated['category_id'] = CollectionCategory::firstOrCreate([
            'name' => $categoryName,
        ])->id;

        return $validated;
    }
}
