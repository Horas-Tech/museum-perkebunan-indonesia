<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfilePartner;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'required|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);
        $path = ImageOptimizer::store($request->file('logo'), 'partners', 400, 400);
        ProfilePartner::create(['name' => $request->name, 'logo' => $path]);
        return back()->with('success', 'Partner berhasil ditambahkan.')->with('active_tab', 'partner');
    }

    public function update(Request $request, ProfilePartner $partner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);
        ImageOptimizer::update($partner, ['name' => $request->name], 'logo', $request->file('logo'), 'partners', 400, 400);
        return back()->with('success', 'Partner berhasil diperbarui.')->with('active_tab', 'partner');
    }

    public function destroy(ProfilePartner $partner)
    {
        ImageOptimizer::delete($partner->logo);
        $partner->delete();
        return back()->with('success', 'Partner berhasil dihapus.')->with('active_tab', 'partner');
    }
}
