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
        $carousels = Carousel::orderBy('sort_order')->orderBy('id')->get();
        $activeCount = $carousels->where('is_active', true)->count();
        return view('admin.carousels', compact('carousels', 'activeCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'sort_order' => 'nullable|integer|min:0|max:255',
        ]);

        ImageOptimizer::transaction(function (ImageOptimizer $images) use ($request) {
            $path = $images->upload($request->file('image'), 'carousels', 1920, 720);
            $activeCount = $this->countActiveForUpdate();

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

        $attributes = $request->sort_order === null ? [] : ['sort_order' => $request->sort_order];
        ImageOptimizer::update($carousel, $attributes, 'image', $request->file('image'), 'carousels', 1920, 720);

        return redirect()->route('admin.carousels.index')
            ->with('success', 'Carousel berhasil diperbarui.');
    }

    public function toggle(Carousel $carousel)
    {
        $limitReached = DB::transaction(function () use ($carousel) {
            $activeCount = $this->countActiveForUpdate();
            $carousel = Carousel::query()->lockForUpdate()->findOrFail($carousel->id);
            if (!$carousel->is_active && $activeCount >= 3) {
                return true;
            }

            $carousel->update(['is_active' => !$carousel->is_active]);
            return false;
        }, 3);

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

    private function countActiveForUpdate(): int
    {
        return Carousel::where('is_active', true)->orderBy('id')->lockForUpdate()->get(['id'])->count();
    }
}
