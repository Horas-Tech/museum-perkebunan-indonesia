<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCollectionRequest;
use App\Http\Requests\Admin\UpdateCollectionRequest;
use App\Models\Collection;
use App\Models\CollectionCategory;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        $query = Collection::with('category:id,name')->latest();

        if ($request->filled('search')) {
            $query->whereContains('name', $request->search);
        }

        $collections = $query->paginate(10, [
            'id', 'name', 'category_id', 'condition', 'material', 'image', 'created_at',
        ])->withQueryString();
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

        unset($validated['image']);
        ImageOptimizer::update($collection, $validated, 'image', $request->file('image'), 'collections', 1600, 1600);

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
