<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::orderBy('sort_order')->get();
        return view('admin.carousels', compact('carousels'));
    }

    public function store(Request $request)
    {
        $activeCount = Carousel::where('is_active', true)->count();

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $path = $request->file('image')->store('carousels', 'public');

        Carousel::create([
            'image' => $path,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $activeCount < 3,
        ]);

        Cache::forget('active_carousels');

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil ditambahkan.');
    }

    public function update(Request $request, Carousel $carousel)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($carousel->image);
            $carousel->image = $request->file('image')->store('carousels', 'public');
        }

        $carousel->sort_order = $request->sort_order ?? $carousel->sort_order;
        $carousel->save();

        Cache::forget('active_carousels');

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil diperbarui.');
    }

    public function toggle(Carousel $carousel)
    {
        if (!$carousel->is_active) {
            $activeCount = Carousel::where('is_active', true)->count();
            if ($activeCount >= 3) {
                return back()->with('error', 'Maksimal 3 carousel yang aktif.');
            }
        }

        $carousel->update(['is_active' => !$carousel->is_active]);

        Cache::forget('active_carousels');

        return back()->with('success', 'Status carousel berhasil diubah.');
    }

    public function destroy(Carousel $carousel)
    {
        Storage::disk('public')->delete($carousel->image);
        $carousel->delete();

        Cache::forget('active_carousels');

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil dihapus.');
    }
}
