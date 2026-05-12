<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileHistory;
use App\Models\ProfileHistoryImage;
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
        $path = $request->file('image')->store('profile', 'public');
        ProfileHistoryImage::create(['image' => $path, 'caption' => $request->caption]);
        return back()->with('success', 'Foto sejarah berhasil ditambahkan.');
    }

    public function destroyImage(ProfileHistoryImage $historyImage)
    {
        Storage::disk('public')->delete($historyImage->image);
        $historyImage->delete();
        return back()->with('success', 'Foto sejarah berhasil dihapus.');
    }
}
