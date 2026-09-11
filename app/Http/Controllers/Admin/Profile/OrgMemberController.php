<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\OrgMember;
use App\Services\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrgMemberController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'position_title' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'position_number' => 'nullable|integer|min:1',
            'is_staff' => 'boolean',
            'staff_division' => 'nullable|required_if:is_staff,true|string|max:255',
            'staff_count' => 'nullable|required_if:is_staff,true|integer|min:1',
            'details' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = ImageOptimizer::store($request->file('photo'), 'org-members', 600, 600);
        }

        $validated['is_staff'] = $request->boolean('is_staff');

        OrgMember::create($validated);
        return back()->with('success', 'Anggota organisasi berhasil ditambahkan.');
    }

    public function update(Request $request, OrgMember $orgMember)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'position_title' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'position_number' => 'nullable|integer|min:1',
            'is_staff' => 'boolean',
            'staff_division' => 'nullable|required_if:is_staff,true|string|max:255',
            'staff_count' => 'nullable|required_if:is_staff,true|integer|min:1',
            'details' => 'nullable|string',
        ]);

        if ($request->hasFile('photo')) {
            if ($orgMember->photo) Storage::disk('public')->delete($orgMember->photo);
            $validated['photo'] = ImageOptimizer::store($request->file('photo'), 'org-members', 600, 600);
        } else {
            unset($validated['photo']);
        }

        $validated['is_staff'] = $request->boolean('is_staff');

        $orgMember->update($validated);
        return back()->with('success', 'Anggota organisasi berhasil diperbarui.');
    }

    public function destroy(OrgMember $orgMember)
    {
        if ($orgMember->photo) Storage::disk('public')->delete($orgMember->photo);
        $orgMember->delete();
        return back()->with('success', 'Anggota organisasi berhasil dihapus.');
    }
}
