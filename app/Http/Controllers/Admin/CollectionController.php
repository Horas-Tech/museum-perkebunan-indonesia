<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCollectionRequest;
use App\Http\Requests\Admin\UpdateCollectionRequest;
use App\Models\Collection;
use App\Models\CollectionCategory;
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

        $collections = $query->paginate(10);
        return view('admin.collections', compact('collections'));
    }

    public function create()
    {
        $categories = CollectionCategory::all();
        return view('admin.collections-form', compact('categories'));
    }

    public function store(StoreCollectionRequest $request)
    {
        $validated = $request->validated();

        $validated['image'] = $request->file('image')->store('collections', 'public');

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
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($collection->image);
            $validated['image'] = $request->file('image')->store('collections', 'public');
        } else {
            unset($validated['image']);
        }

        $collection->update($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil diperbarui.');
    }

    public function destroy(Collection $collection)
    {
        Storage::disk('public')->delete($collection->image);
        $collection->delete();

        return redirect()->route('admin.collections.index')
            ->with('success', 'Koleksi berhasil dihapus.');
    }
}
