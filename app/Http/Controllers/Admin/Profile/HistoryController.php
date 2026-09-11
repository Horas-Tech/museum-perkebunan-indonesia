<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HistoryController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:1800|max:' . date('Y'),
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        ProfileHistory::create($validated);
        return back()->with('success', 'Sejarah berhasil ditambahkan.');
    }

    public function update(Request $request, ProfileHistory $history)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:1800|max:' . date('Y'),
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);
        $history->update($validated);
        return back()->with('success', 'Sejarah berhasil diperbarui.');
    }

    public function destroy(ProfileHistory $history)
    {
        $history->delete();
        return back()->with('success', 'Sejarah berhasil dihapus.');
    }

    // --- History Images ---
    public function storeImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);
        $path = ImageOptimizer::store($request->file('image'), 'profile', 1920, 1440);
        ProfileHistoryImage::create(['image' => $path, 'caption' => $request->caption]);
        return back()->with('success', 'Foto sejarah berhasil ditambahkan.');
    }

    public function updateImage(Request $request, ProfileHistoryImage $historyImage)
    {
        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($historyImage->image);
            $historyImage->image = ImageOptimizer::store($request->file('image'), 'profile', 1920, 1440);
        }
        $historyImage->caption = $request->caption;
        $historyImage->save();
        return back()->with('success', 'Foto sejarah berhasil diperbarui.');
    }

    public function destroyImage(ProfileHistoryImage $historyImage)
    {
        Storage::disk('public')->delete($historyImage->image);
        $historyImage->delete();
        return back()->with('success', 'Foto sejarah berhasil dihapus.');
    }
}
