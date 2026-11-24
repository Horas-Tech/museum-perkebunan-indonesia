<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarouselController extends Controller
{
    public function index()
    {
        $carousels = Carousel::orderBy('sort_order')->get();
        return view('admin.carousels', compact('carousels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0|max:255',
        ]);

        $path = ImageOptimizer::store($request->file('image'), 'carousels', 1920, 720);

        DB::transaction(function () use ($request, $path) {
            $activeCount = Carousel::where('is_active', true)->lockForUpdate()->count();

            Carousel::create([
                'image' => $path,
                'sort_order' => $request->sort_order ?? 0,
                'is_active' => $activeCount < 3,
            ]);
        });

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil ditambahkan.');
    }

    public function update(Request $request, Carousel $carousel)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0|max:255',
        ]);

        if ($request->hasFile('image')) {
            ImageOptimizer::delete($carousel->image);
            $carousel->image = ImageOptimizer::store($request->file('image'), 'carousels', 1920, 720);
        }

        $carousel->sort_order = $request->sort_order ?? $carousel->sort_order;
        $carousel->save();

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil diperbarui.');
    }

    public function toggle(Carousel $carousel)
    {
        $limitReached = DB::transaction(function () use ($carousel) {
            if (!$carousel->is_active) {
                $activeCount = Carousel::where('is_active', true)->lockForUpdate()->count();
                if ($activeCount >= 3) {
                    return true;
                }
            }

            $carousel->update(['is_active' => !$carousel->is_active]);
            return false;
        });

        if ($limitReached) {
            return back()->with('error', 'Maksimal 3 carousel yang aktif.');
        }

        return back()->with('success', 'Status carousel berhasil diubah.');
    }

    public function destroy(Carousel $carousel)
    {
        ImageOptimizer::delete($carousel->image);
        $carousel->delete();

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil dihapus.');
    }
}
