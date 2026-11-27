<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileAchievement;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;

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
            $validated['image'] = ImageOptimizer::store($request->file('image'), 'achievements', 1200, 1200);
        }
        ProfileAchievement::create($validated);
        return back()->with('success', 'Pencapaian berhasil ditambahkan.')->with('active_tab', 'achievement');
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
            if ($achievement->image) ImageOptimizer::delete($achievement->image);
            $validated['image'] = ImageOptimizer::store($request->file('image'), 'achievements', 1200, 1200);
        } else {
            unset($validated['image']);
        }
        $achievement->update($validated);
        return back()->with('success', 'Pencapaian berhasil diperbarui.')->with('active_tab', 'achievement');
    }

    public function destroy(ProfileAchievement $achievement)
    {
        if ($achievement->image) ImageOptimizer::delete($achievement->image);
        $achievement->delete();
        return back()->with('success', 'Pencapaian berhasil dihapus.')->with('active_tab', 'achievement');
    }
}
