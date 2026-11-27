<?php

namespace App\Http\Controllers\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Models\ProfileVisionMission;
use Illuminate\Http\Request;

class VisionController extends Controller
{
    public function update(Request $request)
    {
        $validated = $request->validate([
            'vision' => 'required|string',
            'missions' => 'required|array|min:1',
            'missions.*' => 'required|string',
        ]);

        $visionMission = ProfileVisionMission::first();
        if ($visionMission) {
            $visionMission->update($validated);
        } else {
            ProfileVisionMission::create($validated);
        }
        return back()->with('success', 'Visi & Misi berhasil diperbarui.')->with('active_tab', 'vision');
    }
}
