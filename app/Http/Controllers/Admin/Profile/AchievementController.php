<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileAchievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:1800|max:' . date('Y'),
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'nullable|string|max:255',
        ]);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        }
        ProfileAchievement::create($validated);
        return back()->with('success', 'Pencapaian berhasil ditambahkan.');
    }

    public function update(Request $request, ProfileAchievement $achievement)
    {
        $validated = $request->validate([
            'year' => 'required|integer|min:1800|max:' . date('Y'),
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'nullable|string|max:255',
        ]);
        if ($request->hasFile('image')) {
            if ($achievement->image) Storage::disk('public')->delete($achievement->image);
            $validated['image'] = $request->file('image')->store('achievements', 'public');
        } else {
            unset($validated['image']);
        }
        $achievement->update($validated);
        return back()->with('success', 'Pencapaian berhasil diperbarui.');
    }

    public function destroy(ProfileAchievement $achievement)
    {
        if ($achievement->image) Storage::disk('public')->delete($achievement->image);
        $achievement->delete();
        return back()->with('success', 'Pencapaian berhasil dihapus.');
    }
}
