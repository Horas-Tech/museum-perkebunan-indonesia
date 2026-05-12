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

        ProfileVisionMission::updateOrCreate(
            ['id' => 1],
            $validated
        );
        return back()->with('success', 'Visi & Misi berhasil diperbarui.');
    }
}
