<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileLocation;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'operating_hours' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string',
            'map_embed' => 'nullable|string',
        ]);
        ProfileLocation::create($validated);
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, ProfileLocation $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'operating_hours' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string',
            'map_embed' => 'nullable|string',
        ]);
        $location->update($validated);
        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(ProfileLocation $location)
    {
        $location->delete();
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
